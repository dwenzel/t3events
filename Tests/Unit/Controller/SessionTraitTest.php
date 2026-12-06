<?php

namespace DWenzel\T3events\Tests\Unit\Controller;

/**
 * This file is part of the TYPO3 CMS project.
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 * The TYPO3 project - inspiring people to share!
 */

use DWenzel\T3events\Controller\SessionTrait;
use DWenzel\T3events\Session\SessionInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\Attributes\Test;

class DummyClassWithNamespace
{
    use SessionTrait;
}

/**
 * Class SessionTraitTest
 *
 * @package DWenzel\T3events\Tests\Unit\Session
 */
class SessionTraitTest extends UnitTestCase
{
    /**
     * @var SessionTrait
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            SessionTrait::class
        );
    }

    #[Test]
    public function sessionCanBeInjected()
    {

        $mockSession = $this->getMockSession();
        $this->subject->injectSession($mockSession);

        $this->assertAttributeSame(
            $mockSession,
            'session',
            $this->subject
        );
    }

    #[Test]
    public function injectSessionSetsNamespace()
    {
        $namespace = 'foo';
        $this->subject = $this->getAccessibleMock(
            DummyClassWithNamespace::class, []
        );
        $this->subject->_set(
            'namespace',
            $namespace
        );
        $mockSession = $this->getMockSession();

        $mockSession->expects($this->once())
            ->method('setNamespace')
            ->with($namespace);
        $this->subject->injectSession($mockSession);
    }

    /**
     * @return SessionInterface|MockObject
     */
    protected function getMockSession()
    {
        return $this->getMockBuilder(SessionInterface::class)
            ->onlyMethods(
                ['has', 'get', 'clean', 'set', 'setNamespace']
            )->getMockForAbstractClass();
    }
}
