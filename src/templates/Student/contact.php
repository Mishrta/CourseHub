<?php
// Include the controller to process the contact form submission
include(__DIR__ . '/../../Controller/Student/ContactController.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Student Course Hub</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<?php include(__DIR__.'/../framework/navbar.php'); ?>

<section class="contact-page">
    <div class="container">
        <h2>Contact Us</h2>
        <p>If you have any questions or need more information, feel free to contact us using the form below.</p>

        <!-- Contact Form -->
        <form action="/contact" method="POST" class="contact-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter your name">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email address">
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required placeholder="Subject of your message">
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" required placeholder="Write your message here"></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn">Send Message</button>
            </div>
        </form>
    </div>
</section>

<?php include('../framework/footer.php'); ?>

</body>
</html>