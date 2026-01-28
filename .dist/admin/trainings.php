<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';
$result = mysqli_query($conn, "SELECT * FROM trainings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Trainings</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.container { max-width:1000px; margin:40px auto; }
table { width:100%; background:#fff; border-collapse: collapse; }
th, td { padding:12px; border-bottom:1px solid #ddd; }
.btn { background:#0a1f44; color:#fff; padding:6px 12px; text-decoration:none; }
.delete { background:#c0392b; }
</style>
</head>

<body>
<div class="container">
    <h2>Training Programs</h2>
    <a class="btn" href="trainings-create.php">Add Training</a>

    <table>
        <tr>
            <th>Title</th>
            <th>Duration</th>
            <th>Actions</th>
        </tr>

        <?php while ($t = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($t['title']); ?></td>
            <td><?php echo htmlspecialchars($t['duration']); ?></td>
            <td>
                <a class="btn" href="trainings-edit.php?id=<?php echo $t['id']; ?>">Edit</a>
                <a class="btn delete" href="trainings-delete.php?id=<?php echo $t['id']; ?>"
                   onclick="return confirm('Delete this training?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>