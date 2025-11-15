<?php
require_once "db.php";

$title = trim($_POST['title']);
$content = trim($_POST['content']);
$created_at = date('Y-m-d H:i:s');

$image_name = null;

// Handle optional image
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['image']['tmp_name'];
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

    $image_name = uniqid('post_', true) . '.' . $ext;

    $upload_dir = "../uploads/post_images/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    if (!move_uploaded_file($tmp_name, $upload_dir . $image_name)) {
        die("Failed to upload image.");
    }
}

// Insert post into database
$stmt = $pdo->prepare("INSERT INTO posts (title, content, image, created_at) VALUES (:title, :content, :image, :created_at)");
$stmt->execute([
    ':title' => $title,
    ':content' => $content,
    ':image' => $image_name,
    ':created_at' => $created_at
]);

header("Location: ../admin/manage_posts.php?added=1");
exit;
