<?php
include "db.php";

$id = $_POST['id'];
$title = trim($_POST['title']);
$content = trim($_POST['content']);

// Fetch existing blog to check image
$stmt = $pdo->prepare("SELECT image FROM blogs WHERE id=:id");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

$image_name = $blog['image'];

// Handle new image upload
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['image']['tmp_name'];
    $original_name = basename($_FILES['image']['name']);
    $ext = pathinfo($original_name, PATHINFO_EXTENSION);

    $image_name = uniqid('blog_', true) . '.' . $ext;

    $upload_dir = "../uploads/blog_images/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    if (!move_uploaded_file($tmp_name, $upload_dir . $image_name)) {
        die("Failed to upload image.");
    }

    // Optionally delete old image
    if ($blog['image'] && file_exists($upload_dir . $blog['image'])) {
        unlink($upload_dir . $blog['image']);
    }
}

// Update blog
$stmt = $pdo->prepare("UPDATE blogs SET title=:title, content=:content, image=:image WHERE id=:id");
$stmt->execute([
    ':title' => $title,
    ':content' => $content,
    ':image' => $image_name,
    ':id' => $id
]);

header("Location: ../admin/manage_blogs.php?updated=1");
exit;
