<?php

namespace App\Notification\Domain\Repository;

use App\Notification\Domain\Entity\Notification;

interface NotificationRepositoryInterface
{
    public function create(Notification $notification): bool;

    public function findByReceiver(int $userId): array;

    public function unreadByUser(int $userId): array;

    public function markAsRead(int $id): bool;

    public function markAllRead(int $userId): bool;

    public function countUnread(int $userId): int;
}
