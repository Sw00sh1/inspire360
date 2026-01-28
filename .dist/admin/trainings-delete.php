<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM trainings WHERE id=$id");

header("Location: trainings.php");
