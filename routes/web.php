<?php

use App\DB\Database;

/* ================= CONTROLLERS ================= */
use App\Catalog\Presentation\Controller\CatalogController;
use App\Catalog\Presentation\Controller\DetailsController;
use App\Catalog\Presentation\Controller\SuggestController;

use App\User\Presentation\Controller\AuthController;
use App\User\Infrastructure\Persistence\UserRepository;

use App\Admin\Presentation\Controller\AdminUserController;
use App\Admin\Presentation\Controller\AdminReservationController;

use App\Borrow\Presentation\Controller\BorrowController;

use App\Payment\Presentation\Controller\PaymentController;
use App\Payment\Application\Service\PaymentService;
use App\Payment\Infrastructure\Persistence\PaymentRepository;

/* ================= SERVICES ================= */
use App\Borrow\Domain\Service\BorrowService;
use App\Borrow\Infrastructure\Persistence\BorrowRepository;

/* ================= REQUEST ================= */
use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;
use App\User\Presentation\Validate\Validator;
use App\Payment\Domain\Repository\PaymentRepositoryInterface;
use App\Application\Service\FormatService;
use App\Admin\Presentation\Controller\AdminPaymentController;
use App\Admin\Presentation\Controller\AdminNotificationController;

/* ================= NOTIFICATION ================= */
use App\Notification\Infrastructure\Persistence\NotificationRepository;
use App\Notification\Domain\Entity\Notification;

/* ================= DB ================= */

$db = Database::getConnection();

/* ================= REPOSITORIES ================= */
$borrowRepo  = new BorrowRepository($db);
$paymentRepo = new PaymentRepository($db);
$userRepo    = new UserRepository($db);

/* ⚠️ ADD MISSING SERVICES */
$catalogRepo = new \App\Catalog\Infrastructure\Persistence\CatalogRepository($db);
$catalogService = new \App\Catalog\Domain\Service\CatalogService($catalogRepo);
$userService = new \App\User\Domain\Service\UserService($userRepo);

/* ================= SERVICES ================= */
$borrowService  = new BorrowService($borrowRepo, $paymentRepo);
$paymentService = new PaymentService($paymentRepo);

$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';

