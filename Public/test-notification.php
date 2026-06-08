<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\DB\Database;
use App\Notification\Infrastructure\Persistence\NotificationRepository;

$db = Database::getConnection();
$repo = new NotificationRepository($db);

echo "NotificationRepository loaded successfully!";
