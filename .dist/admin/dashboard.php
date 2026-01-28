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
<title>Admin Dashboard</title>

<style>
body { font-family: Arial; background: #f4f6f8; }
.sidebar {
    width: 220px;
    background: #0a1f44;
    color: white;
    height: 100vh;
    padding: 20px;
    position: fixed;
}
.sidebar a {
    color: white;
    display: block;
    margin: 10px 0;
    text-decoration: none;
}
.content {
    margin-left: 240px;
    padding: 40px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h3>Inspire 360</h3>
    <a href="blogs.php">Blogs</a>
    <a href="trainings.php">Trainings</a>
    <a href="leads.php">Leads</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>Welcome, <?php echo $_SESSION['admin_name']; ?></h2>
    <p>Manage website content from here.</p>
</div>

</body>
</html>