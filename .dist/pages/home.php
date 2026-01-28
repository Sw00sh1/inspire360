<?php
include __DIR__ . '/../../config/database.php';

$featuredTrainings = mysqli_query(
    $conn,
    "SELECT title, description FROM trainings ORDER BY id DESC LIMIT 4"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Inspire 360 | Transforming Education & Skills</title>

<style>
body {
    margin: 0;9
    font-family: Arial, sans-serif;
    color: #0a1f44;
    background: #fff;
}

a { text-decoration: none; }

header {
    background: #0a1f44;
    padding: 15px 0;
}
nav {
    width: 90%;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
nav a { color: #fff; margin: 0 15px; font-weight: 600; }
nav .cta { background: #c9a227; padding: 10px 16px; color: #fff; }

.hero {
    background: url("../assets/hero.jpg") center/cover no-repeat;
    padding: 100px 0;
    color: #fff;
    text-align: center;
}
.hero h1 { font-size: 48px; margin: 0 0 15px; }
.hero p { font-size: 18px; margin-bottom: 25px; }
.hero .btn {
    background: #c9a227;
    color: #fff;
    padding: 14px 22px;
    margin: 0 10px;
    font-size: 16px;
}

.section {
    padding: 70px 0;
    width: 90%;
    margin: auto;
}

.section h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 10px;
}

.section p.center {
    text-align: center;
    color: #555;
    margin-bottom: 40px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap: 20px;
}

.service-box, .training-card {
    background: #f4f6f8;
    padding: 25px;
    border-radius: 8px;
}

.training-card {
    border: 1px solid #ddd;
}

.testimonial {
    background: #eef2f7;
    padding: 30px;
    border-radius: 8px;
    font-style: italic;
}

.lead-form {
    background: #eef2f7;
    padding: 40px;
    border-radius: 8px;
    max-width: 600px;
    margin: auto;
}

.lead-form input, .lead-form button {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
}

.lead-form button {
    background: #0a1f44;
    color: #fff;
    border: none;
    font-size: 16px;
}

footer {
    background: #0a1f44;
    color: white;
    padding: 40px 0;
}
.footer-links a { color: #c9a227; display: block; margin: 6px 0; }
</style>

</head>
<body>

<header>
    <nav>
        <div><a href="index.php?page=home">Inspire 360</a></div>
        <div>
            <a href="index.php?page=about">About</a>
            <a href="index.php?page=trainings">Trainings</a>
            <a href="index.php?page=blog">Blog</a>
            <a href="index.php?page=contact">Contact</a>
            <a href="index.php?page=contact" class="cta">Book Consultation</a>
            <a href="index.php?page=register" class="btn">Register Now</a>
        </div>
    </nav>
</header>

<section class="hero">
    <h1>Achieve Your Academic & Career Goals</h1>
    <p>Expert guidance, international pathways, and practical training to shape your future.</p>
    <a href="index.php?page=contact" class="btn">Book Consultation</a>
    <a href="index.php?page=trainings" class="btn">Explore Trainings</a>
</section>

<section class="section">
    <h2>Who We Are</h2>
    <p class="center">
        Inspire 360 bridges education strategy with industry skills to empower students and professionals.
    </p>

    <div class="grid">
        <div class="service-box">
            <h3>Educational Consultancy</h3>
            <p>Admission guidance, career counseling, documentation support & visa services.</p>
        </div>
        <div class="service-box">
            <h3>Skill-Based Trainings</h3>
            <p>Practical programs in accounting, AI, cloud computing, research & more.</p>
        </div>
        <div class="service-box">
            <h3>Certifications</h3>
            <p>Industry-aligned certifications for career advancement.</p>
        </div>
    </div>
</section>


<section class="section">
    <h2>Featured Trainings</h2>
    <div class="grid">
        <?php if (mysqli_num_rows($featuredTrainings) > 0) {
            while ($row = mysqli_fetch_assoc($featuredTrainings)) { ?>
                <div class="training-card">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <a href="index.php?page=trainings" class="btn">View All Trainings</a>
                </div>
        <?php }} else { ?>
            <p>No trainings available right now.</p>
        <?php } ?>
    </div>
</section>

<section class="section">
    <h2>Start Your Journey Today</h2>
    <div class="lead-form">
        <form method="post" action="actions/save-lead.php">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <button type="submit">Download Free Guide</button>
        </form>
    </div>
</section>
<section class="testimonials">
    <div class="container">
        <h2>What Our Students Say</h2>

        <div class="testimonial-track">
            <div class="testimonial">
                <p>
                    Inspire 360 helped me choose the right career path.
                    The training was practical and focused.
                </p>
                <strong>— Accounting Student</strong>
            </div>

            <div class="testimonial">
                <p>
                    The cloud computing training gave me confidence
                    to apply for tech roles.
                </p>
                <strong>— IT Graduate</strong>
            </div>

            <div class="testimonial">
                <p>
                    Clear guidance, professional mentors,
                    and real skills.
                </p>
                <strong>— Management Student</strong>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <h3>Inspire 360</h3>
        <div class="footer-links">
            <a href="index.php?page=about">About Us</a>
            <a href="index.php?page=trainings">Trainings</a>
            <a href="index.php?page=contact">Contact</a>
        </div>
        <p>Contact: +977-XXXXXXXX | Email: info@inspire360.com</p>
    </div>
</footer>

</body>
</html>