<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;

/**
 * THE CAUGHT VIOLATION (H9).
 *
 * This controller reaches straight into a repository, skipping the Service
 * layer. Deptrac rejects it: `Controller` is not allowed to depend on
 * `Repository`. The build goes red BEFORE a human reviews the diff.
 *
 * Run: vendor/bin/deptrac analyse  →  Controller must not depend on Repository
 */
final class ReportController
{
    public function __construct(private UserRepository $users)
    {
    }

    public function activeCount(): int
    {
        return $this->users->activeCount();
    }
}
