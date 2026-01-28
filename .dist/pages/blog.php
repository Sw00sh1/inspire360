<?php include '../database.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Blog</title>

<style>
body { font-family: Arial; background: #f4f6f8; }
.container { max-width: 900px; margin: 50px auto; }
.post {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<div class="container">
    <h1>Insights & Resources</h1>

    <?php
    $blogs = mysqli_query($conn, "SELECT * FROM blogs ORDER BY id DESC");
    while ($b = mysqli_fetch_assoc($blogs)) {
    ?>
    <div class="post">
        <h3><?php echo $b['title']; ?></h3>
        <p><?php echo substr(strip_tags($b['content']), 0, 150); ?>...</p>
        <a href="index.php?page=blog-single&id=<?php echo $b['id']; ?>">Read More</a>
    </div>
    <?php } ?>
</div>

</body>
</html>