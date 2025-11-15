<?php
include "db.php";

$id = $_POST['id'];
$title = trim($_POST['title']);
$content = trim($_POST['content']);

// Fetch existing post
$stmt = $pdo->prepare("SELECT image FROM posts WHERE id=:id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

$image_name = $post['image'];

// Handle new image
if (!empty($_FILES['image']['name']) && $_FILES['image']['error']===UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['image']['tmp_name'];
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_name = uniqid('post_', true) . '.' . $ext;

    $upload_dir = "../uploads/post_images/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    if (!move_uploaded_file($tmp_name, $upload_dir . $image_name)) die("Failed upload.");

    if ($post['image'] && file_exists($upload_dir . $post['image'])) unlink($upload_dir . $post['image']);
}

// Update post
$stmt = $pdo->prepare("UPDATE posts SET title=:title, content=:content, image=:image WHERE id=:id");
$stmt->execute([
    ':title'=>$title,
    ':content'=>$content,
    ':image'=>$image_name,
    ':id'=>$id
]);

header("Location: ../admin/manage_posts.php?updated=1");
exit;
