<?php
include "db.php";

// Get POST data
$id = $_POST['id'];
$title = trim($_POST['title']);
$desc  = trim($_POST['description']);

// Prepare and execute UPDATE query using PDO
$stmt = $pdo->prepare("UPDATE projects SET title = :title, description = :description WHERE id = :id");
$stmt->bindParam(':title', $title);
$stmt->bindParam(':description', $desc);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// Redirect back to Manage Projects page
header("Location: ../admin/manage_projects.php?updated=1");
exit;
