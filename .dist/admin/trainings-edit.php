<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../database.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM trainings WHERE id=$id");
$training = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Training</title>
<style>
body { font-family: Arial; }
.container { max-width:800px; margin:40px auto; }
input, textarea { width:100%; padding:10px; margin-bottom:15px; }
button { background:#0a1f44; color:white; padding:10px 16px; border:none; }
</style>
</head>

<body>
<div class="container">
    <h2>Edit Training</h2>

    <form method="post" action="../actions/update-training.php">
        <input type="hidden" name="id" value="<?php echo $training['id']; ?>">
        <input type="text" name="title" value="<?php echo htmlspecialchars($training['title']); ?>" required>
        <textarea name="description" rows="6" required><?php echo htmlspecialchars($training['description']); ?></textarea>
        <input type="text" name="duration" value="<?php echo htmlspecialchars($training['duration']); ?>" required>
        <button type="submit">Update Training</button>
    </form>
</div>
</body>
</html>