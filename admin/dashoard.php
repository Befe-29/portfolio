<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<h1>Admin Dashboard</h1>
<?php include "header.php";?>

