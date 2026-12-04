<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller;

use DWenzel\T3events\Controller\OverwriteDemandSessionTrait;
use DWenzel\T3events\Session\SessionInterface;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * In-memory session: one array per namespace.
 */
class InMemorySession implements SessionInterface
{
    /** @var array<string, array<string, mixed>> */
    public array $storage = [];

    public string $namespace = '';

    public function set(string $identifier, mixed $value): void
    {
        $this->storage[$this->namespace][$identifier] = $value;
    }

    public function get(string $identifier): mixed
    {
        return $this->storage[$this->namespace][$identifier] ?? null;
    }

    public function has(string $identifier): bool
    {
        return isset($this->storage[$this->namespace][$identifier]);
    }

    public function clean(): void
    {
        $this->storage[$this->namespace] = [];
    }

    public function setNamespace(string $namespace): void
    {
        $this->namespace = $namespace;
    }
}

class OverwriteDemandSessionController
{
    use OverwriteDemandSessionTrait {
        initializeOverwriteDemandSession as public;
        getStoredOverwriteDemand as public;
        resolveOverwriteDemand as public;
    }

    /** @var array<string, mixed> */
    protected array $settings = [];

    /**
     * @param array<string, mixed> $settings
     */
    public function __construct(SessionInterface $session, Request $request, array $settings)
    {
        $this->session = $session;
        $this->request = $request;
        $this->settings = $settings;
    }
}

class OverwriteDemandSessionTraitTest extends TestCase
{
    private const string SESSION_KEY = 'tx_t3events_overwriteDemand';

    private InMemorySession $session;

    protected function setUp(): void
    {
        parent::setUp();
        $this->session = new InMemorySession();
    }

    /**
     * @param array<string, mixed> $arguments
     */
    private function subject(bool $uncached, int $contentElement = 12, array $arguments = []): OverwriteDemandSessionController
    {
        $contentObject = $this->getMockBuilder(ContentObjectRenderer::class)
            ->disableOriginalConstructor()
            ->getMock();
        $contentObject->data = ['uid' => $contentElement];

        $parameters = (new ExtbaseRequestParameters())
            ->setControllerName('Event')
            ->setArguments($arguments);
        $request = new Request(
            (new ServerRequest('https://example.com/'))
                ->withAttribute('extbase', $parameters)
                ->withAttribute('currentContentObject', $contentObject)
        );

        return new OverwriteDemandSessionController(
            $this->session,
            $request,
            ['cache' => ['notCacheable' => $uncached ? '1' : '0']]
        );
    }

    /**
     * @param array<string, mixed> $overwriteDemand
     */
    private function store(int $contentElement, array $overwriteDemand): void
    {
        $this->session->storage['tx_t3events_event_' . $contentElement][self::SESSION_KEY] = serialize($overwriteDemand);
    }

    #[Test]
    public function cachedPluginNeitherStoresNorReadsTheSelection(): void
    {
        $this->store(12, ['genre' => '3']);
        $subject = $this->subject(false, 12, [SI::OVERWRITE_DEMAND => ['sortBy' => 'headline']]);

        $subject->initializeOverwriteDemandSession();

        self::assertSame([], $subject->getStoredOverwriteDemand());
        self::assertSame(['sortBy' => 'headline'], $subject->resolveOverwriteDemand(['sortBy' => 'headline']));
        self::assertSame(['genre' => '3'], unserialize($this->session->storage['tx_t3events_event_12'][self::SESSION_KEY]));
    }

    #[Test]
    public function uncachedPluginStoresTheSelectionPerContentElement(): void
    {
        $this->subject(true, 12, [SI::OVERWRITE_DEMAND => ['genre' => '3']])->initializeOverwriteDemandSession();

        self::assertSame(['genre' => '3'], $this->subject(true, 12)->getStoredOverwriteDemand());
        self::assertSame([], $this->subject(true, 13)->getStoredOverwriteDemand());
    }

    #[Test]
    public function sortSelectionIsMergedIntoTheStoredFilter(): void
    {
        $this->store(12, ['genre' => '3', 'sortBy' => 'performances.date']);

        $this->subject(true, 12, [SI::OVERWRITE_DEMAND => ['sortBy' => 'headline', 'sortDirection' => 'desc']])
            ->initializeOverwriteDemandSession();

        self::assertSame(
            ['genre' => '3', 'sortBy' => 'headline', 'sortDirection' => 'desc'],
            $this->subject(true, 12)->getStoredOverwriteDemand()
        );
    }

    #[Test]
    public function resetRemovesTheStoredSelection(): void
    {
        $this->store(12, ['genre' => '3']);

        $this->subject(true, 12, [SI::RESET_DEMAND => '1'])->initializeOverwriteDemandSession();

        self::assertSame([], $this->subject(true, 12)->getStoredOverwriteDemand());
    }

    #[Test]
    public function resolveOverwriteDemandMergesStoredSelectionAndArgument(): void
    {
        $this->store(12, ['genre' => '3', 'sortBy' => 'performances.date']);

        self::assertSame(
            ['genre' => '3', 'sortBy' => 'headline'],
            $this->subject(true, 12)->resolveOverwriteDemand(['sortBy' => 'headline'])
        );
        self::assertSame(['genre' => '3', 'sortBy' => 'performances.date'], $this->subject(true, 12)->resolveOverwriteDemand(null));
    }

    #[Test]
    public function storedValueWithObjectsIsIgnored(): void
    {
        $this->session->storage['tx_t3events_event_12'][self::SESSION_KEY] = serialize(new \ArrayObject(['genre' => '3']));

        self::assertSame([], $this->subject(true, 12)->getStoredOverwriteDemand());
    }
}
