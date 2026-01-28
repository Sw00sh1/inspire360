<?php
include '../database.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$source = $_POST['source'] ?? 'unknown';

$query = "INSERT INTO leads (name, email, phone, source)
          VALUES ('$name', '$email', '$phone', '$source')";

mysqli_query($conn, $query);

header("Location: ../public/index.php");