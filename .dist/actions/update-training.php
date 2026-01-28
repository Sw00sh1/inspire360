<?php
include __DIR__ . '/../database.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$duration = $_POST['duration'];

$query = "UPDATE trainings
          SET title='$title', description='$description', duration='$duration'
          WHERE id=$id";

mysqli_query($conn, $query);

header("Location: ../admin/trainings.php");