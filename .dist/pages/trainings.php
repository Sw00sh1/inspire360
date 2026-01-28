<?php
require_once __DIR__ . '/../../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Trainings</title>

<style>
body { font-family: Arial; background: #f4f6f8; }
.container { max-width: 1100px; margin: 50px auto; }
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}
.card {
    background: white;
    padding: 20px;
}
.btn {
    background: #c9a227;
    color: white;
    padding: 10px 16px;
    text-decoration: none;
    display: inline-block;
}
</style>
</head>

<body>

<div class="container">
    <h1>Training Programs</h1>
    <a href="index.php?page=register&training=<?= $row['id'] ?>" class="btn small">
    Register
</a>

    <div class="grid">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM trainings");
        while ($t = mysqli_fetch_assoc($result)) {
        ?>
        <div class="card">
            <h3><?php echo $t['title']; ?></h3>
            <p><?php echo $t['description']; ?></p>
            <p><strong>Duration:</strong> <?php echo $t['duration']; ?></p>
            <a class="btn" href="index.php?page=contact">Enroll Now</a>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>