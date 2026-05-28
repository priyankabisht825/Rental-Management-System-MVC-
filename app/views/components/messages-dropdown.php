<?php

require_once __DIR__ . '/../../models/chat/ChatModel.php';

$messageUnreadCount = 0;
$messageConversations = [];

if (!empty($_SESSION['user_id'])) {
    try {
        $messageModel = new ChatModel();
        $messageUnreadCount = $messageModel->unreadCount((int) $_SESSION['user_id']);
        $messageConversations = $messageModel->getRecentConversations((int) $_SESSION['user_id'], 5);
    } catch (Throwable $e) {
        $messageUnreadCount = 0;
        $messageConversations = [];
    }
}

$messageInitials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $first = $parts[0][0] ?? 'U';
    $second = $parts[1][0] ?? '';
    return strtoupper($first . $second);
};

$messageTime = static function (?string $date): string {
    if (!$date) {
        return '';
    }

    $timestamp = strtotime($date);
    if (!$timestamp) {
        return '';
    }

    $diff = time() - $timestamp;
    if ($diff < 60) {
        return 'now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . 'm';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . 'h';
    }

    return date('d M', $timestamp);
};
?>

<?php if (!empty($_SESSION['user_id'])): ?>
    <li class="nav-item dropdown ms-lg-2 mt-3 mt-lg-0">
        <button class="btn message-menu-btn dropdown-toggle <?= $currentPage === 'chat' ? 'active' : '' ?>"
                type="button"
                data-bs-toggle="dropdown"
                data-bs-auto-close="outside"
                aria-expanded="false"
                aria-label="Open messages">
            <i class="fa-regular fa-message"></i>
            <span>Messages</span>
            <?php if ($messageUnreadCount > 0): ?>
                <span class="message-badge"><?= $messageUnreadCount > 9 ? '9+' : (int) $messageUnreadCount ?></span>
            <?php endif; ?>
        </button>

        <div class="dropdown-menu dropdown-menu-end message-dropdown border-0 shadow-lg">
            <div class="message-dropdown-title">
                <i class="fa-regular fa-message"></i>
                <span>Recent messages</span>
            </div>

            <?php if (empty($messageConversations)): ?>
                <div class="message-empty">
                    <i class="fa-regular fa-comments"></i>
                    <span>No messages yet</span>
                </div>
            <?php else: ?>
                <?php foreach ($messageConversations as $conversation): ?>
                    <?php
                    $otherName = (string) ($conversation['other_name'] ?? 'User');
                    $photo = (string) ($conversation['agent_photo'] ?? '');
                    $lastMessage = trim((string) ($conversation['last_message'] ?? ''));
                    $unread = (int) ($conversation['unread_count'] ?? 0);
                    $chatUrl = $userPageUrl('chat', ['other_id' => (int) ($conversation['other_id'] ?? 0)]);
                    ?>
                    <a class="message-row <?= $unread > 0 ? 'has-unread' : '' ?>" href="<?= htmlspecialchars($chatUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="message-avatar">
                            <?php if ($photo !== ''): ?>
                                <img src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($otherName, ENT_QUOTES, 'UTF-8') ?>">
                            <?php else: ?>
                                <?= htmlspecialchars($messageInitials($otherName), ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </span>
                        <span class="message-copy">
                            <span class="message-name"><?= htmlspecialchars($otherName, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="message-preview"><?= htmlspecialchars($lastMessage !== '' ? $lastMessage : 'No message text', ENT_QUOTES, 'UTF-8') ?></span>
                        </span>
                        <span class="message-meta">
                            <span><?= htmlspecialchars($messageTime($conversation['last_message_at'] ?? null), ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if ($unread > 0): ?>
                                <span class="message-count"><?= $unread > 9 ? '9+' : $unread ?></span>
                            <?php endif; ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>

            <a class="message-view-all" href="<?= $userPageUrl('chat') ?>">View all chats</a>
        </div>
    </li>
<?php endif; ?>
