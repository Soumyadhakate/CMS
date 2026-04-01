<?php
include 'auth.php';
include 'config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM Content WHERE Content_ID=$id");
header("Location: dashboard.php");
exit();
?>