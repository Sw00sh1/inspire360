<?php
session_start();
include '../database.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND is_admin=1 LIMIT 1";
$result = mysqli_query($conn, $query);

if ($user = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        header("Location: ../admin/dashboard.php");
        exit;
    }
}

header("Location: ../admin/login.php?error=1");