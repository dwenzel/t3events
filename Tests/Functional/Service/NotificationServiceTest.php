<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Service;

use DWenzel\T3events\Service\NotificationService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Templates of notifications are looked up in view.templateRootPaths, so a
 * site package can override them.
 */
class NotificationServiceTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    private const string FIXTURES = 'EXT:t3events/Tests/Functional/Fixtures/NotificationTemplates/';

    /**
     * @param array<string, mixed> $view
     */
    private function subject(array $view): NotificationService
    {
        $configurationManager = $this->createMock(ConfigurationManagerInterface::class);
        $configurationManager->method('getConfiguration')->willReturn(['view' => $view]);
        $subject = $this->get(NotificationService::class);
        $subject->injectConfigurationManager($configurationManager);

        return $subject;
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function templateDataProvider(): array
    {
        $paths = ['templateRootPaths' => [10 => self::FIXTURES . 'Base/', 20 => self::FIXTURES . 'Override']];

        return [
            'template of the highest root path' => [$paths, 'Confirmation', 'Override Jazz'],
            'template only in a lower root path' => [$paths, 'Reminder', 'Base only'],
            'earlier configuration with templateRootPath' => [
                ['templateRootPath' => self::FIXTURES . 'Base/'],
                'Confirmation',
                'Base Jazz',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $view
     */
    #[Test]
    #[DataProvider('templateDataProvider')]
    public function renderUsesTheTemplateOfTheTemplateRootPaths(array $view, string $templateName, string $expected): void
    {
        self::assertSame($expected, trim($this->subject($view)->render($templateName, null, null, ['name' => 'Jazz'])));
    }

    /**
     * Extensions pass existing file references of other records as
     * attachments; a persisted relation would move them to the notification.
     */
    #[Test]
    public function attachmentsOfNotificationsAreNotPersisted(): void
    {
        self::assertArrayNotHasKey(
            'attachments',
            $GLOBALS['TCA']['tx_t3events_domain_model_notification']['columns']
        );
    }
}
