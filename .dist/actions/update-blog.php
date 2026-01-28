<?php
include __DIR__ . '/../database.php';

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];

$query = "UPDATE blogs 
          SET title='$title', content='$content'
          WHERE id=$id";

mysqli_query($conn, $query);

header("Location: ../admin/blogs.php");