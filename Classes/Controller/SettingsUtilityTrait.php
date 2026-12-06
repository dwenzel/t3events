<?php
namespace DWenzel\T3events\Controller;

use DWenzel\T3events\Utility\SettingsUtility;
use TYPO3\CMS\Core\Utility\ArrayUtility;

/**
 * Class SettingsUtilityTrait
 *
 * @package Controller
 */
trait SettingsUtilityTrait
{
    protected SettingsUtility $settingsUtility;

    /** @var array<string, mixed> */
    protected array $settings;

    protected string $actionMethodName = 'indexAction';

    /**
     * Merges TypoScript settings for action an controller into one array
     * @return array<string, mixed>
     */
    public function mergeSettings(): array
    {
        $actionName = (string) preg_replace('/Action$/', '', $this->actionMethodName);
        if ($actionName === 'filterList' || $actionName === 'download') {
            // the lists with filter and the CSV download of the backend modules
            // use the settings of the list (settings.<controller>.list.*)
            $actionName = 'list';
        }
        $controllerKey = $this->settingsUtility->getControllerKey($this);
        $controllerSettings = [];
        $actionSettings = [];
        if (!empty($this->settings[$controllerKey])) {
            $controllerSettings = $this->settings[$controllerKey];
        }
        $allowedControllerSettingKeys = ['search', 'notify'];
        foreach (array_keys($controllerSettings) as $key) {
            if (!in_array($key, $allowedControllerSettingKeys)) {
                unset($controllerSettings[$key]);
            }
        }
        if (!empty($this->settings[$controllerKey][$actionName])) {
            $actionSettings = $this->settings[$controllerKey][$actionName];
        }

        ArrayUtility::mergeRecursiveWithOverrule($controllerSettings, $actionSettings);
        // Empty values (e.g. an empty plugin option) do not replace the
        // settings of the controller and action (settings.<controller>.<action>.*).
        ArrayUtility::mergeRecursiveWithOverrule($controllerSettings, $this->withoutEmptyStrings($this->settings));
        return $controllerSettings;
    }

    /**
     * @param array<mixed> $settings
     * @return array<mixed>
     */
    protected function withoutEmptyStrings(array $settings): array
    {
        foreach ($settings as $key => $value) {
            if ($value === '') {
                unset($settings[$key]);
            } elseif (is_array($value)) {
                $settings[$key] = $this->withoutEmptyStrings($value);
            }
        }

        return $settings;
    }
}
