<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller\Backend;

use DWenzel\T3events\Domain\Model\Dto\AbstractDemand;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Type\Bitmask\Permission;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

/**
 * Limits the lists of the backend modules to pages the backend user has access to.
 * Requires the property $configurationManager.
 */
trait PageAccessTrait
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
            function (int $pid): bool {
                return $pid > 0 && $this->hasPageAccess($pid);
            }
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
}
