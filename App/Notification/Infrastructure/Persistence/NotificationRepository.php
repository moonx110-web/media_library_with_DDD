<?php

namespace App\Notification\Infrastructure\Persistence;

use PDO;
use App\Notification\Domain\Entity\Notification;
use App\Notification\Domain\Repository\NotificationRepositoryInterface;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function __construct(private PDO $db) {}

    public function create(Notification $notification): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (sender_id, receiver_id, message, is_read, created_at)
            VALUES (:sender_id, :receiver_id, :message, :is_read, NOW())
        ");

        return $stmt->execute([
            ':sender_id' => $notification->senderId(),
            ':receiver_id' => $notification->receiverId(),
            ':message' => $notification->message(),
            ':is_read' => $notification->isRead() ? 1 : 0
        ]);
    }

    public function findByReceiver(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM notifications
            WHERE receiver_id = :user_id
            ORDER BY created_at DESC
        ");

        $stmt->execute([':user_id' => $userId]);

        $notifications = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $notifications[] = Notification::fromArray($row);
        }

        return $notifications;
    }

    public function unreadByUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM notifications
            WHERE receiver_id = :user_id AND is_read = 0
            ORDER BY created_at DESC
        ");

        $stmt->execute([':user_id' => $userId]);

        $notifications = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $notifications[] = Notification::fromArray($row);
        }

        return $notifications;
    }

    public function markAsRead(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE notifications 
            SET is_read = 1 
            WHERE id = :id
        ");

        return $stmt->execute([':id' => $id]);
    }

    public function markAllRead(int $userId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE receiver_id = :user_id AND is_read = 0
        ");

        return $stmt->execute([':user_id' => $userId]);
    }

    public function countUnread(int $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM notifications
            WHERE receiver_id = :user_id AND is_read = 0
        ");

        $stmt->execute([':user_id' => $userId]);
        return (int)$stmt->fetchColumn();
    }
}
