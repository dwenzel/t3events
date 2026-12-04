<?php

namespace DWenzel\T3events\Controller;

use DWenzel\T3events\Utility\SettingsInterface as SI;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Extbase\Mvc\Web\Routing\UriBuilder;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Property\Exception as PropertyException;
use TYPO3\CMS\Frontend\Controller\ErrorController;
use TYPO3\CMS\Frontend\Page\PageAccessFailureReasons;

/**
 * Class EntityNotFoundHandlerTrait
 *
 * @package DWenzel\T3events\Controller
 */
trait EntityNotFoundHandlerTrait
{
    use SignalTrait;

    protected static string $handleEntityNotFoundError = 'handleEntityNotFoundError';

    protected string $entityNotFoundMessage = 'The requested entity could not be found';

    protected RequestInterface $request;

    protected UriBuilder $uriBuilder;

    public function getEntityNotFoundMessage(): string
    {
        return $this->entityNotFoundMessage;
    }

    /**
     * @throws \Exception
     * @override \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
     */
    public function processRequest(RequestInterface $request): ResponseInterface
    {
        try {
            return parent::processRequest($request);
        } catch (\Exception $exception) {
            if (
                (($exception instanceof PropertyException\TargetNotFoundException)
                    || ($exception instanceof PropertyException\InvalidSourceException))
                && $request instanceof Request
            ) {
                $configuration = $this->getErrorHandlingConfiguration(
                    lcfirst($request->getControllerName()),
                    $request->getControllerActionName()
                );
                if ($configuration !== null) {
                    $response = $this->handleEntityNotFoundError($configuration);
                    if ($response !== null) {
                        return $response;
                    }
                }
            }
            throw $exception;
        }
    }

    /**
     * Error handling configuration of the action:
     * settings.<controller>.<action>.errorHandling. The show action falls back
     * to settings.<controller>.detail.errorHandling.
     */
    protected function getErrorHandlingConfiguration(string $controllerName, string $actionName): ?string
    {
        $settings = $this->settings[$controllerName] ?? [];
        if (!is_array($settings)) {
            return null;
        }
        $configuration = $settings[$actionName][SI::ERROR_HANDLING] ?? null;
        if ($configuration === null && $actionName === 'show') {
            $configuration = $settings['detail'][SI::ERROR_HANDLING] ?? null;
        }

        return is_scalar($configuration) ? (string)$configuration : null;
    }

    /**
     * Error handling if requested entity is not found
     *
     * @param string $configuration Configuration for handling
     */
    public function handleEntityNotFoundError(string $configuration): ?ResponseInterface
    {
        if ($configuration === '' || $configuration === '0') {
            return null;
        }
        $configuration = GeneralUtility::trimExplode(',', $configuration);
        switch ($configuration[0]) {
            case 'redirectToListView':
                return $this->redirect('list');
            case 'redirectToPage':
                if (count($configuration) === 1 || count($configuration) > 3) {
                    $msg = sprintf('If error handling "%s" is used, either 2 or 3 arguments, splitted by "," must be used', $configuration[0]);
                    throw new \InvalidArgumentException($msg, 6683741798);
                }
                $this->uriBuilder->reset();
                $this->uriBuilder->setTargetPageUid((int)$configuration[1]);
                $this->uriBuilder->setCreateAbsoluteUri(true);
                if ($this->isSSLEnabled()) {
                    $this->uriBuilder->setAbsoluteUriScheme('https');
                }
                $url = $this->uriBuilder->build();
                if (isset($configuration[2])) {
                    return $this->redirectToUri($url, null, (int)$configuration[2]);
                }
                return $this->redirectToUri($url);
            default:
                $params = [
                    SI::CONFIG => $configuration,
                    'requestArguments' => $this->request->getArguments(),
                    SI::ACTION_NAME => $this->request->getControllerActionName()
                ];
                $this->emitSignal(
                    $this::class,
                    self::$handleEntityNotFoundError,
                    $params
                );
                if (isset($params[SI::REDIRECT_URI])) {
                    return $this->redirectToUri($params[SI::REDIRECT_URI]);
                }
                if (isset($params[SI::REDIRECT])) {
                    return $this->redirect(
                        $params[SI::REDIRECT][SI::ACTION_NAME],
                        $params[SI::REDIRECT][SI::CONTROLLER_NAME],
                        $params[SI::REDIRECT][SI::KEY_EXTENSION_NAME],
                        $params[SI::REDIRECT][SI::ARGUMENTS],
                        $params[SI::REDIRECT]['pageUid'],
                        $params[SI::REDIRECT]['delay'],
                        $params[SI::REDIRECT]['statusCode']
                    );
                }
                if (isset($params[SI::FORWARD])) {
                    return (new ForwardResponse($params[SI::FORWARD][SI::ACTION_NAME]))
                        ->withControllerName($params[SI::FORWARD][SI::CONTROLLER_NAME])
                        ->withExtensionName($params[SI::FORWARD][SI::KEY_EXTENSION_NAME])
                        ->withArguments($params[SI::FORWARD][SI::ARGUMENTS]);
                }
                if ($configuration[0] === 'pageNotFoundHandler') {
                    $this->pageNotFound();
                }
        }
        return null;
    }

    /**
     * Ends the request with the "page not found" handling of the site (404).
     *
     * @throws PropagateResponseException
     */
    protected function pageNotFound(): never
    {
        $response = GeneralUtility::makeInstance(ErrorController::class)->pageNotFoundAction(
            $this->request,
            $this->getEntityNotFoundMessage(),
            ['code' => PageAccessFailureReasons::PAGE_NOT_FOUND]
        );
        throw new PropagateResponseException($response, 1796371200);
    }

    /**
     * Tells if TYPO3 SSL is enabled
     *
     * Wrapper method for static call
     */
    protected function isSSLEnabled(): bool
    {
        return (bool)($this->request->getAttribute('normalizedParams')?->isHttps() ?? false);
    }
}
