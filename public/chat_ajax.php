<?php
declare(strict_types=1);

/**
 * chat_ajax.php
 * Pure PHP long-polling / AJAX endpoint for real-time chat.
 *
 * Actions:
 *   send    — POST: save message, return it as JSON
 *   poll    — GET:  return messages after ?after_id=N
 *   history — GET:  return last 50 messages
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/chat/ChatModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

// Auth check
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$myId       = (int) $_SESSION['user_id'];
$action     = $_GET['action'] ?? $_POST['action'] ?? '';
$otherIdRaw = $_GET['other_id'] ?? $_POST['other_id'] ?? 0;
$otherId    = (int) $otherIdRaw;

$chatModel = new ChatModel();

if ($action === 'recent') {
    $limit = (int) ($_GET['limit'] ?? 5);
    echo json_encode([
        'conversations' => $chatModel->getRecentConversations($myId, $limit),
        'unread_count'  => $chatModel->unreadCount($myId),
    ]);
    exit;
}

if ($action === 'search_agents') {
    if (($_SESSION['host_status'] ?? '') === 'approved') {
        echo json_encode(['agents' => []]);
        exit;
    }

    $term = trim((string) ($_GET['q'] ?? ''));
    echo json_encode([
        'agents' => $chatModel->searchAgents($term, $myId),
    ]);
    exit;
}

if ($otherId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid other_id']);
    exit;
}

//  SEND 
if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message'] ?? '');
    if ($msg === '') {
        echo json_encode(['error' => 'Empty message']);
        exit;
    }
    if (mb_strlen($msg) > 1000) {
        echo json_encode(['error' => 'Message too long']);
        exit;
    }

    $newId = $chatModel->sendMessage($myId, $otherId, $msg);

    // Also write to websocket broadcast file so WS server can broadcast
    $broadcastFile = __DIR__ . '/../websocket/broadcast.json';
    $payload = json_encode([
        'id'          => $newId,
        'sender_id'   => $myId,
        'receiver_id' => $otherId,
        'message'     => $msg,
        'sender_name' => $_SESSION['user_name'] ?? 'User',
        'created_at'  => date('Y-m-d H:i:s'),
        'ts'          => time(),
    ]);
    @file_put_contents($broadcastFile, $payload);

    echo json_encode([
        'ok'         => true,
        'id'         => $newId,
        'sender_id'  => $myId,
        'message'    => $msg,
        'sender_name'=> $_SESSION['user_name'] ?? 'You',
        'created_at' => date('Y-m-d H:i:s'),
    ]);
    exit;
}

// POLL (long-poll / short-poll) 
if ($action === 'poll') {
    $afterId = (int) ($_GET['after_id'] ?? 0);

    // Short-poll with up to 20s long-poll loop
    $timeout = 20;
    $start   = time();

    while (true) {
        $msgs = $chatModel->getMessagesAfter($myId, $otherId, $afterId);
        if (!empty($msgs)) {
            $chatModel->markRead($otherId, $myId); // mark their msgs read
            echo json_encode(['messages' => $msgs]);
            exit;
        }
        if ((time() - $start) >= $timeout) {
            echo json_encode(['messages' => []]);
            exit;
        }
        sleep(1);
    }
}

//  HISTORY
if ($action === 'history') {
    $msgs = $chatModel->getConversation($myId, $otherId);
    $chatModel->markRead($otherId, $myId);
    echo json_encode(['messages' => $msgs]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unknown action']);
