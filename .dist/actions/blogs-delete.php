<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM blogs WHERE id=$id");

header("Location: blogs.php");