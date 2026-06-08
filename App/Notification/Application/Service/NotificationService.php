<?php

namespace App\Notification\Application\Service;

use App\Notification\Domain\Entity\Notification;
use App\Notification\Domain\Repository\NotificationRepositoryInterface;

class NotificationService
{
    public function __construct(
        private NotificationRepositoryInterface $repo
    ) {}

    public function send(int $senderId, int $receiverId, string $message): bool
    {
        $notification = Notification::create($senderId, $receiverId, $message);
        return $this->repo->create($notification);
    }

    public function getUnread(int $userId): array
    {
        return $this->repo->unreadByUser($userId);
    }

    public function countUnread(int $userId): int
    {
        return $this->repo->countUnread($userId);
    }

    public function markRead(int $id): bool
    {
        return $this->repo->markAsRead($id);
    }
}
