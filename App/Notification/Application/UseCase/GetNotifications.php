<?php

namespace App\Notification\Application\UseCase;

use App\Notification\Domain\Repository\NotificationRepositoryInterface;

class GetNotifications
{
    public function __construct(
        private NotificationRepositoryInterface $repo
    ) {}

    public function execute(int $userId): array
    {
        return $this->repo->findByReceiver($userId);
    }
}
