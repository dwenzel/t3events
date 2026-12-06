<?php

declare(strict_types=1);

namespace DWenzel\T3events\Form\Element;

/**
 * This file is part of the "Events" project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use TYPO3\CMS\Backend\Form\Element\AbstractFormElement;
use TYPO3\CMS\Core\Utility\StringUtility;

/**
 * Shows the text of a sent notification as the recipient sees it: HTML
 * rendered in a sandboxed frame (no scripts, no access to the backend),
 * plain text as text. The field is read-only.
 */
class NotificationBodyElement extends AbstractFormElement
{
    public const FORMAT_PLAIN = 'plain';

    /**
     * @return array<string, mixed>
     */
    public function render(): array
    {
        $resultArray = $this->initializeResultArray();
        $fieldId = StringUtility::getUniqueId('t3events-notification-body-');
        $body = (string)($this->data['parameterArray']['itemFormElValue'] ?? '');
        $format = (string)($this->data['databaseRow']['format'] ?? '');

        $fieldInformationResult = $this->renderFieldInformation();
        $resultArray = $this->mergeChildReturnIntoExistingResult($resultArray, $fieldInformationResult, false);

        $html = [];
        $html[] = $this->renderLabel($fieldId);
        $html[] = '<div class="formengine-field-item t3js-formengine-field-item">';
        $html[] = $fieldInformationResult['html'];
        $html[] = '<div class="form-wizards-wrap">';
        $html[] = '<div class="form-wizards-item-element">';
        $html[] = '<div class="form-control-wrap">';
        $html[] = $format === self::FORMAT_PLAIN
            ? $this->renderPlainText($fieldId, $body)
            : $this->renderHtml($fieldId, $body);
        $html[] = '</div>';
        $html[] = '</div>';
        $html[] = '</div>';
        $html[] = '</div>';
        $resultArray['html'] = implode(LF, $html);

        return $resultArray;
    }

    protected function renderPlainText(string $fieldId, string $body): string
    {
        return '<div class="form-control" id="' . htmlspecialchars($fieldId) . '"'
            . ' data-t3events-notification-body="plain"'
            . ' style="white-space: pre-wrap; height: auto;">'
            . htmlspecialchars($body)
            . '</div>';
    }

    /**
     * An empty sandbox attribute disables scripts, forms and the access to
     * the backend document.
     */
    protected function renderHtml(string $fieldId, string $body): string
    {
        return '<iframe class="form-control" id="' . htmlspecialchars($fieldId) . '"'
            . ' data-t3events-notification-body="html"'
            . ' sandbox=""'
            . ' title="' . htmlspecialchars($this->getLanguageService()->sL((string)($this->data['parameterArray']['fieldConf']['label'] ?? ''))) . '"'
            . ' style="height: 30rem; resize: vertical; background-color: #fff;"'
            . ' srcdoc="' . htmlspecialchars($body) . '"></iframe>';
    }
}
