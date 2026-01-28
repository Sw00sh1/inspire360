<?php
include __DIR__ . '/../database.php';

$title = $_POST['title'];
$content = $_POST['content'];

$query = "INSERT INTO blogs (title, content)
          VALUES ('$title', '$content')";

mysqli_query($conn, $query);

header("Location: ../admin/blogs.php");