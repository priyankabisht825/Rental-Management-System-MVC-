<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

class ChatModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DB::connect();
        $this->ensureTable();
    }

    // ── Auto-create table if not exists ──────────────────────────
    private function ensureTable(): void
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS chat_messages (
                id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
                sender_id   INT UNSIGNED NOT NULL,
                receiver_id INT UNSIGNED NOT NULL,
                message     TEXT         NOT NULL,
                is_read     TINYINT(1)   NOT NULL DEFAULT 0,
                created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                INDEX idx_chat_sender   (sender_id),
                INDEX idx_chat_receiver (receiver_id),
                INDEX idx_chat_convo    (sender_id, receiver_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    private function tableExists(string $table): bool
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*)
                 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = :table'
            );
            $stmt->execute([':table' => $table]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ── Send a message ────────────────────────────────────────────
    public function sendMessage(int $senderId, int $receiverId, string $message): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO chat_messages (sender_id, receiver_id, message, created_at)
             VALUES (:sender, :receiver, :msg, NOW())'
        );
        $stmt->execute([
            ':sender'   => $senderId,
            ':receiver' => $receiverId,
            ':msg'      => $message,
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ── Get conversation between two users ───────────────────────
    public function getConversation(int $userA, int $userB, int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT cm.id, cm.sender_id, cm.receiver_id, cm.message,
                    cm.is_read, cm.created_at,
                    u.name AS sender_name
             FROM   chat_messages cm
             JOIN   users u ON u.user_id = cm.sender_id
             WHERE  (cm.sender_id = :a AND cm.receiver_id = :b)
                 OR (cm.sender_id = :b2 AND cm.receiver_id = :a2)
             ORDER  BY cm.created_at ASC
             LIMIT  :lim'
        );
        $stmt->bindValue(':a',   $userA, PDO::PARAM_INT);
        $stmt->bindValue(':b',   $userB, PDO::PARAM_INT);
        $stmt->bindValue(':b2',  $userB, PDO::PARAM_INT);
        $stmt->bindValue(':a2',  $userA, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ── Get messages AFTER a given id (for polling) ──────────────
    public function getMessagesAfter(int $userA, int $userB, int $afterId): array
    {
        $stmt = $this->db->prepare(
            'SELECT cm.id, cm.sender_id, cm.receiver_id, cm.message,
                    cm.is_read, cm.created_at,
                    u.name AS sender_name
             FROM   chat_messages cm
             JOIN   users u ON u.user_id = cm.sender_id
             WHERE  ((cm.sender_id = :a AND cm.receiver_id = :b)
                  OR (cm.sender_id = :b2 AND cm.receiver_id = :a2))
               AND  cm.id > :after
             ORDER  BY cm.created_at ASC'
        );
        $stmt->bindValue(':a',     $userA, PDO::PARAM_INT);
        $stmt->bindValue(':b',     $userB, PDO::PARAM_INT);
        $stmt->bindValue(':b2',    $userB, PDO::PARAM_INT);
        $stmt->bindValue(':a2',    $userA, PDO::PARAM_INT);
        $stmt->bindValue(':after', $afterId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ── Mark messages as read ─────────────────────────────────────
    public function markRead(int $senderId, int $receiverId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE chat_messages
             SET    is_read = 1
             WHERE  sender_id = :sender AND receiver_id = :receiver AND is_read = 0'
        );
        $stmt->execute([':sender' => $senderId, ':receiver' => $receiverId]);
    }

    // ── Unread count for a user ───────────────────────────────────
    public function unreadCount(int $userId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM chat_messages
             WHERE  receiver_id = :uid AND is_read = 0'
        );
        $stmt->execute([':uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function getRecentConversations(int $userId, int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $hasAgents = $this->tableExists('agents');
        $agentCols = $hasAgents
            ? 'ag.agent_id, ag.title AS agent_title, ag.photo_url AS agent_photo,'
            : 'NULL AS agent_id, NULL AS agent_title, NULL AS agent_photo,';
        $agentJoin = $hasAgents
            ? 'LEFT JOIN agents ag ON ag.user_id = other_user.user_id AND ag.is_active = 1'
            : '';

        $stmt = $this->db->prepare(
            "SELECT latest.other_id,
                    other_user.name AS other_name,
                    other_user.email AS other_email,
                    $agentCols
                    cm.message AS last_message,
                    cm.created_at AS last_message_at,
                    cm.sender_id AS last_sender_id,
                    (
                        SELECT COUNT(*)
                        FROM chat_messages unread
                        WHERE unread.sender_id = latest.other_id
                          AND unread.receiver_id = :uid_unread
                          AND unread.is_read = 0
                    ) AS unread_count
             FROM (
                SELECT CASE
                           WHEN sender_id = :uid_pair THEN receiver_id
                           ELSE sender_id
                       END AS other_id,
                       MAX(id) AS last_id
                FROM chat_messages
                WHERE sender_id = :uid_sender OR receiver_id = :uid_receiver
                GROUP BY other_id
             ) latest
             INNER JOIN chat_messages cm ON cm.id = latest.last_id
             INNER JOIN users other_user ON other_user.user_id = latest.other_id
             $agentJoin
             ORDER BY cm.created_at DESC, cm.id DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':uid_unread', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':uid_pair', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':uid_sender', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':uid_receiver', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ── Get user info by user_id ──────────────────────────────────
    public function getUserById(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, name, email FROM users WHERE user_id = :uid LIMIT 1'
        );
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAgentByUserId(int $userId): ?array
    {
        if (!$this->tableExists('agents')) {
            return null;
        }

        try {
            $stmt = $this->db->prepare(
                'SELECT agent_id, user_id, title, photo_url
                 FROM agents
                 WHERE user_id = :uid AND is_active = 1
                 LIMIT 1'
            );
            $stmt->execute([':uid' => $userId]);
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function searchAgents(string $term, int $excludeUserId, int $limit = 8): array
    {
        $term = trim($term);
        $limit = max(1, min(20, $limit));

        if (!$this->tableExists('agents')) {
            return [];
        }

        try {
            $whereSearch = '';
            if ($term !== '') {
                $whereSearch = 'AND (
                        ag.title LIKE :term_title
                        OR u.name LIKE :term_name
                        OR u.email LIKE :term_email
                   )';
            }

            $stmt = $this->db->prepare(
                'SELECT ag.agent_id,
                        ag.user_id,
                        ag.title,
                        ag.photo_url,
                        u.name,
                        u.email
                 FROM agents ag
                 INNER JOIN users u ON u.user_id = ag.user_id
                 WHERE ag.is_active = 1
                   AND ag.user_id <> :exclude_uid
                   ' . $whereSearch . '
                 ORDER BY u.name ASC
                 LIMIT :lim'
            );
            $stmt->bindValue(':exclude_uid', $excludeUserId, PDO::PARAM_INT);
            if ($term !== '') {
                $like = '%' . $term . '%';
                $stmt->bindValue(':term_title', $like, PDO::PARAM_STR);
                $stmt->bindValue(':term_name', $like, PDO::PARAM_STR);
                $stmt->bindValue(':term_email', $like, PDO::PARAM_STR);
            }
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    // ── Get agent user_id from agent_id ──────────────────────────
    public function getUserIdFromAgentId(int $agentId): ?int
    {
        // agents table may not exist in all environments
        try {
            $stmt = $this->db->prepare(
                'SELECT user_id FROM agents WHERE agent_id = :id AND is_active = 1 LIMIT 1'
            );
            $stmt->execute([':id' => $agentId]);
            $row = $stmt->fetch();
            return $row ? (int) $row['user_id'] : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
