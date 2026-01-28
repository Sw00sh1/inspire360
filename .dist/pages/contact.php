<!DOCTYPE html>
<html>
<head>
<title>Contact</title>

<style>
body { font-family: Arial; }
.container {
    max-width: 700px;
    margin: 60px auto;
}
input, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}
button {
    background: #c9a227;
    color: white;
    padding: 12px;
    border: none;
}
.whatsapp {
    display: inline-block;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="container">
    <h1>Contact Us</h1>

    <form method="post" action="../actions/save-lead.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" placeholder="Message"></textarea>
        <button type="submit">Send Message</button>
    </form>

    <div class="whatsapp">
        <a href="https://wa.me/9779800000000">Chat on WhatsApp</a>
    </div>
</div>

</body>
</html>