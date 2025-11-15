<?php
include "db.php";

// Get the project ID from URL
$id = $_GET['id'];

// Prepare and execute DELETE query using PDO
$stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// Redirect back to Manage Projects page
header("Location: ../admin/manage_projects.php?deleted=1");
exit;
