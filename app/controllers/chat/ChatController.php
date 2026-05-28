<?php
declare(strict_types=1);

require_once __DIR__ . '/../../models/chat/ChatModel.php';
require_once __DIR__ . '/../../models/user/PropertyModel.php'; // for agentDetail

class ChatController
{
    private ChatModel $chatModel;

    public function __construct()
    {
        $this->chatModel = new ChatModel();
    }

    //  Open chat with an agent 
    public function openChat(): void
    {
        // Must be logged in
        if (empty($_SESSION['user_id'])) {
            $redirectTarget = 'index.php?module=user&page=chat';
            if (!empty($_GET['agent_id'])) {
                $redirectTarget .= '&agent_id=' . (int) $_GET['agent_id'];
            } elseif (!empty($_GET['other_id'])) {
                $redirectTarget .= '&other_id=' . (int) $_GET['other_id'];
            }
            $redirect = urlencode($redirectTarget);
            header('Location: ' . URLROOT . '/index.php?module=user&page=login&redirect=' . $redirect);
            exit;
        }

        $myId          = (int) $_SESSION['user_id'];
        $agentId       = (int) ($_GET['agent_id'] ?? 0);
        $requestedUser = (int) ($_GET['other_id'] ?? 0);
        $isHost        = ($_SESSION['host_status'] ?? '') === 'approved';
        $me            = $this->chatModel->getUserById($myId);

        if (!$me) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        $recentConversations = $this->chatModel->getRecentConversations($myId, 10);

        if ($agentId <= 0 && $requestedUser <= 0) {
            $this->render('user/chat.php', [
                'pageTitle' => 'Messages | RealSpace',
                'pageData'  => [
                    'my_id'                => $myId,
                    'my_name'              => $me['name'],
                    'other_id'             => 0,
                    'other_name'           => '',
                    'other_photo'          => null,
                    'other_label'          => '',
                    'messages'             => [],
                    'recent_conversations' => $recentConversations,
                    'can_search_agents'    => !$isHost,
                ],
            ]);
            return;
        }

        $otherId = $requestedUser;
        $otherPhoto = null;
        $otherLabel = 'User';

        if ($agentId > 0) {
            $otherId = $this->chatModel->getUserIdFromAgentId($agentId) ?? 0;
            $otherLabel = 'Agent';
        } else {
            $agentData = $this->chatModel->getAgentByUserId($otherId);
            if ($agentData) {
                $agentId = (int) $agentData['agent_id'];
                $otherPhoto = $agentData['photo_url'] ?? null;
                $otherLabel = 'Agent';
            }
        }

        if (!$otherId) {
            $_SESSION['flash_toast'] = [
                'type'    => 'danger',
                'message' => 'Chat user not found.',
            ];
            header('Location: ' . URLROOT . '/index.php?module=user&page=chat');
            exit;
        }

        // Can't chat with yourself
        if ($otherId === $myId) {
            $_SESSION['flash_toast'] = [
                'type'    => 'warning',
                'message' => 'You cannot start a chat with yourself.',
            ];
            header('Location: ' . URLROOT . '/index.php?module=user&page=chat');
            exit;
        }

        // Get both users' info
        $other = $this->chatModel->getUserById($otherId);

        if (!$other) {
            $_SESSION['flash_toast'] = [
                'type'    => 'danger',
                'message' => 'Chat user not found.',
            ];
            header('Location: ' . URLROOT . '/index.php?module=user&page=chat');
            exit;
        }

        // Get agent photo from agents table if possible
        if ($agentId > 0 && !$otherPhoto) {
            require_once __DIR__ . '/../../models/user/PropertyModel.php';
            try {
                $propModel  = new PropertyModel();
                $agentData  = $propModel->agentDetail($agentId);
                $otherPhoto = $agentData['photo_url'] ?? null;
            } catch (\Throwable $e) {
                // silently ignore if agents table missing
            }
        }

        // Load last 50 messages
        $messages = $this->chatModel->getConversation($myId, $otherId, 50);

        // Mark incoming messages as read
        $this->chatModel->markRead($otherId, $myId);

        $this->render('user/chat.php', [
            'pageTitle'  => 'Chat with ' . htmlspecialchars($other['name'], ENT_QUOTES) . ' | RealSpace',
            'pageData'   => [
                'my_id'       => $myId,
                'my_name'     => $me['name'],
                'other_id'    => $otherId,
                'other_name'  => $other['name'],
                'other_photo' => $otherPhoto,
                'other_label' => $otherLabel,
                'messages'    => $messages,
                'recent_conversations' => $recentConversations,
                'can_search_agents' => !$isHost,
            ],
        ]);
    }

    // Render using user layout 
    private function render(string $view, array $data = []): void
    {
        $data['viewPath']  = __DIR__ . '/../../views/' . $view;
        $data['assetBase'] = defined('URLROOT') ? URLROOT . '/assets' : 'assets';
        $data['imageBase'] = defined('URLROOT') ? URLROOT . '/assets/images/user' : 'assets/images/user';

        if (!file_exists($data['viewPath'])) {
            die('View not found: ' . $data['viewPath']);
        }

        extract($data);
        require __DIR__ . '/../../views/layouts/user.php';
    }
}
