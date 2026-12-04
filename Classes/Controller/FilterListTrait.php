<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller;

use DWenzel\T3events\Domain\Repository\CategoryRepository;
use DWenzel\T3events\Domain\Repository\EventTypeRepository;
use DWenzel\T3events\Domain\Repository\GenreRepository;
use DWenzel\T3events\Domain\Repository\VenueRepository;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Helpers of the plugins "Event list with filter" and "Performance list with
 * filter" (action filterList). These plugins are not cached (USER_INT); their
 * arguments are excluded from the cHash (see ext_localconf.php), so the filter
 * form can use GET.
 */
trait FilterListTrait
{
    protected GenreRepository $genreRepository;

    protected VenueRepository $venueRepository;

    protected EventTypeRepository $eventTypeRepository;

    /**
     * Options of the filter form: the genres, venues and event types selected
     * in the plugin or, if none are selected, all of the storage folder.
     * Categories are only offered if selected in the plugin.
     *
     * @return array<string, iterable<mixed>>
     */
    protected function getFilterListOptions(): array
    {
        $options = [];
        $repositories = [
            'genres' => $this->genreRepository,
            'venues' => $this->venueRepository,
            'eventTypes' => $this->eventTypeRepository,
        ];
        foreach ($repositories as $key => $repository) {
            $selected = $this->settings[$key] ?? '';
            $options[$key] = is_string($selected) && $selected !== ''
                ? $repository->findMultipleByUid($selected, 'title')
                : $repository->findAll();
        }
        $categories = $this->settings['categories'] ?? '';
        $categoryRepository = $this->getCategoryRepository();
        $options['categories'] = is_string($categories) && $categories !== '' && $categoryRepository !== null
            ? $categoryRepository->findMultipleByUid($categories, 'title')
            : [];

        return $options;
    }

    abstract protected function getCategoryRepository(): ?CategoryRepository;

    /**
     * Record of the content element, e.g. for unique ids in the form.
     *
     * @return array<string, mixed>
     */
    protected function getContentElementData(): array
    {
        $contentObject = $this->request->getAttribute('currentContentObject');

        return $contentObject instanceof ContentObjectRenderer ? $contentObject->data : [];
    }

    /**
     * Argument namespace of the plugin, e.g. tx_t3events_eventfilterlist,
     * for the names of the GET form fields.
     */
    protected function getPluginNamespace(): string
    {
        // $request and $settings: ActionController
        return 'tx_' . strtolower($this->request->getControllerExtensionName())
            . '_' . strtolower($this->request->getPluginName());
    }
}
