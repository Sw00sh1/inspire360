<?php
include __DIR__ . '/../database.php';

$title = $_POST['title'];
$description = $_POST['description'];
$duration = $_POST['duration'];

$query = "INSERT INTO trainings (title, description, duration)
          VALUES ('$title', '$description', '$duration')";

mysqli_query($conn, $query);

header("Location: ../admin/trainings.php");