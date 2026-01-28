<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Blog</title>
<style>
body { font-family: Arial; }
.container { max-width:800px; margin:40px auto; }
input, textarea { width:100%; padding:10px; margin-bottom:15px; }
button { background:#0a1f44; color:white; padding:10px 16px; border:none; }
</style>
</head>

<body>
<div class="container">
    <h2>Add Blog</h2>

    <form method="post" action="../actions/save-blog.php">
        <input type="text" name="title" placeholder="Blog title" required>
        <textarea name="content" rows="8" placeholder="Blog content" required></textarea>
        <button type="submit">Save Blog</button>
    </form>
</div>
</body>
</html>