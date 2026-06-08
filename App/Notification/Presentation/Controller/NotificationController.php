<?php

namespace App\Notification\Presentation\Controller;

use App\Notification\Application\UseCase\GetNotifications;
use App\Notification\Application\UseCase\ReadNotification;
use App\Notification\Application\UseCase\MarkAllRead;

class NotificationController
{
    public function __construct(
        private GetNotifications $getNotifications,
        private ReadNotification $readNotification,
        private MarkAllRead $markAllRead
    ) {}

    /**
     * Show notification page
     */
    public function index(): void
    {
        $userId = (int)($_SESSION['user']['user_id'] ?? 0);

        $notifications =
            $this->getNotifications->execute($userId);

        require BASE_PATH .
            '/App/Notification/Presentation/View/notifications.php';
    }

    /**
     * Mark single notification as read
     */
    public function read(): void
    {
        $notificationId = (int)($_POST['id'] ?? 0);

        $success =
            $this->readNotification->execute($notificationId);

        header('Content-Type: application/json');

        echo json_encode([
            'success' => $success
        ]);

        exit;
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead(): void
    {
        $userId = (int)($_SESSION['user']['user_id'] ?? 0);

        $success =
            $this->markAllRead->execute($userId);

        header('Content-Type: application/json');

        echo json_encode([
            'success' => $success
        ]);

        exit;
    }
}
