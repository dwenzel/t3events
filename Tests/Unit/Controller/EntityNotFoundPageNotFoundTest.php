<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller;

use DWenzel\T3events\Controller\EntityNotFoundHandlerTrait;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Extbase\Property\Exception\TargetNotFoundException;
use TYPO3\CMS\Frontend\Controller\ErrorController;

/**
 * Detail views of a missing or hidden record: the configuration
 * "pageNotFoundHandler" shows the 404 page of the site, the show action falls
 * back to settings.<controller>.detail.errorHandling.
 */
class EntityNotFoundPageNotFoundTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string|null}>
     */
    public static function errorHandlingConfigurationDataProvider(): array
    {
        return [
            'action configuration' => [
                ['performance' => ['show' => [SI::ERROR_HANDLING => 'redirectToListView']]],
                'show',
                'redirectToListView',
            ],
            'show falls back to detail' => [
                ['performance' => ['detail' => [SI::ERROR_HANDLING => 'pageNotFoundHandler']]],
                'show',
                'pageNotFoundHandler',
            ],
            'action configuration wins over detail' => [
                ['performance' => [
                    'show' => [SI::ERROR_HANDLING => 'redirectToListView'],
                    'detail' => [SI::ERROR_HANDLING => 'pageNotFoundHandler'],
                ]],
                'show',
                'redirectToListView',
            ],
            'other actions do not fall back' => [
                ['performance' => ['detail' => [SI::ERROR_HANDLING => 'pageNotFoundHandler']]],
                'list',
                null,
            ],
            'no configuration' => [[], 'show', null],
        ];
    }

    /**
     * @param array<string, mixed> $settings
     */
    #[Test]
    #[DataProvider('errorHandlingConfigurationDataProvider')]
    public function errorHandlingConfigurationIsReadFromActionOrDetailSettings(array $settings, string $actionName, ?string $expected): void
    {
        $subject = new EntityNotFoundPageNotFoundTestController();
        $subject->set('settings', $settings);

        self::assertSame($expected, $subject->callGetErrorHandlingConfiguration('performance', $actionName));
    }

    #[Test]
    public function pageNotFoundHandlerShowsPageNotFound(): void
    {
        $subject = $this->subjectWithDispatcher();
        $subject->failPageNotFound = true;

        $this->expectExceptionCode(1796371202);
        $subject->handleEntityNotFoundError('pageNotFoundHandler');
    }

    #[Test]
    public function otherConfigurationDoesNotShowPageNotFound(): void
    {
        $subject = $this->subjectWithDispatcher();
        $subject->failPageNotFound = true;

        self::assertNull($subject->handleEntityNotFoundError('customHandling'));
    }

    #[Test]
    public function pageNotFoundPropagatesResponseOfErrorController(): void
    {
        $request = $this->createStub(Request::class);
        $response = $this->createStub(ResponseInterface::class);
        $errorController = $this->createMock(ErrorController::class);
        $errorController->expects(self::once())
            ->method('pageNotFoundAction')
            ->with($request, 'The requested entity could not be found', self::anything())
            ->willReturn($response);
        GeneralUtility::addInstance(ErrorController::class, $errorController);

        $subject = new EntityNotFoundPageNotFoundTestController();
        $subject->set('request', $request);

        try {
            $subject->callPageNotFound();
            self::fail('PropagateResponseException expected');
        } catch (PropagateResponseException $exception) {
            self::assertSame($response, $exception->getResponse());
        }
    }

    #[Test]
    public function missingPerformanceUsesDetailConfiguration(): void
    {
        $subject = new EntityNotFoundPageNotFoundTestController();
        $subject->set('settings', ['performance' => ['detail' => [SI::ERROR_HANDLING => 'pageNotFoundHandler']]]);
        $subject->failPageNotFound = true;
        $subject->set('eventDispatcher', $this->dispatcher());
        $request = $this->createStub(Request::class);
        $request->method('getControllerName')->willReturn('Performance');
        $request->method('getControllerActionName')->willReturn('show');
        $request->method('getArguments')->willReturn([]);
        $subject->set('request', $request);

        $this->expectExceptionCode(1796371202);
        $subject->processRequest($request);
    }

    private function subjectWithDispatcher(): EntityNotFoundPageNotFoundTestController
    {
        $subject = new EntityNotFoundPageNotFoundTestController();
        $subject->set('eventDispatcher', $this->dispatcher());
        $request = $this->createStub(Request::class);
        $request->method('getArguments')->willReturn([]);
        $request->method('getControllerActionName')->willReturn('show');
        $subject->set('request', $request);

        return $subject;
    }

    private function dispatcher(): EventDispatcherInterface
    {
        $dispatcher = $this->createStub(EventDispatcherInterface::class);
        $dispatcher->method('dispatch')->willReturnArgument(0);

        return $dispatcher;
    }
}

/**
 * Parent whose request processing fails like the argument mapping of a
 * missing record.
 */
abstract class EntityNotFoundPageNotFoundTestParent extends ActionController
{
    public function processRequest(RequestInterface $request): ResponseInterface
    {
        throw new TargetNotFoundException('not found', 1796371203);
    }
}

class EntityNotFoundPageNotFoundTestController extends EntityNotFoundPageNotFoundTestParent
{
    use EntityNotFoundHandlerTrait {
        pageNotFound as traitPageNotFound;
    }

    public bool $failPageNotFound = false;

    public function __construct()
    {
    }

    public function set(string $name, mixed $value): void
    {
        $this->$name = $value;
    }

    public function callGetErrorHandlingConfiguration(string $controllerName, string $actionName): ?string
    {
        return $this->getErrorHandlingConfiguration($controllerName, $actionName);
    }

    public function callPageNotFound(): void
    {
        $this->traitPageNotFound();
    }

    protected function pageNotFound(): never
    {
        if ($this->failPageNotFound) {
            throw new \RuntimeException('page not found', 1796371202);
        }
        throw new \LogicException('unexpected', 1796371204);
    }
}
