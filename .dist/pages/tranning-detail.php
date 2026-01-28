<?php
include __DIR__ . '/../config/database.php';
include __DIR__ . '/../includes/header.php';

$id = $_GET['id'] ?? 0;

$query = mysqli_query($conn, "SELECT * FROM trainings WHERE id = $id");
$training = mysqli_fetch_assoc($query);

if (!$training) {
    echo "<div class='container'><p>Training not found.</p></div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<section class="training-detail">
    <div class="container">
        <h1><?= htmlspecialchars($training['title']) ?></h1>

        <p class="meta">
            Duration: <?= $training['duration'] ?> |
            Mode: <?= $training['mode'] ?>
        </p>

        <div class="content">
            <?= nl2br(htmlspecialchars($training['description'])) ?>
        </div>

        <a href="index.php?page=contact" class="btn">Register Now</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>