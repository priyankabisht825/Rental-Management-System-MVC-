<?php
declare(strict_types=1);

/**
 * websocket/chat_server.php
 * ─────────────────────────
 * Pure PHP WebSocket server using Ratchet.
 *
 * HOW TO RUN (from project root):
 *   php websocket/chat_server.php
 *
 * Runs on ws://localhost:8080
 *
 * REQUIREMENTS:
 *   composer require cboden/ratchet
 *
 * HOW IT WORKS:
 *   - Each browser connects with ?user_id=X&other_id=Y
 *   - Server keeps a map: user_id => connection
 *   - When user A sends a message, server forwards it to user B in real-time
 *   - Messages are also saved to DB inside ChatModel
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/chat/ChatModel.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

class ChatServer implements MessageComponentInterface
{
    /** @var array<int, ConnectionInterface> user_id => connection */
    private array $clients = [];

    public function onOpen(ConnectionInterface $conn): void
    {
        // Parse query string from URL: ws://host:8080?user_id=5
        $query = $conn->httpRequest->getUri()->getQuery();
        parse_str($query, $params);

        $userId = (int) ($params['user_id'] ?? 0);
        if ($userId <= 0) {
            $conn->close();
            return;
        }

        $conn->userId = $userId;
        $this->clients[$userId] = $conn;

        echo "[WS] User {$userId} connected. Total: " . count($this->clients) . "\n";
    }

    public function onMessage(ConnectionInterface $from, $data): void
    {
        $payload = json_decode($data, true);
        if (!is_array($payload)) return;

        $senderId   = (int) ($from->userId ?? 0);
        $receiverId = (int) ($payload['receiver_id'] ?? 0);
        $message    = trim((string) ($payload['message'] ?? ''));

        if ($senderId <= 0 || $receiverId <= 0 || $message === '') return;
        if (mb_strlen($message) > 1000) return;

        // Save to DB
        $chatModel = new ChatModel();
        $newId     = $chatModel->sendMessage($senderId, $receiverId, $message);

        // Get sender name
        $sender     = $chatModel->getUserById($senderId);
        $senderName = $sender['name'] ?? 'User';

        $outgoing = json_encode([
            'id'          => $newId,
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'message'     => $message,
            'sender_name' => $senderName,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        // Send back to sender (confirmation)
        $from->send($outgoing);

        // Forward to receiver if online
        if (isset($this->clients[$receiverId])) {
            $this->clients[$receiverId]->send($outgoing);
        }

        echo "[WS] Msg from {$senderId} to {$receiverId}: " . mb_substr($message, 0, 40) . "\n";
    }

    public function onClose(ConnectionInterface $conn): void
    {
        $userId = $conn->userId ?? 0;
        unset($this->clients[$userId]);
        echo "[WS] User {$userId} disconnected. Total: " . count($this->clients) . "\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e): void
    {
        echo "[WS] Error: " . $e->getMessage() . "\n";
        $conn->close();
    }
}

$port   = 8080;
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ChatServer()
        )
    ),
    $port
);

echo "====================================\n";
echo " RealSpaces Chat WebSocket Server\n";
echo " Listening on ws://0.0.0.0:{$port}\n";
echo " Press Ctrl+C to stop\n";
echo "====================================\n";

$server->run();
