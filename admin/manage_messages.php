<?php
// admin/manage_messages.php
include "../php/auth.php";
require_once "../php/db.php";

// Fetch messages safely
try {
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $messages = [];
    // Uncomment for debugging during development:
    // echo "<pre>DB error: " . htmlspecialchars($e->getMessage()) . "</pre>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Messages</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="content">
    <h1>Messages</h1>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Message deleted successfully.</p>
    <?php endif; ?>

    <?php if (empty($messages)): ?>
        <p>No messages yet.</p>
    <?php else: ?>
    <div class="cards-container">
        <?php foreach ($messages as $msg): ?>
        <div class="card message-card">
            <h3><?= htmlspecialchars($msg['name']); ?></h3>
            <p class="email"><?= htmlspecialchars($msg['email']); ?></p>

            <p class="msg-preview">
                <?= nl2br(htmlspecialchars(mb_strimwidth($msg['message'], 0, 200, '...'))); ?>
            </p>

            <div class="date"><?= htmlspecialchars($msg['created_at']); ?></div>

            <div class="actions" style="margin-top:12px;">
                <a href="../php/delete_message.php?id=<?= (int)$msg['id']; ?>"
                   onclick="return confirm('Delete this message?')"
                   class="delete">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
