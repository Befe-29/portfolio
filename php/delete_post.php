<?php
include "db.php";

$id = $_GET['id'] ?? null;
if (!$id) header("Location: ../admin/manage_posts.php");

// Fetch image
$stmt = $pdo->prepare("SELECT image FROM posts WHERE id=:id");
$stmt->execute([':id'=>$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Delete post
$stmt = $pdo->prepare("DELETE FROM posts WHERE id=:id");
$stmt->execute([':id'=>$id]);

// Delete image
if($post['image']) {
    $img_path = "../uploads/post_images/".$post['image'];
    if(file_exists($img_path)) unlink($img_path);
}

header("Location: ../admin/manage_posts.php?deleted=1");
exit;
