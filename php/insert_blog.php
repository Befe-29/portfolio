<?php
require_once "db.php";

$title = trim($_POST['title']);
$content = trim($_POST['content']);
$created_at = date('Y-m-d H:i:s');

$image_name = null;

// Handle image upload
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['image']['tmp_name'];
    $original_name = basename($_FILES['image']['name']);
    $ext = pathinfo($original_name, PATHINFO_EXTENSION);

    $image_name = uniqid('blog_', true) . '.' . $ext;

    // Create uploads/blog_images folder if not exists
    $upload_dir = "../uploads/blog_images/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Move uploaded file
    if (!move_uploaded_file($tmp_name, $upload_dir . $image_name)) {
        die("Failed to upload image.");
    }
}

// Insert blog into database
$stmt = $pdo->prepare("INSERT INTO blogs (title, content, image, created_at) VALUES (:title, :content, :image, :created_at)");
$stmt->bindParam(':title', $title);
$stmt->bindParam(':content', $content);
$stmt->bindParam(':image', $image_name);
$stmt->bindParam(':created_at', $created_at);
$stmt->execute();

// Redirect back to Manage Blogs page
header("Location: ../admin/manage_blogs.php?added=1");
exit;
