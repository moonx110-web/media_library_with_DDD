<?php

namespace App\Notification\Presentation\Controller;


use App\Notification\Application\Service\NotificationService;

class NotificationApiController
{
    public function __construct(
        private NotificationService $service
    ) {}

    public function send()
    {
        header('Content-Type: application/json');

        $result = $this->service->send(
            (int)$_POST['sender_id'],
            (int)$_POST['receiver_id'],
            $_POST['message']
        );

        echo json_encode(['status' => $result ? 'success' : 'error']);
    }

    public function fetch()
    {
        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'data' => $this->service->getUnread((int)$_GET['user_id'])
        ]);
    }

    public function markRead()
    {
        $this->service->markRead((int)$_POST['id']);
        echo json_encode(['status' => 'success']);
    }
}
