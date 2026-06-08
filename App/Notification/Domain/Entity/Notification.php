<?php

namespace App\Notification\Domain\Entity;

class Notification
{
    public function __construct(
        private int $id,
        private int $senderId,
        private int $receiverId,
        private string $message,
        private bool $isRead = false,
        private ?string $createdAt = null
    ) {
        if ($this->createdAt === null) {
            $this->createdAt = date('Y-m-d H:i:s');
        }
    }

    // ===== Business Rules =====

    public static function create(int $senderId, int $receiverId, string $message): self
    {
        if (trim($message) === '') {
            throw new \InvalidArgumentException("Notification message cannot be empty");
        }

        return new self(
            id: 0,
            senderId: $senderId,
            receiverId: $receiverId,
            message: $message,
            isRead: false
        );
    }

    public function markAsRead(): void
    {
        $this->isRead = true;
    }

    public function isUnread(): bool
    {
        return !$this->isRead;
    }

    // ===== Getters =====

    public function id(): int
    {
        return $this->id;
    }

    public function senderId(): int
    {
        return $this->senderId;
    }

    public function receiverId(): int
    {
        return $this->receiverId;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function isRead(): bool
    {
        return $this->isRead;
    }

    public function createdAt(): string
    {
        return $this->createdAt;
    }

    // ===== Factory Methods =====

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int)$data['id'],
            senderId: (int)$data['sender_id'],
            receiverId: (int)$data['receiver_id'],
            message: $data['message'],
            isRead: (bool)$data['is_read'],
            createdAt: $data['created_at'] ?? date('Y-m-d H:i:s')
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'sender_id' => $this->senderId,
            'receiver_id' => $this->receiverId,
            'message' => $this->message,
            'is_read' => $this->isRead,
            'created_at' => $this->createdAt
        ];
    }
}
