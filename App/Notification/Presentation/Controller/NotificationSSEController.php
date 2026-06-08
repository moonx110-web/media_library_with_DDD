<?php

namespace App\Notification\Presentation\Controller;

use App\Notification\Application\Service\NotificationService;

class NotificationSSEController
{
    public function stream(NotificationService $service, int $userId)
    {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');

        while (true) {

            echo "data: " . json_encode([
                'notifications' => $service->getUnread($userId),
                'count' => $service->countUnread($userId)
            ]) . "\n\n";

            ob_flush();
            flush();

            sleep(3);
        }
    }
}
