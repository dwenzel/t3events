<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller\Backend;

use DWenzel\T3events\Domain\Model\Dto\AbstractDemand;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplate;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Type\Bitmask\Permission;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Fluid\View\TemplatePaths;

/**
 * Patches the BackendViewFactory view inside a ModuleTemplate with the template paths
 * configured under module.tx_t3events.view in TypoScript, so that template overlays
 * of other extensions are picked up by the v12 renderResponse() rendering path.
 *
 * BackendViewFactory only knows about typo3/cms-backend and the primary extension package.
 * This trait reads the full view path configuration from the ConfigurationManager and appends
 * any additional paths (resolved via realpath() to bypass Composer-symlink is_file() issues)
 * at indices above the existing BackendViewFactory base indices.
 */
trait BackendModuleViewTrait
{
    /**
     * Restricts the demand of a module list to the storage pages the backend
     * user has access to. Admins are not restricted.
     * Returns false if the user has no accessible storage page; the list must
     * not be queried then.
     */
    protected function restrictDemandToAccessiblePages(DemandInterface $demand): bool
    {
        if ($this->isAdminUser()) {
            return true;
        }
        if (!$demand instanceof AbstractDemand) {
            return false;
        }
        $storagePages = $this->getStoragePages();
        $demand->setStoragePages($storagePages);

        return $storagePages !== '';
    }

    /**
     * Storage pages of the module as comma separated list: the page from the
     * request (id) or the storagePid configured in TypoScript
     * (module.tx_t3events.persistence.storagePid), and their subpages
     * (module.tx_t3events.persistence.recursive).
     * Only pages the backend user has access to are returned (see hasPageAccess()).
     * Returns an empty string if there is no accessible page.
     */
    protected function getStoragePages(): string
    {
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        $storagePid = $configuration['persistence']['storagePid'] ?? '';
        if (!is_scalar($storagePid)) {
            return '';
        }
        $storagePages = array_filter(
            array_unique(GeneralUtility::intExplode(',', (string)$storagePid, true)),
            fn(int $pid): bool => $pid > 0 && $this->hasPageAccess($pid)
        );

        return implode(',', $storagePages);
    }

    /**
     * Whether the current backend user may show the page: it must be inside
     * the user's web mounts and readable (Permission::PAGE_SHOW).
     * The page id comes from the request ('id') or from TypoScript and must
     * not be trusted.
     */
    protected function hasPageAccess(int $pageId): bool
    {
        $backendUser = $this->getBackendUser();
        if ($backendUser === null) {
            return false;
        }

        return BackendUtility::readPageAccess(
            $pageId,
            $backendUser->getPagePermsClause(Permission::PAGE_SHOW)
        ) !== false;
    }

    protected function isAdminUser(): bool
    {
        return (bool)GeneralUtility::makeInstance(Context::class)
            ->getPropertyFromAspect('backend.user', 'isAdmin', false);
    }

    /**
     * The backend user is only available as global variable; there is no
     * request attribute for it.
     */
    protected function getBackendUser(): ?BackendUserAuthentication
    {
        $backendUser = $GLOBALS['BE_USER'] ?? null;

        return $backendUser instanceof BackendUserAuthentication ? $backendUser : null;
    }

    /**
     * Applies the module.tx_t3events.view TypoScript path configuration to the
     * BackendViewFactory view that ModuleTemplate uses internally for renderResponse().
     */
    protected function patchModuleTemplateView(ModuleTemplate $moduleTemplate): void
    {
        $config = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        $viewConfig = $config['view'] ?? [];
        if (empty($viewConfig)) {
            return;
        }

        // Unwrap ModuleTemplate::$view (FluidViewAdapter) → inner FluidTemplateView
        $adapterProperty = new \ReflectionProperty(ModuleTemplate::class, 'view');
        $fluidViewAdapter = $adapterProperty->getValue($moduleTemplate);

        $innerProperty = new \ReflectionProperty($fluidViewAdapter, 'view');
        $backendView = $innerProperty->getValue($fluidViewAdapter);

        /** @var TemplatePaths $templatePaths */
        $templatePaths = $backendView->getRenderingContext()->getTemplatePaths();

        $this->mergeConfiguredPaths(
            $templatePaths,
            $viewConfig['templateRootPaths'] ?? [],
            $templatePaths->getTemplateRootPaths(...),
            $templatePaths->setTemplateRootPaths(...)
        );
        $this->mergeConfiguredPaths(
            $templatePaths,
            $viewConfig['partialRootPaths'] ?? [],
            $templatePaths->getPartialRootPaths(...),
            $templatePaths->setPartialRootPaths(...)
        );
        $this->mergeConfiguredPaths(
            $templatePaths,
            $viewConfig['layoutRootPaths'] ?? [],
            $templatePaths->getLayoutRootPaths(...),
            $templatePaths->setLayoutRootPaths(...)
        );
    }

    /**
     * Appends TypoScript-configured paths above the existing BackendViewFactory indices,
     * preserving relative priority order from TypoScript (lower key = lower priority).
     * realpath() resolves Composer symlinks so that is_file() works inside DDEV.
     *
     * @param array<int|string, string> $configuredPaths  Paths from module.tx_t3events.view.*
     * @param callable(): array<int, string> $getter
     * @param callable(array<int, string>): void $setter
     */
    private function mergeConfiguredPaths(
        TemplatePaths $templatePaths,
        array $configuredPaths,
        callable $getter,
        callable $setter
    ): void {
        if (empty($configuredPaths)) {
            return;
        }

        $existing = $getter();
        $baseIndex = empty($existing) ? 0 : max(array_keys($existing));

        ksort($configuredPaths);
        $offset = 10;
        foreach ($configuredPaths as $path) {
            $absolute = GeneralUtility::getFileAbsFileName((string)$path);
            $resolved = realpath($absolute) ?: $absolute;
            $existing[$baseIndex + $offset] = rtrim($resolved, '/') . '/';
            $offset += 10;
        }

        $setter($existing);
    }
}
