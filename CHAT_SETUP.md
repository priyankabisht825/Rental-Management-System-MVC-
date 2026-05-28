# RealSpaces Chat Feature — Setup Guide

## Kya add kiya gaya

- **Agents page** — har agent card pe msg message icon
- **Agent detail page** — "Send Message" button
- **Chat page** — real-time chat window
- **WebSocket server** — pure PHP (Ratchet) based
- **AJAX polling fallback** — agar WebSocket na chale tab bhi kaam kare

---

## Step 1: Ratchet install karo

Project root mein jaake:

```bash
composer require cboden/ratchet
```

---

## Step 2: WebSocket server start karo

```bash
php websocket/chat_server.php
```

Console mein dikhega:
```
====================================
 RealSpaces Chat WebSocket Server
 Listening on ws://0.0.0.0:8080
 Press Ctrl+C to stop
====================================
```

> Server port 8080 pe run karta hai.
> Production pe `nohup php websocket/chat_server.php &` se background mein chalao.

---

## Step 3: chat_messages table

Table **automatically create ho jaati hai** pehli baar chat page open hone par.
Ya manually run karo:

```sql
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## Flow

```
Guest → Agents page → msg icon click → Login check → Chat page
        (WebSocket connect hua? → Live realtime)
        (WebSocket nahi? → Auto AJAX polling fallback, 2s interval)
```

---

## Files added/modified

| File | Change |
|------|--------|
| `app/models/chat/ChatModel.php` | Naya — DB operations |
| `app/controllers/chat/ChatController.php` | Naya — chat page controller |
| `app/views/user/chat.php` | Naya — chat UI |
| `public/chat_ajax.php` | Naya — AJAX/polling endpoint |
| `websocket/chat_server.php` | Naya — Ratchet WS server |
| `app/views/user/agents.php` | msg icon add kiya |
| `app/views/user/agent-detail.php` | "Send Message" button add kiya |
| `routes/web.php` | `chat` route add kiya |
| `composer.json` | `cboden/ratchet` add kiya |
