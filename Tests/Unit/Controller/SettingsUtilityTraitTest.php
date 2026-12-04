<?php

namespace DWenzel\T3events\Tests\Controller;

use DWenzel\T3events\Controller\SettingsUtilityTrait;
use DWenzel\T3events\Utility\SettingsUtility;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;

/***************************************************************
 *  Copyright notice
 *  (c) 2016 Dirk Wenzel <dirk.wenzel@cps-it.de>
 *  All rights reserved
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
class SettingsUtilityTraitTest extends UnitTestCase
{

    /**
     * @var SettingsUtilityTrait
     */
    protected $fixture;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = $this->getMockBuilder(SettingsUtilityTrait::class)
            ->getMockForTrait();
    }

    /**
     * @test
     */
    public function injectSettingsUtilitySetsObject()
    {
        $object = $this->mockSettingsUtility();
        $this->inject($this->fixture, 'settingsUtility', $object);

        $this->assertAttributeEquals(
            $object,
            'settingsUtility',
            $this->fixture
        );
    }

    /**
     * @param array $methods Methods to mock
     * @return SettingsUtility|MockObject
     */
    protected function mockSettingsUtility(array $methods = [])
    {
        /** @var SettingsUtility|MockObject $object */
        $builder = $this->getMockBuilder(SettingsUtility::class)
            ->disableOriginalConstructor();
        if (!empty($methods)) {
            $builder->onlyMethods($methods);
        }
        $object = $builder->getMock();
        $this->inject($this->fixture, 'settingsUtility', $object);

        return $object;
    }

    /**
     * @test
     */
    public function mergeSettingsMergesControllerSettings()
    {
        $controllerKey = 'foo';
        $typoScriptSettings = [
            $controllerKey => [
                'bar'
            ]
        ];

        $this->inject(
            $this->fixture,
            SI::SETTINGS,
            $typoScriptSettings
        );

        $mockSettingsUtility = $this->mockSettingsUtility(['getControllerKey']);
        $mockSettingsUtility->expects($this->once())
            ->method('getControllerKey')
            ->willReturn($controllerKey);

        $expectedSettings = [
            $controllerKey => ['bar'],
        ];

        $this->assertEquals(
            $expectedSettings,
            $this->fixture->mergeSettings()
        );
    }

    /**
     * @test
     */
    public function mergeSettingsMergesActionSettings()
    {
        $controllerKey = 'foo';
        $actionKey = 'baz';
        $actionName = $actionKey . 'Action';
        $typoScriptSettings = [
            $controllerKey => [
                'bar',
                $actionKey => ['fooActionSetting']
            ]
        ];

        $this->inject(
            $this->fixture,
            SI::SETTINGS,
            $typoScriptSettings
        );
        $this->inject(
            $this->fixture,
            'actionMethodName',
            $actionName
        );

        $mockSettingsUtility = $this->mockSettingsUtility(['getControllerKey']);
        $mockSettingsUtility->expects($this->once())
            ->method('getControllerKey')
            ->willReturn($controllerKey);

        $expectedSettings = [
            $controllerKey => [
                'bar',
                $actionKey => ['fooActionSetting']
            ],
            'fooActionSetting'
        ];

        $this->assertEquals(
            $expectedSettings,
            $this->fixture->mergeSettings()
        );
    }

    /**
     * @test
     */
    public function configurationFromSettingsOverRulesTypoScriptSettings()
    {
        $controllerKey = 'foo';
        $actionKey = 'baz';
        $actionName = $actionKey . 'Action';
        $settings = [
            $controllerKey => [
                'bar',
                $actionKey => ['key' => 'actionValue']
            ],
            'key' => 'pluginValue'
        ];

        $this->inject(
            $this->fixture,
            SI::SETTINGS,
            $settings
        );
        $this->inject(
            $this->fixture,
            'actionMethodName',
            $actionName
        );

        $mockSettingsUtility = $this->mockSettingsUtility(['getControllerKey']);
        $mockSettingsUtility->expects($this->once())
            ->method('getControllerKey')
            ->willReturn($controllerKey);

        $expectedSettings = [
            $controllerKey => [
                'bar',
                $actionKey => ['key' => 'actionValue']
            ],
            'key' => 'pluginValue',
        ];

        $this->assertEquals(
            $expectedSettings,
            $this->fixture->mergeSettings()
        );
    }

    /**
     * @test
     */
    public function mergeSettingsDoesNotReplaceActionSettingsByEmptyValues()
    {
        $this->inject($this->fixture, 'actionMethodName', 'listAction');
        $this->inject($this->fixture, SI::SETTINGS, [
            'performance' => [
                'list' => ['order' => 'date|asc', 'maxItems' => '10', 'nested' => ['a' => 'x']],
            ],
            'order' => '',
            'maxItems' => '0',
            'nested' => ['a' => ''],
            'other' => '',
        ]);
        $this->mockSettingsUtility(['getControllerKey'])
            ->method('getControllerKey')
            ->willReturn('performance');

        $settings = $this->fixture->mergeSettings();

        $this->assertSame('date|asc', $settings['order']);
        // "0" is a value
        $this->assertSame('0', $settings['maxItems']);
        $this->assertSame('x', $settings['nested']['a']);
        $this->assertArrayNotHasKey('other', $settings);
    }

    /**
     * The lists with filter (action filterList) use settings.<controller>.list.
     * @test
     */
    public function mergeSettingsUsesListSettingsForFilterList()
    {
        $this->inject($this->fixture, 'actionMethodName', 'filterListAction');
        $this->inject($this->fixture, SI::SETTINGS, [
            'performance' => ['list' => ['order' => 'date|asc']],
        ]);
        $this->mockSettingsUtility(['getControllerKey'])
            ->method('getControllerKey')
            ->willReturn('performance');

        $this->assertSame('date|asc', $this->fixture->mergeSettings()['order']);
    }
}
