<?php

namespace App\Notification\Application\UseCase;

use App\Notification\Domain\Entity\Notification;
use App\Notification\Domain\Repository\NotificationRepositoryInterface;

class SendNotification
{
    public function __construct(
        private NotificationRepositoryInterface $repo
    ) {}

    public function execute(int $senderId, int $receiverId, string $message): bool
    {
        $notification = Notification::create($senderId, $receiverId, $message);
        return $this->repo->create($notification); // Changed from save() to create()
    }
}
