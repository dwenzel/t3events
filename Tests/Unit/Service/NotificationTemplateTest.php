<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Service;

use DWenzel\T3events\Service\NotificationService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Fluid\View\StandaloneView;

/**
 * Template of a notification: folder and format are passed in the right
 * order, the folder defaults to "Email".
 */
class NotificationTemplateTest extends TestCase
{
    #[Test]
    public function renderUsesFolderAndFormat(): void
    {
        $subject = $this->subject();

        self::assertSame('rendered', $subject->render('Confirmation', 'Booking', 'plain'));
        self::assertSame(['Confirmation', 'plain', 'Booking'], $subject->arguments);
    }

    #[Test]
    public function templateFolderDefaultsToEmail(): void
    {
        $configurationManager = $this->createStub(ConfigurationManagerInterface::class);
        $configurationManager->method('getConfiguration')->willReturn([]);
        $view = $this->createMock(StandaloneView::class);
        $view->expects(self::once())->method('setTemplatePathAndFilename')
            ->with(self::stringEndsWith('Email/Confirmation.html'));
        GeneralUtility::addInstance(StandaloneView::class, $view);
        $subject = new class () extends NotificationService {
            public function templateView(string $templateName, ?string $folderName): StandaloneView
            {
                return $this->buildTemplateView($templateName, null, $folderName);
            }
        };
        $subject->injectConfigurationManager($configurationManager);

        $subject->templateView('Confirmation', null);
    }

    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    private function subject(): NotificationService
    {
        $view = $this->createStub(StandaloneView::class);
        $view->method('render')->willReturn('rendered');

        return new class ($view) extends NotificationService {
            /** @var list<string|null> */
            public array $arguments = [];

            public function __construct(private readonly StandaloneView $view) {}

            protected function buildTemplateView(string $templateName, ?string $format = null, ?string $folderName = null): StandaloneView
            {
                $this->arguments = [$templateName, $format, $folderName];

                return $this->view;
            }
        };
    }
}
