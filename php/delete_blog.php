<?php
include "db.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../admin/manage_blogs.php");
    exit;
}

// Fetch image
$stmt = $pdo->prepare("SELECT image FROM blogs WHERE id=:id");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

// Delete blog
$stmt = $pdo->prepare("DELETE FROM blogs WHERE id=:id");
$stmt->execute([':id' => $id]);

// Delete image file
if ($blog['image']) {
    $img_path = "../uploads/blog_images/" . $blog['image'];
    if (file_exists($img_path)) unlink($img_path);
}

header("Location: ../admin/manage_blogs.php?deleted=1");
exit;
