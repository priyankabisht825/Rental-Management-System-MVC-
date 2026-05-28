<?php
/**
 * app/views/user/chat.php
 * Chat window between logged-in user and an agent/host.
 *
 * Required $pageData keys:
 *   my_id        int   — logged-in user's user_id
 *   my_name      string
 *   other_id     int   — the person being chatted with (agent's user_id)
 *   other_name   string
 *   other_photo  string|null
 *   messages     array — initial 50 messages from DB
 */

$myId       = (int)  ($pageData['my_id']      ?? 0);
$myName     = (string)($pageData['my_name']   ?? 'You');
$otherId    = (int)  ($pageData['other_id']   ?? 0);
$otherName  = (string)($pageData['other_name'] ?? 'Agent');
$otherPhoto = $pageData['other_photo'] ?? null;
$otherLabel = (string)($pageData['other_label'] ?? 'Agent');
$messages   = $pageData['messages']   ?? [];
$recentConversations = $pageData['recent_conversations'] ?? [];
$canSearchAgents = !empty($pageData['can_search_agents']);
$wsPort     = 8080;

if ($myId <= 0) {
    echo '<div class="container py-5 mt-5 text-center"><h3>Invalid chat session.</h3>
          <a href="' . $userPageUrl('agents') . '" class="btn btn-primary mt-3">Back to Agents</a></div>';
    return;
}

$defaultAvatar = default_user_avatar_url();
$avatar        = $otherPhoto ?: $defaultAvatar;

// Ajax endpoint URL
$ajaxUrl = (defined('URLROOT') ? URLROOT : '') . '/chat_ajax.php';

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $first = $parts[0][0] ?? 'U';
    $second = $parts[1][0] ?? '';
    return strtoupper($first . $second);
};

$shortTime = static function (?string $date): string {
    $timestamp = $date ? strtotime($date) : false;
    return $timestamp ? date('d M', $timestamp) : '';
};
?>

