<?php
include __DIR__ . '/../includes/header.php';
?>

<section class="register-page">
    <div class="container">
        <h1>Register for Training</h1>
        <p class="center">
            Submit your details and our team will contact you with
            training schedules and next steps.
        </p>

        <form method="post" action="actions/save-lead.php" class="register-form">
            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="text" name="phone" placeholder="Phone Number" required>

            <select name="interest" required>
                <option value="">Select Training</option>
                <option>Applied Accounting</option>
                <option>Taxation</option>
                <option>Prompt Engineering</option>
                <option>Cloud Computing</option>
                <option>Research & Publication</option>
                <option>QuickBooks</option>
            </select>

            <textarea name="message" placeholder="Your goals or questions"></textarea>

            <button type="submit" class="btn full">Submit Registration</button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>