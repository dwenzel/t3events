<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Form\Element;

use DWenzel\T3events\Form\Element\NotificationBodyElement;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class NotificationBodyElementTest extends UnitTestCase
{
    protected function subject(string $body, string $format): NotificationBodyElement&MockObject
    {
        $languageService = $this->createMock(LanguageService::class);
        $languageService->method('sL')->willReturn('Text');

        $subject = $this->getMockBuilder(NotificationBodyElement::class)
            ->onlyMethods(['renderLabel', 'renderFieldInformation', 'getLanguageService'])
            ->getMock();
        $subject->method('renderLabel')->willReturn('<label>Text</label>');
        $subject->method('renderFieldInformation')->willReturn(['html' => '']);
        $subject->method('getLanguageService')->willReturn($languageService);
        $subject->setData([
            'databaseRow' => ['format' => $format],
            'parameterArray' => [
                'itemFormElValue' => $body,
                'fieldConf' => ['label' => 'LLL:EXT:t3events/Resources/Private/Language/locallang_db.xlf:bodytext'],
            ],
        ]);

        return $subject;
    }

    #[Test]
    public function htmlIsRenderedInASandboxedFrame(): void
    {
        $html = $this->subject('<p>Thank you & "welcome"</p><script>alert(1)</script>', 'html')->render()['html'];

        self::assertStringContainsString('<label>Text</label>', $html);
        self::assertMatchesRegularExpression('/<iframe [^>]*sandbox=""/', $html);
        self::assertStringContainsString('data-t3events-notification-body="html"', $html);
        self::assertStringContainsString(
            'srcdoc="&lt;p&gt;Thank you &amp; &quot;welcome&quot;&lt;/p&gt;&lt;script&gt;alert(1)&lt;/script&gt;"',
            $html
        );
        self::assertStringNotContainsString('<script>', $html);
    }

    #[Test]
    public function notificationsWithoutFormatAreRenderedAsHtml(): void
    {
        self::assertStringContainsString(
            'data-t3events-notification-body="html"',
            $this->subject('<p>Hello</p>', '')->render()['html']
        );
    }

    #[Test]
    public function plainTextIsShownAsEscapedText(): void
    {
        $html = $this->subject("Hello <b>Jane</b>\nSee you", NotificationBodyElement::FORMAT_PLAIN)->render()['html'];

        self::assertStringContainsString('data-t3events-notification-body="plain"', $html);
        self::assertStringContainsString("Hello &lt;b&gt;Jane&lt;/b&gt;\nSee you", $html);
        self::assertStringNotContainsString('<iframe', $html);
    }
}
