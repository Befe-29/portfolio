<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Me</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "header.php"; ?>

<section class="contact-section">
    <div class="container">
        <h1>Contact Me</h1>

        <?php if(isset($_GET['success'])): ?>
            <p class="success">Your message has been sent successfully!</p>
        <?php endif; ?>

        <form method="POST" action="../php/send_message.php">
            <input type="text" name="name" placeholder="Your Name" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <textarea name="message" placeholder="Message" rows="6" required></textarea><br><br>
            <button type="submit" class="send">Send</button>
        </form>
    </div>
</section>

</body>
</html>
