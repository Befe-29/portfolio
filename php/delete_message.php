<?php
require_once "db.php";

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM messages WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: ../admin/manage_messages.php?deleted=1");
exit;
