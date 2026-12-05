<?php

declare(strict_types=1);

namespace DWenzel\T3events\Configuration\Module;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2019 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * A copy is found in the text file GPL.txt and important notices to the license
 * from the author is found in LICENSE.txt distributed with these scripts.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
/**
 * @deprecated not used since 4.0 (backend modules: Configuration/Backend/Modules.php); will be removed in 5.0
 */
class Main extends DefaultRegistration
{
    static protected string $subModuleName = '';
    static protected string $mainModuleName = 'events';
    /** @var array<string, string> */
    static protected array $controllerActions = [];
    /** @var array<string, string> */
    static protected array $moduleConfiguration = [
        'access' => 'user,group',
        'icon' => 'EXT:t3events/Resources/Public/Icons/event-calendar.svg',
        'labels' => 'LLL:EXT:t3events/Resources/Private/Language/locallang_mod_main.xlf',
    ];
}
