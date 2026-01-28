<?php session_start(); ?>

<h2>Admin Login</h2>

<form method="post" action="../actions/login-action.php">
    <input type="email" name="email" placeholder="Email" required>
    <br><br>
    <input type="password" name="password" placeholder="Password" required>
    <br><br>
    <button type="submit">Login</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "Invalid login";
}
?>