<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';

$result = mysqli_query($conn, "SELECT * FROM blogs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Blogs</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.container { max-width:1000px; margin:40px auto; }
table { width:100%; border-collapse: collapse; background:white; }
th, td { padding:12px; border-bottom:1px solid #ddd; }
a.btn { background:#0a1f44; color:white; padding:6px 12px; text-decoration:none; }
a.delete { background:#c0392b; }
</style>
</head>

<body>
<div class="container">
    <h2>Blogs</h2>
    <a class="btn" href="blogs-create.php">Add New Blog</a>

    <table>
        <tr>
            <th>Title</th>
            <th>Actions</th>
        </tr>

        <?php while ($b = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($b['title']); ?></td>
            <td>
                <a class="btn" href="blogs-edit.php?id=<?php echo $b['id']; ?>">Edit</a>
                <a class="btn delete" href="blogs-delete.php?id=<?php echo $b['id']; ?>"
                   onclick="return confirm('Delete this blog?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>