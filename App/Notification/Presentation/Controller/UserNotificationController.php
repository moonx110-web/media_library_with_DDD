<?php

namespace App\Notification\Presentation\Controller;

use App\DB\Database;
use App\Notification\Infrastructure\Persistence\NotificationRepository;

class UserNotificationController
{
    public function index(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/Public/index.php?page=login');
            exit;
        }

        try {
            // Get database connection
            $db = Database::getConnection();
            $notificationRepo = new NotificationRepository($db);

            $userId = (int)($_SESSION['user']['user_id'] ?? 0);

            // Get notifications using repository
            $notifications = $notificationRepo->findByReceiver($userId);
            $unreadCount = $notificationRepo->countUnread($userId);

            // Load the view
            require BASE_PATH . '/view/notification/user-notifications.php';
        } catch (\Exception $e) {
            error_log("Notification Controller Error: " . $e->getMessage());
            $notifications = [];
            $unreadCount = 0;
            require BASE_PATH . '/view/notification/user-notifications.php';
        }
    }
}
