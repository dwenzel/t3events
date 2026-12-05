<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\ViewHelpers;

use DWenzel\T3events\PageTitle\EventPageTitleProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContextFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * ts:titleTag and ts:metaTag in templates.
 */
class PageHeaderViewHelpersTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    private function render(string $source): string
    {
        $request = (new ServerRequest('https://example.com/events/jazz?x=1'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE);
        $request = $request->withAttribute(
            'normalizedParams',
            NormalizedParams::createFromServerParams(
                ['HTTP_HOST' => 'example.com', 'HTTPS' => 'on', 'REQUEST_URI' => '/events/jazz?x=1', 'SCRIPT_NAME' => '/index.php'],
                []
            )
        );
        $context = $this->get(RenderingContextFactory::class)->create([], $request);
        $context->getTemplatePaths()->setTemplateSource('{namespace ts=DWenzel\T3events\ViewHelpers}' . $source);

        return (string)(new TemplateView($context))->render();
    }

    /**
     * @return list<string>
     */
    private function headerData(): array
    {
        return $this->get(PageRenderer::class)->getState()['headerData'] ?? [];
    }

    #[Test]
    public function titleTagSetsThePageTitle(): void
    {
        self::assertSame('', trim($this->render('<ts:titleTag> Jazz evening </ts:titleTag>')));

        self::assertSame('Jazz evening', $this->get(EventPageTitleProvider::class)->getTitle());
    }

    #[Test]
    public function emptyTitleTagKeepsThePageTitle(): void
    {
        $this->render('<ts:titleTag></ts:titleTag>');

        self::assertSame('', $this->get(EventPageTitleProvider::class)->getTitle());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function metaTagDataProvider(): array
    {
        return [
            'content as given' => [
                '<ts:metaTag name="description" content="A jazz evening" />',
                'content="A jazz evening"',
            ],
            'current URL' => [
                '<ts:metaTag property="og:url" useCurrentDomain="1" />',
                'content="https://example.com/events/jazz?x=1"',
            ],
            'absolute URL' => [
                '<ts:metaTag property="og:image" content="fileadmin/jazz.jpg" forceAbsoluteUrl="1" />',
                'content="https://example.com/fileadmin/jazz.jpg"',
            ],
        ];
    }

    #[Test]
    #[DataProvider('metaTagDataProvider')]
    public function metaTagIsAddedToThePageHeader(string $source, string $expectedContent): void
    {
        self::assertSame('', trim($this->render($source)));

        $headerData = implode("\n", $this->headerData());
        self::assertStringContainsString('<meta ', $headerData);
        self::assertStringContainsString($expectedContent, $headerData);
    }

    #[Test]
    public function metaTagWithoutContentIsNotAdded(): void
    {
        $this->render('<ts:metaTag name="description" content="" />');

        self::assertSame([], $this->headerData());
    }
}
