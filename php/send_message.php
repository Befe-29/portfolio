<?php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    $created_at = date('Y-m-d H:i:s');

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (:name, :email, :message, :created_at)");
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,
        ':created_at' => $created_at
    ]);

 
    $to = "bkemachew2@gmail.com";
    $subject = "New Contact Message from $name";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";
    mail($to, $subject, $body);
    

    header("Location: ../public/contact.php?success=1");
    exit;
}