// Function to ensure view files exist
function ensureNotificationViewFiles()
{
    $basePath = BASE_PATH;

    // Create notification directory if it doesn't exist
    $notifDir = $basePath . '/view/notification';
    if (!file_exists($notifDir)) {
        mkdir($notifDir, 0777, true);
    }

    // Create user-notifications.php if it doesn't exist
    $userViewPath = $notifDir . '/user-notifications.php';
    if (!file_exists($userViewPath)) {
        $userViewContent = '<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require BASE_PATH . "/view/layout/header.php";

if (!isset($notifications)) {
    $notifications = [];
    $unreadCount = 0;
}
?>
<style>
.notifications-container {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.header h2 {
    margin: 0;
    color: #333;
}

.unread-badge {
    background: #dc3545;
    color: white;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 14px;
}

.notification-item {
    border: 1px solid #e8e8e8;
    padding: 18px;
    margin-bottom: 12px;
    border-radius: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.notification-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.notification-item.unread {
    background: #fffbf0;
    border-left: 4px solid #ff9800;
}

.notification-item.read {
    background: #fff;
    border-left: 4px solid #4caf50;
}

.notification-message {
    font-size: 15px;
    margin-bottom: 10px;
    color: #333;
}

.notification-time {
    font-size: 12px;
    color: #999;
}

.btn-mark-all {
    background: #6c757d;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 20px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}
</style>
<div class="notifications-container">
    <div class="header">
        <h2>🔔 My Notifications</h2>
        <span class="unread-badge">' . '<?= $unreadCount ?>' . ' Unread</span>
    </div>
    <?php if (!empty($notifications)): ?>
    <div style="text-align: right; margin-bottom: 20px;">
        <button id="markAllReadBtn" class="btn-mark-all">✓ Mark All as Read</button>
    </div>
    <?php foreach ($notifications as $noti): ?>
    <?php
            if (is_object($noti)) {
                $isRead = !$noti->isRead();
                $message = $noti->message();
                $id = $noti->id();
                $createdAt = method_exists($noti, "createdAt") ? $noti->createdAt() : date("Y-m-d H:i:s");
            } else {
                $isRead = ($noti["is_read"] == 0);
                $message = $noti["message"];
                $id = $noti["id"];
                $createdAt = $noti["created_at"] ?? date("Y-m-d H:i:s");
            }
            ?>
    <div class="notification-item <?= $isRead ? "unread" : "read" ?> notification-row" data-id="<?= $id ?>"
        data-url="<?= BASE_URL ?>/Public/index.php?page=my-borrows">
        <div class="notification-message"><?= htmlspecialchars($message) ?></div>
        <div class="notification-time">📅 <?= date("Y-m-d H:i:s", strtotime($createdAt)) ?></div>
        <span class="notification-status"><?= $isRead ? "● Unread" : "✓ Read" ?></span>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="empty-state">
        <h4>📭 No Notifications</h4>
        <p>You don\'t have any notifications yet.</p>
    </div>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(".notification-row").on("click", function() {
        var id = $(this).data("id");
        var url = $(this).data("url");
        $.ajax({
            url: "' . BASE_URL . '/Public/index.php?page=notification_api&action=mark_read",
            type: "POST",
            data: {
                id: id
            },
            complete: function() {
                window.location.href = url;
            }
        });
    });
    $("#markAllReadBtn").on("click", function() {
        var userId = ' . '
        <?= json_encode($_SESSION["user"]["user_id"] ?? 0) ?> ' . ';
        $.ajax({
            url: "' . BASE_URL . '/Public/index.php?page=notification_api&action=mark_all_read",
            type: "POST",
            data: {
                user_id: userId
            },
            success: function() {
                location.reload();
            }
        });
    });
});
</script>
<?php require BASE_PATH . "/view/layout/footer.php"; ?>';
        file_put_contents($userViewPath, $userViewContent);
    }

    // Create notifications.php (admin view) if it doesn't exist
    $adminViewPath = $notifDir . '/notifications.php';
    if (!file_exists($adminViewPath)) {
        $adminViewContent = '<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require BASE_PATH . "/view/layout/header.php";

if (!isset($notifications)) {
    $notifications = [];
    $unreadCount = 0;
}
?>
<style>
.admin-notifications-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.unread-badge {
    background: #dc3545;
    color: white;
    padding: 6px 15px;
    border-radius: 20px;
}

.notification-item {
    border: 1px solid #e8e8e8;
    padding: 18px;
    margin-bottom: 12px;
    border-radius: 12px;
}

.notification-item.unread {
    background: #fffbf0;
    border-left: 4px solid #ff9800;
}

.btn-mark-all {
    background: #6c757d;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}
</style>
<div class="admin-notifications-container">
    <div class="header">
        <h2>🔔 Admin Notifications</h2>
        <span class="unread-badge">' . '<?= $unreadCount ?>' . ' Unread</span>
    </div>
    <?php if (!empty($notifications)): ?>
    <div style="text-align: right; margin-bottom: 20px;">
        <button id="markAllReadBtn" class="btn-mark-all">✓ Mark All as Read</button>
    </div>
    <?php foreach ($notifications as $noti): ?>
    <?php
            if (is_object($noti)) {
                $isRead = !$noti->isRead();
                $message = $noti->message();
                $createdAt = method_exists($noti, "createdAt") ? $noti->createdAt() : date("Y-m-d H:i:s");
            } else {
                $isRead = ($noti["is_read"] == 0);
                $message = $noti["message"];
                $createdAt = $noti["created_at"] ?? date("Y-m-d H:i:s");
            }
            ?>
    <div class="notification-item <?= $isRead ? "unread" : "read" ?>">
        <div class="notification-message"><?= htmlspecialchars($message) ?></div>
        <div class="notification-time">📅 <?= date("Y-m-d H:i:s", strtotime($createdAt)) ?></div>
        <span><?= $isRead ? "🔴 Unread" : "🟢 Read" ?></span>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="empty-state">
        <h4>📭 No Notifications</h4>
        <p>No notifications available.</p>
    </div>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#markAllReadBtn").on("click", function() {
    var userId = ' . '
    <?= json_encode($_SESSION["user"]["user_id"] ?? 0) ?> ' . ';
    $.ajax({
        url: "' . BASE_URL . '/Public/index.php?page=notification_api&action=mark_all_read",
        type: "POST",
        data: {
            user_id: userId
        },
        success: function() {
            location.reload();
        }
    });
});
</script>
<?php require BASE_PATH . "/view/layout/footer.php"; ?>';
        file_put_contents($adminViewPath, $adminViewContent);
    }
}

