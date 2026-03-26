<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="JDVP/assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-left">
        <a href="home.php">Home</a>
        <a href="products.php">Products</a>
        <a href="about.php">About Us</a>
        <a href="contact.php" class="active">Contact Us</a>
    </div>
    <div class="nav-icons">
        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <circle cx="12" cy="7" r="4"></circle>
            <path d="M5.5 21a6.5 6.5 0 0 1 13 0"></path>
        </svg>
        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <circle cx="9" cy="20" r="1"></circle>
            <circle cx="17" cy="20" r="1"></circle>
            <path d="M3 3h2l3 12h11l3-8H6"></path>
        </svg>
    </div>
</nav>

<!-- CONTACT FORM -->
<div class="contact-section">
    <h2>Contact Us</h2>
    <form action="contact_process.php" method="POST">
        <label for="fullname">Full Name</label>
        <input type="text" name="fullname" id="fullname" required placeholder="Your full name">

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required placeholder="Your email address">

        <label for="message">Message / Feedback</label>
        <textarea name="message" id="message" required placeholder="Type your message here..."></textarea>

        <button type="submit">Send Feedback</button>
    </form>
</div>

<footer>
    &copy; 2026 All rights reserved.
</footer>

</body>
</html>
