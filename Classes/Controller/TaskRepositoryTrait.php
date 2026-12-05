<?php
namespace DWenzel\T3events\Controller;

/**
 * This file is part of the TYPO3 CMS project.
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 * The TYPO3 project - inspiring people to share!
 */
use DWenzel\T3events\Domain\Repository\TaskRepositoryInterface;

/**
 * Class TaskRepositoryTrait
 * Provides a TaskRepository
 * @deprecated task records are processed by no code; will be removed in 5.0
 */
// @phpstan-ignore-next-line trait.unused (trait consumed in Tests/Unit/ — outside PHPStan scan scope)
trait TaskRepositoryTrait
{
    protected TaskRepositoryInterface $taskRepository;

    /**
     * Injects the task repository
     */
    public function injectTaskRepository(TaskRepositoryInterface $taskRepository): void
    {
        $this->taskRepository = $taskRepository;
    }
}
