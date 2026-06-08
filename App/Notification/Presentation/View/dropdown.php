<div class="dropdown-menu dropdown-menu-end p-0" style="width:350px;">

    <div class="p-3 border-bottom">

        <strong>
            Notifications
        </strong>

    </div>

    <?php foreach ($notifications as $notification): ?>

        <a href="<?= BASE_URL ?>/Public/index.php?page=notifications" class="dropdown-item py-3">

            <div>

                <?= htmlspecialchars(
                    $notification['message']
                ) ?>

            </div>

            <small class="text-muted">

                <?= $notification['created_at'] ?>

            </small>

        </a>

    <?php endforeach; ?>

    <div class="border-top text-center">

        <a class="dropdown-item" href="<?= BASE_URL ?>/Public/index.php?page=notifications">

            View All Notifications

        </a>

    </div>

</div>