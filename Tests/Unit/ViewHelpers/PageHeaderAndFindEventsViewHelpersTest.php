<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\ViewHelpers;

use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Model\Performance;
use DWenzel\T3events\PageTitle\EventPageTitleProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Core\ApplicationContext;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * ts:titleTag, ts:metaTag and ts:findEvents rendered in a template.
 */
class PageHeaderAndFindEventsViewHelpersTest extends TestCase
{
    /**
     * @var list<string>
     */
    private array $headerData = [];

    protected function setUp(): void
    {
        parent::setUp();
        $_SERVER['HTTP_HOST'] = 'example.com';
        $_SERVER['HTTPS'] = 'on';
        $_SERVER['REQUEST_URI'] = '/events/jazz?x=1';
        $_SERVER['SCRIPT_NAME'] = '/index.php';
        Environment::initialize(
            new ApplicationContext('Testing'),
            true,
            true,
            '/var/www/html',
            '/var/www/html/public',
            '/var/www/html/var',
            '/var/www/html/config',
            '/var/www/html/public/index.php',
            'UNIX'
        );
        $pageRenderer = $this->createMock(PageRenderer::class);
        $pageRenderer->method('addHeaderData')->willReturnCallback(function (string $data): void {
            $this->headerData[] = $data;
        });
        GeneralUtility::setSingletonInstance(PageRenderer::class, $pageRenderer);
    }

    protected function tearDown(): void
    {
        GeneralUtility::resetSingletonInstances([]);
        parent::tearDown();
    }

    /**
     * @param array<string, mixed> $variables
     */
    private function render(string $source, array $variables = []): string
    {
        $view = new TemplateView();
        $view->getRenderingContext()->getViewHelperResolver()->addNamespace('ts', 'DWenzel\\T3events\\ViewHelpers');
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($source);
        $view->assignMultiple($variables);

        return (string)$view->render();
    }

    #[Test]
    public function titleTagSetsThePageTitle(): void
    {
        self::assertSame('', trim($this->render('<ts:titleTag> Jazz evening </ts:titleTag>')));

        self::assertSame('Jazz evening', GeneralUtility::makeInstance(EventPageTitleProvider::class)->getTitle());
    }

    #[Test]
    public function emptyTitleTagKeepsThePageTitle(): void
    {
        $this->render('<ts:titleTag> </ts:titleTag>');

        self::assertSame('', GeneralUtility::makeInstance(EventPageTitleProvider::class)->getTitle());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function metaTagDataProvider(): array
    {
        return [
            'content as given' => [
                '<ts:metaTag name="description" content="A jazz evening" />',
                '<meta name="description" content="A jazz evening" />',
            ],
            'current URL' => [
                '<ts:metaTag property="og:url" useCurrentDomain="1" />',
                '<meta property="og:url" content="https://example.com/events/jazz?x=1" />',
            ],
            'absolute URL' => [
                '<ts:metaTag property="og:image" content="fileadmin/jazz.jpg" forceAbsoluteUrl="1" />',
                '<meta property="og:image" content="https://example.com/fileadmin/jazz.jpg" />',
            ],
            'absolute URL kept' => [
                '<ts:metaTag property="og:image" content="https://example.com/fileadmin/jazz.jpg" forceAbsoluteUrl="1" />',
                '<meta property="og:image" content="https://example.com/fileadmin/jazz.jpg" />',
            ],
        ];
    }

    #[Test]
    #[DataProvider('metaTagDataProvider')]
    public function metaTagIsAddedToThePageHeader(string $source, string $expected): void
    {
        self::assertSame('', trim($this->render($source)));

        self::assertSame([$expected], $this->headerData);
    }

    #[Test]
    public function metaTagWithoutContentIsNotAdded(): void
    {
        $this->render('<ts:metaTag name="description" content="" />');

        self::assertSame([], $this->headerData);
    }

    #[Test]
    public function findEventsProvidesEventsWithPerformanceAtDate(): void
    {
        $date = new \DateTime('2026-12-24 00:00:00');
        $events = [
            $this->event('Jazz', new \DateTime('2026-12-24 00:00:00')),
            $this->event('Rock', new \DateTime('2026-12-25 00:00:00')),
            $this->event('<i>Blues</i>', new \DateTime('2026-12-24 00:00:00')),
        ];

        $result = $this->render(
            '<ts:findEvents timestamp="{timestamp}" events="{events}" as="found">'
            . '<f:for each="{found}" as="event"><b>{event.headline}</b></f:for>'
            . '</ts:findEvents>',
            ['timestamp' => $date->getTimestamp(), 'events' => $events]
        );

        self::assertSame('<b>Jazz</b><b>&lt;i&gt;Blues&lt;/i&gt;</b>', $result);
    }

    private function event(string $headline, \DateTime $date): Event
    {
        $performance = new Performance();
        $performance->setDate($date);
        $event = new Event();
        $event->setHeadline($headline);
        $event->addPerformance($performance);

        return $event;
    }
}