<style>
/* ── Chat Page Styles ────────────────────────────────────── */
.chat-wrapper {
    min-height: 100vh;
    padding-top: 90px;
    padding-bottom: 30px;
    background: var(--bg-primary, #f8f9fa);
}
.chat-container {
    max-width: 820px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    height: calc(100vh - 130px);
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
}
.chat-search-panel {
    max-width: 820px;
    margin: 0 auto 14px;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.chat-search-box {
    position: relative;
}
.chat-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #8a94a6;
}
.chat-search-box input {
    width: 100%;
    border: 1.5px solid #e0e0e0;
    border-radius: 999px;
    padding: 10px 14px 10px 40px;
    outline: none;
}
.chat-search-box input:focus {
    border-color: #667eea;
}
.agent-search-results {
    display: none;
    margin-top: 10px;
    border: 1px solid #edf2f7;
    border-radius: 12px;
    overflow: hidden;
}
.agent-search-result {
    display: grid;
    grid-template-columns: 42px 1fr auto;
    gap: 12px;
    align-items: center;
    padding: 10px 12px;
    color: #1f2937;
    text-decoration: none;
    border-bottom: 1px solid #edf2f7;
}
.agent-search-result:last-child {
    border-bottom: 0;
}
.agent-search-result:hover {
    background: #f8fafc;
    color: #1f2937;
}
.agent-search-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #eef2ff;
    color: #667eea;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    overflow: hidden;
}
.agent-search-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.agent-search-name,
.agent-search-title {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.agent-search-name {
    font-weight: 700;
}
.agent-search-title {
    color: #6b7280;
    font-size: 0.86rem;
}
.chat-picker {
    background: #fff;
    border-radius: 14px;
    padding: 18px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.chat-picker-list {
    display: grid;
    gap: 8px;
    margin-top: 12px;
}
.chat-picker-row {
    display: grid;
    grid-template-columns: 42px 1fr auto;
    gap: 12px;
    align-items: center;
    padding: 10px;
    border: 1px solid #edf2f7;
    border-radius: 12px;
    color: #1f2937;
    text-decoration: none;
    background: #fff;
}
.chat-picker-row:hover {
    color: #1f2937;
    border-color: #c7d2fe;
    background: #f8fafc;
}
.chat-picker-row.has-unread {
    background: #eef2ff;
    border-color: #c7d2fe;
}
.chat-picker-unread {
    min-width: 24px;
    height: 24px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #6366f1;
    color: #fff;
    font-size: 0.78rem;
    font-weight: 700;
}
.chat-picker-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #eef2ff;
    color: #667eea;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 700;
}
.chat-picker-name,
.chat-picker-preview {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.chat-picker-name {
    font-weight: 700;
}
.chat-picker-preview {
    color: #6b7280;
    font-size: 0.88rem;
}
.chat-header {
    background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    border-bottom: 1px solid #e9ecef;
    box-shadow: 0 1px 0 rgba(15, 23, 42, .03);
}
.chat-header img {
    width: 46px; height: 46px;
    border-radius: 50%; object-fit: cover;
    border: 2px solid #e9ecef;
}
.chat-header .status-dot {
    width: 10px; height: 10px;
    background: #28a745; border-radius: 50%;
    display: inline-block; margin-left: 6px;
}
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 22px;
    background:
        radial-gradient(circle at top left, rgba(99, 102, 241, 0.07), transparent 28%),
        linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
    display: flex;
    flex-direction: column;
    gap: 10px;
    scroll-behavior: smooth;
}
.chat-messages::-webkit-scrollbar { width: 5px; }
.chat-messages::-webkit-scrollbar-track { background: transparent; }
.chat-messages::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

.msg-bubble {
    max-width: 70%;
    padding: 11px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    line-height: 1.5;
    word-break: break-word;
    position: relative;
}
.msg-bubble .msg-time {
    font-size: 0.72rem;
    opacity: .6;
    display: block;
    margin-top: 4px;
}
.msg-sent {
    align-self: flex-end;
    background: linear-gradient(135deg, #5867f2 0%, #06b6d4 100%);
    color: #fff;
    border-bottom-right-radius: 6px;
    box-shadow: 0 8px 18px rgba(88, 103, 242, .22);
}
.msg-received {
    align-self: flex-start;
    background: #fff;
    color: #333;
    border-bottom-left-radius: 6px;
    border: 1px solid #e8eef7;
    box-shadow: 0 5px 14px rgba(15, 23, 42, .06);
}
.msg-received .msg-sender-name {
    font-size: 0.75rem;
    font-weight: 600;
    color: #667eea;
    margin-bottom: 3px;
    display: block;
}

.chat-footer {
    background: #fff;
    padding: 15px 16px;
    border-top: 1px solid #e9ecef;
    box-shadow: 0 -2px 8px rgba(0,0,0,.04);
}
.chat-input-row {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}
.chat-input-row textarea {
    flex: 1;
    border: 1.5px solid #e0e0e0;
    border-radius: 22px;
    padding: 10px 16px;
    resize: none;
    font-size: 0.92rem;
    outline: none;
    transition: border-color .2s;
    max-height: 100px;
    overflow-y: auto;
}
.chat-input-row textarea:focus { border-color: #667eea; }
.btn-send {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff; border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0;
    transition: transform .15s;
}
.btn-send:hover { transform: scale(1.08); }
.btn-send:disabled { opacity: .5; cursor: not-allowed; transform: none; }

.chat-date-divider {
    text-align: center;
    font-size: 0.75rem;
    color: #888;
    margin: 6px 0;
    position: relative;
}
.chat-date-divider::before, .chat-date-divider::after {
    content: '';
    display: inline-block;
    width: 30%;
    height: 1px;
    background: #ddd;
    vertical-align: middle;
    margin: 0 8px;
}
#ws-status {
    font-size: 0.75rem;
    padding: 2px 10px;
    border-radius: 20px;
    margin-left: auto;
}
.ws-online  { background:#d4edda; color:#155724; }
.ws-offline { background:#f8d7da; color:#721c24; }
.ws-polling { background:#fff3cd; color:#856404; }
</style>

<div class="chat-wrapper">
    <div class="container">
        <?php if ($canSearchAgents): ?>
            <div class="chat-search-panel">
                <div class="chat-search-box">
                    <i class="fas fa-search"></i>
                    <input type="search" id="agentSearchInput" placeholder="Search agents to message" autocomplete="off">
                </div>
                <div class="agent-search-results" id="agentSearchResults"></div>
            </div>
        <?php endif; ?>

        <div class="chat-container shadow">

            <!-- Header -->
            <div class="chat-header">
                <a href="<?= $userPageUrl('chat') ?>" class="btn btn-sm btn-light rounded-circle me-1" title="Back">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <?php if ($otherId > 0): ?>
                    <img src="<?= htmlspecialchars($avatar, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($otherName, ENT_QUOTES) ?>">
                    <div class="flex-grow-1">
                        <div class="fw-bold"><?= htmlspecialchars($otherName, ENT_QUOTES) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($otherLabel, ENT_QUOTES) ?></div>
                    </div>
                    <span id="ws-status" class="ws-polling">Connecting...</span>
                <?php else: ?>
                    <div class="flex-grow-1">
                        <div class="fw-bold">Messages</div>
                        <div class="small text-muted">Recent conversations</div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Messages -->
            <div class="chat-messages" id="chatMessages">
                <?php if ($otherId <= 0): ?>
                    <div class="chat-picker">
                        <div class="fw-bold">Recent messages</div>
                        <?php if (empty($recentConversations)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-comments fa-2x mb-2"></i>
                                <p class="mb-0">No messages yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="chat-picker-list">
                                <?php foreach ($recentConversations as $conversation): ?>
                                    <?php
                                    $chatName = (string) ($conversation['other_name'] ?? 'User');
                                    $chatUrl = $userPageUrl('chat', ['other_id' => (int) ($conversation['other_id'] ?? 0)]);
                                    $unreadCount = (int) ($conversation['unread_count'] ?? 0);
                                    ?>
                                    <a class="chat-picker-row <?= $unreadCount > 0 ? 'has-unread' : '' ?>" href="<?= htmlspecialchars($chatUrl, ENT_QUOTES, 'UTF-8') ?>">
                                        <span class="chat-picker-avatar"><?= htmlspecialchars($initials($chatName), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span>
                                            <span class="chat-picker-name"><?= htmlspecialchars($chatName, ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="chat-picker-preview"><?= htmlspecialchars((string) ($conversation['last_message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                        <span class="d-flex flex-column align-items-end gap-1">
                                            <span class="small text-muted"><?= htmlspecialchars($shortTime($conversation['last_message_at'] ?? null), ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php if ($unreadCount > 0): ?>
                                                <span class="chat-picker-unread"><?= $unreadCount > 9 ? '9+' : $unreadCount ?></span>
                                            <?php endif; ?>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif (empty($messages)): ?>
                    <div class="text-center text-muted py-4" id="emptyState">
                        <i class="fas fa-comments fa-2x mb-2"></i>
                        <p class="mb-0">No messages yet.<br>Send the first message!</p>
                    </div>
                <?php else: ?>
                    <?php
                    $lastDate = '';
                    foreach ($messages as $m):
                        $isSent  = (int)$m['sender_id'] === $myId;
                        $dateStr = date('d M Y', strtotime($m['created_at']));
                        $timeStr = date('h:i A', strtotime($m['created_at']));
                    ?>
                        <?php if ($dateStr !== $lastDate): $lastDate = $dateStr; ?>
                            <div class="chat-date-divider"><?= htmlspecialchars($dateStr) ?></div>
                        <?php endif; ?>
                        <div class="msg-bubble <?= $isSent ? 'msg-sent' : 'msg-received' ?>"
                             data-id="<?= (int)$m['id'] ?>">
                            <?php if (!$isSent): ?>
                                <span class="msg-sender-name"><?= htmlspecialchars($m['sender_name'], ENT_QUOTES) ?></span>
                            <?php endif; ?>
                            <?= nl2br(htmlspecialchars($m['message'], ENT_QUOTES)) ?>
                            <span class="msg-time"><?= $timeStr ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Footer / Input -->
            <div class="chat-footer">
                <div class="chat-input-row">
                    <textarea id="msgInput" rows="1"
                              placeholder="Type a message…"
                              <?= $otherId <= 0 ? 'disabled' : '' ?>
                              maxlength="1000"></textarea>
                    <button class="btn-send" id="sendBtn" title="Send" <?= $otherId <= 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <?php if ($otherId > 0): ?>
                    <div class="small text-muted mt-1" style="font-size:.72rem">
                        Press <kbd>Enter</kbd> to send &nbsp;·&nbsp; <kbd>Shift+Enter</kbd> for new line
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    const MY_ID       = <?= $myId ?>;
    const OTHER_ID    = <?= $otherId ?>;
    const MY_NAME     = <?= json_encode($myName) ?>;
    const AJAX_URL    = <?= json_encode($ajaxUrl) ?>;
    const WS_URL      = 'ws://' + location.hostname + ':<?= $wsPort ?>?user_id=' + MY_ID;

    const chatBox  = document.getElementById('chatMessages');
    const input    = document.getElementById('msgInput');
    const sendBtn  = document.getElementById('sendBtn');
    const wsStatus = document.getElementById('ws-status');
    const agentSearchInput = document.getElementById('agentSearchInput');
    const agentSearchResults = document.getElementById('agentSearchResults');

    let lastMsgId  = <?= !empty($messages) ? (int)end($messages)['id'] : 0 ?>;
    let ws         = null;
    let wsReady    = false;
    let pollTimer  = null;

    // ── Helpers ──────────────────────────────────────────────────
    function scrollBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function formatTime(dateStr) {
        const d = new Date(dateStr.replace(' ', 'T'));
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function appendMessage(msg) {
        // Remove empty state if present
        const empty = document.getElementById('emptyState');
        if (empty) empty.remove();

        // Avoid duplicate
        if (document.querySelector('[data-id="' + msg.id + '"]')) return;

        const isSent = parseInt(msg.sender_id) === MY_ID;
        const div    = document.createElement('div');
        div.className = 'msg-bubble ' + (isSent ? 'msg-sent' : 'msg-received');
        div.dataset.id = msg.id;

        let html = '';
        if (!isSent) {
            html += '<span class="msg-sender-name">' + escHtml(msg.sender_name || 'Agent') + '</span>';
        }
        html += escHtml(msg.message).replace(/\n/g, '<br>');
        html += '<span class="msg-time">' + formatTime(msg.created_at) + '</span>';
        div.innerHTML = html;

        chatBox.appendChild(div);
        if (msg.id > lastMsgId) lastMsgId = parseInt(msg.id);
        scrollBottom();
    }

    function escHtml(str) {
        const d = document.createElement('div');
        d.appendChild(document.createTextNode(str));
        return d.innerHTML;
    }

    function setStatus(label, cls) {
        if (!wsStatus) return;
        wsStatus.textContent = label;
        wsStatus.className   = 'ws-' + cls;
    }

    // ── WebSocket ─────────────────────────────────────────────────
    function connectWS() {
        try {
            ws = new WebSocket(WS_URL);
        } catch (e) {
            startPolling();
            return;
        }

        ws.onopen = function () {
            wsReady = true;
            stopPolling();
            setStatus('Live', 'online');
        };

        ws.onmessage = function (e) {
            try {
                const msg = JSON.parse(e.data);
                if ((parseInt(msg.sender_id) === OTHER_ID && parseInt(msg.receiver_id) === MY_ID) ||
                    (parseInt(msg.sender_id) === MY_ID && parseInt(msg.receiver_id) === OTHER_ID)) {
                    appendMessage(msg);
                }
            } catch (_) {}
        };

        ws.onclose = function () {
            wsReady = false;
            setStatus('Polling', 'polling');
            startPolling();
            // Try reconnect after 5s
            setTimeout(connectWS, 5000);
        };

        ws.onerror = function () {
            wsReady = false;
            setStatus('Polling', 'polling');
            startPolling();
        };
    }

    // ── Polling Fallback ──────────────────────────────────────────
    function startPolling() {
        if (pollTimer) return;
        setStatus('Polling', 'polling');
        poll();
    }

    function stopPolling() {
        if (pollTimer) { clearTimeout(pollTimer); pollTimer = null; }
    }

    function poll() {
        fetch(AJAX_URL + '?action=poll&other_id=' + OTHER_ID + '&after_id=' + lastMsgId)
            .then(r => r.json())
            .then(data => {
                if (data.messages && data.messages.length) {
                    data.messages.forEach(appendMessage);
                }
                if (!wsReady) pollTimer = setTimeout(poll, 2000);
            })
            .catch(() => {
                if (!wsReady) pollTimer = setTimeout(poll, 3000);
            });
    }

    // ── Send Message ──────────────────────────────────────────────
    function sendMessage() {
        if (OTHER_ID <= 0) return;
        const text = input.value.trim();
        if (!text) return;

        sendBtn.disabled = true;

        if (wsReady && ws && ws.readyState === WebSocket.OPEN) {
            // Send via WebSocket
            ws.send(JSON.stringify({
                receiver_id: OTHER_ID,
                message:     text,
            }));
            input.value = '';
            input.style.height = 'auto';
            sendBtn.disabled = false;
        } else {
            // Send via AJAX
            saveViaAjax(text, function (msg) {
                if (msg) appendMessage(msg);
                sendBtn.disabled = false;
            });
            input.value = '';
            input.style.height = 'auto';
        }
    }

    function saveViaAjax(text, callback) {
        const fd = new FormData();
        fd.append('action',     'send');
        fd.append('other_id',   OTHER_ID);
        fd.append('message',    text);

        fetch(AJAX_URL, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                sendBtn.disabled = false;
                if (data.ok && callback) callback(data);
                else if (data.ok) appendMessage(data);
            })
            .catch(() => { sendBtn.disabled = false; });
    }

    // ── Events ────────────────────────────────────────────────────
    sendBtn.addEventListener('click', sendMessage);

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Auto-resize textarea
    input.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
    });

    if (agentSearchInput && agentSearchResults) {
        let searchTimer = null;

        function initials(name) {
            return String(name || 'A').trim().split(/\s+/).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase() || 'A';
        }

        function renderAgentResults(agents) {
            if (!agents.length) {
                agentSearchResults.style.display = 'block';
                agentSearchResults.innerHTML = '<div class="text-center text-muted py-3">No agents found</div>';
                return;
            }

            agentSearchResults.style.display = 'block';
            agentSearchResults.innerHTML = agents.map(agent => {
                const name = escHtml(agent.name || 'Agent');
                const title = escHtml(agent.title || 'Property Specialist');
                const url = <?= json_encode(user_page_url('chat')) ?> + '?agent_id=' + encodeURIComponent(agent.agent_id);
                const avatar = agent.photo_url
                    ? '<img src="' + escHtml(agent.photo_url) + '" alt="' + name + '">'
                    : escHtml(initials(agent.name || 'Agent'));

                return '<a class="agent-search-result" href="' + url + '">' +
                    '<span class="agent-search-avatar">' + avatar + '</span>' +
                    '<span><span class="agent-search-name">' + name + '</span>' +
                    '<span class="agent-search-title">' + title + '</span></span>' +
                    '<i class="fas fa-chevron-right text-muted"></i>' +
                    '</a>';
            }).join('');
        }

        function runAgentSearch(query) {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                fetch(AJAX_URL + '?action=search_agents&q=' + encodeURIComponent(query))
                    .then(r => r.json())
                    .then(data => renderAgentResults(data.agents || []))
                    .catch(() => {
                        agentSearchResults.style.display = 'block';
                        agentSearchResults.innerHTML = '<div class="text-center text-muted py-3">Search unavailable</div>';
                    });
            }, 250);
        }

        agentSearchInput.addEventListener('focus', function () {
            runAgentSearch(this.value.trim());
        });

        agentSearchInput.addEventListener('input', function () {
            runAgentSearch(this.value.trim());
        });
    }

    // ── Init ──────────────────────────────────────────────────────
    scrollBottom();
    if (OTHER_ID > 0) {
        connectWS();          // Try WebSocket first
        startPolling();       // Start polling immediately as fallback
    }

})();
</script>
