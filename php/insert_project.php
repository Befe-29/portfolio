<?php
require_once "db.php";

$title = trim($_POST['title']);
$description = trim($_POST['description']);
$created_at = date('Y-m-d H:i:s');

$image_name = null;

// Check if image was uploaded
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    $tmp_name = $_FILES['image']['tmp_name'];
    $original_name = basename($_FILES['image']['name']);
    $ext = pathinfo($original_name, PATHINFO_EXTENSION);

    // Create unique filename
    $image_name = uniqid('proj_', true) . '.' . $ext;

    // Ensure uploads folder exists
    $upload_dir = "../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Move uploaded file
    if (!move_uploaded_file($tmp_name, $upload_dir . $image_name)) {
        die("Failed to upload image.");
    }
}

// Insert into database
$stmt = $pdo->prepare("INSERT INTO projects (title, description, image, created_at) VALUES (:title, :description, :image, :created_at)");
$stmt->bindParam(':title', $title);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':image', $image_name);
$stmt->bindParam(':created_at', $created_at);
$stmt->execute();

// Redirect back to Manage Projects
header("Location: ../admin/manage_projects.php?added=1");
exit;
