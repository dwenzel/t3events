<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller;

use DWenzel\T3events\Session\SessionInterface;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Keeps the filter and sort selection of a visitor (overwriteDemand) in the
 * frontend session.
 *
 * - Only the lists with filter (action filterList) and plugins with the
 *   option "Don't cache plugin contents"
 *   (settings.cache.notCacheable, rendered as COA_INT) use the session. A cached
 *   plugin would put the selection of one visitor into the page cache for
 *   everybody; it only applies the overwriteDemand argument of the request.
 * - The selection is stored per content element, so other lists of the same
 *   type are not affected.
 * - A new selection is merged into the stored one: submitting the sort form
 *   keeps the filter and vice versa.
 */
trait OverwriteDemandSessionTrait
{
    protected const OVERWRITE_DEMAND_SESSION_KEY = 'tx_t3events_overwriteDemand';

    protected SessionInterface $session;

    protected RequestInterface $request;

    /**
     * Resets and stores the selection of the request. Call in initializeAction().
     */
    protected function initializeOverwriteDemandSession(): void
    {
        if (!$this->isUncachedPlugin()) {
            return;
        }
        $this->session->setNamespace($this->getOverwriteDemandSessionNamespace());

        if ($this->request->hasArgument(SI::RESET_DEMAND)) {
            $this->session->clean();
        }
        if ($this->request->hasArgument(SI::OVERWRITE_DEMAND)) {
            $submitted = $this->request->getArgument(SI::OVERWRITE_DEMAND);
            if (is_array($submitted)) {
                $this->session->set(
                    self::OVERWRITE_DEMAND_SESSION_KEY,
                    serialize(array_replace($this->getStoredOverwriteDemand(), $submitted))
                );
            }
        }
    }

    /**
     * The stored selection; always empty for cached plugins.
     *
     * @return array<string, mixed>
     */
    protected function getStoredOverwriteDemand(): array
    {
        if (!$this->isUncachedPlugin()) {
            return [];
        }
        $this->session->setNamespace($this->getOverwriteDemandSessionNamespace());
        $value = $this->session->get(self::OVERWRITE_DEMAND_SESSION_KEY);
        $overwriteDemand = is_string($value) ? unserialize($value, ['allowed_classes' => false]) : [];

        return is_array($overwriteDemand) ? $overwriteDemand : [];
    }

    /**
     * The selection to apply: the stored one merged with the request argument.
     *
     * @param array<string, mixed>|null $overwriteDemand request argument
     * @return array<string, mixed>
     */
    protected function resolveOverwriteDemand(?array $overwriteDemand): array
    {
        return array_replace($this->getStoredOverwriteDemand(), $overwriteDemand ?? []);
    }

    /**
     * The plugin option switches the plugin to COA_INT (see setup.typoscript).
     * The plugin itself then runs as USER inside the uncached COA_INT, so
     * ContentObjectRenderer::getUserObjectType() can not tell.
     */
    protected function isUncachedPlugin(): bool
    {
        return $this->request->getControllerActionName() === 'filterList'
            || (bool)($this->settings['cache']['notCacheable'] ?? false);
    }

    /**
     * Session namespace of the plugin: controller and content element.
     */
    protected function getOverwriteDemandSessionNamespace(): string
    {
        $contentObject = $this->request->getAttribute('currentContentObject');
        $contentElement = $contentObject instanceof ContentObjectRenderer ? (int)($contentObject->data['uid'] ?? 0) : 0;

        return 'tx_t3events_' . lcfirst($this->request->getControllerName()) . '_' . $contentElement;
    }
}
