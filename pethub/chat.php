<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$conversation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// جلب جميع محادثات المستخدم
$conversations_sql = "SELECT c.*, 
    CASE 
        WHEN c.buyer_id = $user_id THEN (SELECT name FROM users WHERE id = c.seller_id)
        ELSE (SELECT name FROM users WHERE id = c.buyer_id)
    END as other_name,
    CASE 
        WHEN c.buyer_id = $user_id THEN c.seller_id
        ELSE c.buyer_id
    END as other_id
FROM conversations c
WHERE c.buyer_id = $user_id OR c.seller_id = $user_id
ORDER BY c.created_at DESC";
$conversations = mysqli_query($conn, $conversations_sql);

// جلب رسائل المحادثة المحددة
$messages = [];
if($conversation_id > 0) {
    $messages_sql = "SELECT m.*, u.name as sender_name 
                     FROM messages m 
                     JOIN users u ON m.sender_id = u.id 
                     WHERE m.conversation_id = $conversation_id 
                     ORDER BY m.created_at ASC";
    $messages = mysqli_query($conn, $messages_sql);
    
    // تحديث حالة القراءة
    mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE conversation_id = $conversation_id AND sender_id != $user_id");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>المحادثات - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma', sans-serif;
    }

    .chat-sidebar {
        background: white;
        border-radius: 20px;
        height: 70vh;
        overflow-y: auto;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .chat-area {
        background: white;
        border-radius: 20px;
        height: 70vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .messages-area {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
    }

    .message-bubble {
        max-width: 75%;
        margin-bottom: 15px;
        padding: 10px 18px;
        border-radius: 20px;
        word-wrap: break-word;
    }

    .message-sent {
        background: #0d47a1;
        color: white;
        margin-right: auto;
        text-align: right;
        border-bottom-right-radius: 5px;
    }

    .message-received {
        background: #e0e0e0;
        color: #0f172a;
        margin-left: auto;
        text-align: left;
        border-bottom-left-radius: 5px;
    }

    .conv-item {
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
        cursor: pointer;
        transition: 0.3s;
    }

    .conv-item:hover {
        background: #f5f5f5;
    }

    .conv-item.active {
        background: #e3f2fd;
        border-right: 4px solid #0d47a1;
    }

    .btn-send {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        border: none;
        transition: 0.3s;
    }

    .btn-send:hover {
        background: #1976d2;
    }

    .btn-send::before {
        content: '🐾';
        margin-left: 8px;
    }

    .btn-back {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
    }

    .btn-back:hover {
        background: #1565c0;
    }

    footer {
        background: #0d47a1;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4"><a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i>
            رجوع</a>
        <div class="row" style="height:70vh;">
            <div class="col-md-4">
                <div class="chat-sidebar">
                    <div class="p-3" style="background:#0d47a1;color:white;border-radius:20px 20px 0 0;"><i
                            class="fas fa-comments"></i> محادثاتي</div>
                    <div>
                        <?php if(mysqli_num_rows($conversations) > 0): ?><?php while($c = mysqli_fetch_assoc($conversations)): ?>
                        <div class="conv-item <?php echo $c['id'] == $conversation_id ? 'active' : ''; ?>"
                            onclick="location.href='chat.php?id=<?php echo $c['id']; ?>'">
                            <strong><?php echo htmlspecialchars($c['other_name']); ?></strong><br><small
                                class="text-muted"><?php echo $c['created_at']; ?></small>
                        </div>
                        <?php endwhile; ?><?php else: ?><div class="p-3 text-center text-muted">لا توجد محادثات بعد
                        </div><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="chat-area"><?php if($conversation_id > 0): ?><div class="messages-area" id="messagesArea">
                        <?php while($m = mysqli_fetch_assoc($messages)): ?><div
                            class="message-bubble <?php echo $m['sender_id'] == $user_id ? 'message-sent' : 'message-received'; ?>">
                            <?php echo nl2br(htmlspecialchars($m['message'])); ?><div
                                class="small <?php echo $m['sender_id'] == $user_id ? 'text-white-50' : 'text-muted'; ?>"
                                style="font-size:10px;margin-top:5px;"><?php echo $m['created_at']; ?></div>
                        </div><?php endwhile; ?></div>
                    <div class="chat-input-area p-3 border-top">
                        <form id="chatForm" class="d-flex gap-2"><input type="hidden" id="conv_id"
                                value="<?php echo $conversation_id; ?>"><input type="text" id="message"
                                class="form-control" placeholder="اكتب رسالتك..." required><button type="submit"
                                class="btn-send btn">إرسال</button></form>
                    </div><?php else: ?><div
                        class="d-flex align-items-center justify-content-center h-100 text-muted flex-column"><i
                            class="fas fa-comments fa-4x mb-3"></i>
                        <p>اختر محادثة من اليسار</p>
                    </div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('chatForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        let convId = document.getElementById('conv_id').value;
        let message = document.getElementById('message').value;
        fetch('send_message.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'conversation_id=' + convId + '&message=' + encodeURIComponent(message)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('message').value = '';
                    location.reload();
                }
            });
    });
    if (document.getElementById('messagesArea')) {
        document.getElementById('messagesArea').scrollTop = document.getElementById('messagesArea').scrollHeight;
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>