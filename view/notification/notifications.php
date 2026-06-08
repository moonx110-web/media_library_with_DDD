<?php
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
        <span class="unread-badge"><?= $unreadCount ?> Unread</span>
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
    var userId = 
    <?= json_encode($_SESSION["user"]["user_id"] ?? 0) ?> ;
    $.ajax({
        url: "/MediaLibrary1/Public/index.php?page=notification_api&action=mark_all_read",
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
<?php require BASE_PATH . "/view/layout/footer.php"; ?>