<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use DWenzel\T3events\Form\Element\NotificationBodyElement;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Sent notifications are shown read-only, the text as the recipient sees it.
 */
class NotificationTcaTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    #[Test]
    public function bodytextIsShownReadOnlyByTheNotificationBodyElement(): void
    {
        $config = $GLOBALS['TCA']['tx_t3events_domain_model_notification']['columns']['bodytext']['config'];

        self::assertSame('text', $config['type']);
        self::assertSame('t3eventsNotificationBody', $config['renderType']);
        self::assertTrue($config['readOnly']);
        self::assertSame(
            NotificationBodyElement::class,
            $GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry']['t3eventsNotificationBody']['class']
        );
    }
}
