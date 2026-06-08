<?php

namespace App\Notification\Application\UseCase;

use App\Notification\Domain\Repository\NotificationRepositoryInterface;

class MarkAllRead
{
    public function __construct(
        private NotificationRepositoryInterface $repo
    ) {}

    public function execute(int $userId): bool
    {
        return $this->repo->markAllRead($userId);
    }
}