if ($page === 'notification_api') {
    header('Content-Type: application/json');

    $db = Database::getConnection();
    $notificationRepo = new NotificationRepository($db);

    if ($action === 'send') {
        $senderId = isset($_POST['sender_id']) ? (int)$_POST['sender_id'] : null;
        $receiverId = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : null;
        $message = $_POST['message'] ?? '';

        if ($senderId && $receiverId && $message) {
            try {
                $notification = Notification::create($senderId, $receiverId, $message);
                $result = $notificationRepo->create($notification);
                echo json_encode(['status' => 'success']);
            } catch (\Exception $e) {
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data missing']);
        }
        exit;
    }

    if ($action === 'fetch') {
        $userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
        if ($userId) {
            $notifications = $notificationRepo->findByReceiver($userId);
            $unreadNotifications = array_filter($notifications, function ($notif) {
                return !$notif->isRead();
            });
            $data = array_map(function ($notif) {
                return [
                    'id' => $notif->id(),
                    'message' => $notif->message(),
                    'is_read' => $notif->isRead()
                ];
            }, array_values($unreadNotifications));
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User ID missing']);
        }
        exit;
    }

    if ($action === 'mark_read') {
        $notificationId = isset($_POST['id']) ? (int)$_POST['id'] : null;
        if ($notificationId) {
            $result = $notificationRepo->markAsRead($notificationId);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Notification ID missing']);
        }
        exit;
    }

    if ($action === 'mark_all_read') {
        $userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;
        if ($userId) {
            $result = $notificationRepo->markAllRead($userId);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User ID missing']);
        }
        exit;
    }

    exit;
}

/* ================= 2. STANDARD PAGE ROUTER ================= */
switch ($page) {

    case 'catalog':
        $controller = new CatalogController($catalogService);
        $controller->index();
        break;

    case 'details':
        $controller = new DetailsController(
            $catalogService,
            $borrowRepo,
            $paymentRepo
        );
        $controller->show();
        break;

    case 'suggest':
        $controller = new SuggestController($formatService ?? null);
        $controller->index();
        break;

    case 'login':
        $controller = new AuthController($userService);
        $controller->login(new LoginRequest(), new Validator());
        break;

    case 'register':
        error_log("=== REGISTER ROUTE HIT ===");
        error_log("UserService: " . get_class($userService));

        $validator = new Validator();
        error_log("Validator created: " . get_class($validator));

        $request = new RegisterUserRequest();
        error_log("Request created: " . get_class($request));

        $controller = new AuthController($userService);
        error_log("Controller created");

        $controller->register($request, $validator);
        break;

    case 'logout':
        $controller = new AuthController($userService);
        $controller->logout();
        break;

    case 'admin-dashboard':
        $pageTitle = 'Admin Dashboard';
        $section = 'admin-dashboard';
        require BASE_PATH . '/view/admin-dashboard.php';
        break;

    case 'admin-users':
        $controller = new AdminUserController($userRepo);
        $controller->index();
        break;

    case 'admin-reservations':
        $controller = new AdminReservationController();
        $controller->index();
        break;

    case 'approve-borrow':
        $controller = new AdminReservationController();
        $controller->approve((int)$_GET['id']);
        break;

    case 'reject-borrow':
        $controller = new AdminReservationController();
        $controller->reject((int)$_GET['id']);
        break;

    case 'borrow':
        $controller = new BorrowController($borrowService);
        $controller->borrow();
        break;

    case 'return-book':
        $controller = new BorrowController($borrowService);
        $controller->returnBook();
        break;

    case 'my-borrows':
        $controller = new BorrowController($borrowService);
        $controller->myBorrows();
        break;

    case 'payment':
        $controller = new PaymentController($paymentService);
        $controller->show();
        break;

    case 'admin-payments':
        $controller = new AdminPaymentController($paymentRepo);
        $controller->index();
        break;

    case 'pay-process':
        $controller = new PaymentController($paymentService);
        $controller->process();
        break;

    case 'upload-proof':
        $controller = new PaymentController($paymentService);
        $controller->uploadProof();
        break;

    case 'invoice':
        $controller = new PaymentController($paymentService);
        $controller->invoice();
        break;

    case 'approve-payment':
        $controller = new AdminPaymentController($paymentRepo);
        $controller->approve((int)$_GET['id']);
        break;

    case 'notifications':
        // Ensure view files exist before loading
        ensureNotificationViewFiles();

        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/Public/index.php?page=login');
            exit;
        }

        // Get database connection
        $db = Database::getConnection();
        $notificationRepo = new NotificationRepository($db);
        $userId = (int)$_SESSION['user']['user_id'];

        $notifications = $notificationRepo->findByReceiver($userId);
        $unreadCount = $notificationRepo->countUnread($userId);

        // Load the appropriate view
        if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
            require BASE_PATH . '/view/notification/notifications.php';
        } else {
            require BASE_PATH . '/view/notification/user-notifications.php';
        }
        break;

    default:
        $controller = new CatalogController($catalogService);
        $controller->home();
        break;
}
