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
<title>Add Training</title>
<style>
body { font-family: Arial; }
.container { max-width:800px; margin:40px auto; }
input, textarea { width:100%; padding:10px; margin-bottom:15px; }
button { background:#0a1f44; color:white; padding:10px 16px; border:none; }
</style>
</head>

<body>
<div class="container">
    <h2>Add Training</h2>

    <form method="post" action="../actions/save-training.php">
        <input type="text" name="title" placeholder="Training title" required>
        <textarea name="description" rows="6" placeholder="Training description" required></textarea>
        <input type="text" name="duration" placeholder="Duration (eg: 6 Weeks)" required>
        <button type="submit">Save Training</button>
    </form>
</div>
</body>
</html>