<?php
require_once "db.php";

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if($blog) {
    echo json_encode($blog);
} else {
    echo json_encode([]);
}
