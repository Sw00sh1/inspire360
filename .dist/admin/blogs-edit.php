<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");
$blog = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Blog</title>
<style>
body { font-family: Arial; }
.container { max-width:800px; margin:40px auto; }
input, textarea { width:100%; padding:10px; margin-bottom:15px; }
button { background:#0a1f44; color:white; padding:10px 16px; border:none; }
</style>
</head>

<body>
<div class="container">
    <h2>Edit Blog</h2>

    <form method="post" action="../actions/update-blog.php">
        <input type="hidden" name="id" value="<?php echo $blog['id']; ?>">
        <input type="text" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
        <textarea name="content" rows="8" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
        <button type="submit">Update Blog</button>
    </form>
</div>
</body>
</html>