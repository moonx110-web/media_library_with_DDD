<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure BASE_PATH is defined
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}

require BASE_PATH . '/view/layout/header.php';

// Initialize variables if not set from controller
if (!isset($notifications)) {
    $notifications = [];
    $unreadCount = 0;
}

// If variables are still empty, try to fetch from database
if (empty($notifications) && isset($_SESSION['user']['user_id'])) {
    try {
        if (!isset($db)) {
            $db = \App\DB\Database::getConnection();
        }
        
        use App\Notification\Infrastructure\Persistence\NotificationRepository;
        
        $notificationRepo = new NotificationRepository($db);
        $userId = (int)$_SESSION['user']['user_id'];
        $notifications = $notificationRepo->findByReceiver($userId);
        $unreadCount = $notificationRepo->countUnread($userId);
    } catch (Exception $e) {
        error_log("Notification fetch error: " . $e->getMessage());
    }
}
?>

<style>
.user-notification-board {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.notification-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    cursor: pointer;
    display: block;
    text-decoration: none;
    color: #333;
}

.notification-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.notification-card.unread {
    border-left: 5px solid #ff9800;
    background: #fffbf5;
}

.notification-card.read {
    border-left: 5px solid #4caf50;
    background: #fff;
}

.notification-title {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 10px;
    line-height: 1.4;
}

.notification-time {
    color: #999;
    font-size: 12px;
}

.notification-footer {
    margin-top: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-title {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
}

.unread-badge {
    font-size: 14px;
    padding: 8px 15px;
    border-radius: 20px;
}

.empty-box {
    background: #f9f9f9;
    padding: 60px 20px;
    border-radius: 12px;
    text-align: center;
    border: 1px dashed #ddd;
}

.empty-box h4 {
    margin-bottom: 10px;
    color: #666;
}

.mark-all-btn {
    margin-bottom: 20px;
}

.btn-mark-all {
    background: #6c757d;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-mark-all:hover {
    background: #5a6268;
}
</style>

<div class="user-notification-board">

    <div class="page-header">
        <h2 class="page-title">
            🔔 My Notifications
        </h2>

        <span class="badge bg-danger unread-badge" id="unread-count-badge">
            <?= $unreadCount ?> Unread
        </span>
    </div>

    <?php if (!empty($notifications)): ?>

    <div class="text-end mark-all-btn">
        <button id="mark-all-read" class="btn-mark-all">
            ✓ Mark All as Read
        </button>
    </div>

    <div id="notifications-list">
        <?php foreach ($notifications as $noti): ?>
        <?php
                // Handle both object and array formats
                if (is_object($noti)) {
                    $isRead = !$noti->isRead();
                    $message = $noti->message();
                    $id = $noti->id();
                    $createdAt = method_exists($noti, 'createdAt') ? $noti->createdAt() : date('Y-m-d H:i:s');
                } else {
                    $isRead = ($noti['is_read'] == 0);
                    $message = $noti['message'];
                    $id = $noti['id'];
                    $createdAt = $noti['created_at'] ?? date('Y-m-d H:i:s');
                }
                
                $targetUrl = BASE_URL . '/Public/index.php?page=my-borrows';
                $cardClass = $isRead ? 'unread' : 'read';
                ?>

        <div class="notification-card <?= $cardClass ?> user-noti-item" data-id="<?= $id ?>"
            data-url="<?= $targetUrl ?>" style="cursor: pointer;">

            <div class="notification-title">
                <?= htmlspecialchars($message) ?>
            </div>

            <div class="notification-time">
                📅 <?= date('Y-m-d H:i:s', strtotime($createdAt)) ?>
            </div>

            <div class="notification-footer">
                <?php if ($isRead): ?>
                <span class="badge bg-warning text-dark">
                    ● Unread
                </span>
                <?php else: ?>
                <span class="badge bg-secondary">
                    ✓ Read
                </span>
                <?php endif; ?>
            </div>

        </div>

        <?php endforeach; ?>
    </div>

    <?php else: ?>

    <div class="empty-box">
        <h4>📭 No Notifications Found</h4>
        <p class="text-muted mb-0">
            You don't have any notifications yet. When you receive notifications, they will appear here.
        </p>
    </div>

    <?php endif; ?>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Handle notification click
    $(document).on('click', '.user-noti-item', function(e) {
        e.preventDefault();

        let $this = $(this);
        let id = $this.data('id');
        let url = $this.data('url');

        // Mark as read via AJAX
        $.ajax({
            url: '<?= BASE_URL ?>/Public/index.php?page=notification_api&action=mark_read',
            type: 'POST',
            data: {
                id: id
            },
            success: function(response) {
                // Update UI
                $this.removeClass('unread').addClass('read');
                $this.find('.badge').removeClass('bg-warning text-dark').addClass(
                    'bg-secondary').text('✓ Read');

                // Update unread count
                let currentCount = parseInt($('#unread-count-badge').text());
                if (currentCount > 0) {
                    $('#unread-count-badge').text((currentCount - 1) + ' Unread');
                }

                // Redirect after marking as read
                window.location.href = url;
            },
            error: function() {
                // Still redirect even if AJAX fails
                window.location.href = url;
            }
        });
    });

    // Mark all as read
    $('#mark-all-read').on('click', function() {
        let userId = <?= json_encode($_SESSION['user']['user_id'] ?? 0) ?>;

        $.ajax({
            url: '<?= BASE_URL ?>/Public/index.php?page=notification_api&action=mark_all_read',
            type: 'POST',
            data: {
                user_id: userId
            },
            success: function(response) {
                // Update all notifications to read state
                $('.user-noti-item').each(function() {
                    $(this).removeClass('unread').addClass('read');
                    $(this).find('.badge').removeClass('bg-warning text-dark')
                        .addClass('bg-secondary').text('✓ Read');
                });

                // Update unread count
                $('#unread-count-badge').text('0 Unread');

                // Optional: Show success message
                alert('All notifications marked as read!');
            },
            error: function() {
                alert('Error marking notifications as read. Please try again.');
            }
        });
    });
});
</script>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>