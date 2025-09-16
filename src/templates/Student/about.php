<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Student Course Hub</title>

    <!-- Link to the main CSS stylesheet -->
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<!-- Header Section -->
<?php include(__DIR__.'/../framework/navbar.php'); ?>

<!-- About Us Section -->
<section class="about">
    <div class="container">
        <h2>About The Student Course Hub</h2>
        <p>Welcome to the Student Course Hub, your one-stop platform for exploring a wide range of undergraduate and postgraduate degree programs. Our mission is to help students like you discover the perfect program to shape your future and succeed in your chosen career path.</p>
        <p>Whether you're interested in a degree in Cyber Security, Data Science, Business Administration, or Engineering, we've got you covered with comprehensive details about each program, the modules offered, and the faculty leading them.</p>
    </div>
</section>

<!-- Our Mission Section -->
<section class="mission">
    <div class="container">
        <h3>Our Mission</h3>
        <p>Our mission is to connect prospective students with the right academic programs that align with their career aspirations. We provide detailed program descriptions, module breakdowns, and easy-to-use search tools to ensure you can make an informed decision about your education.</p>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq" id="faqs">
    <div class="container">
        <h3>Frequently Asked Questions (FAQs)</h3>

        <div class="faq-item">
            <h4>1. How do I register interest in a program?</h4>
            <p>You can easily register your interest by visiting any program's details page and filling out the registration form. You'll receive updates on deadlines and events for the program.</p>
        </div>

        <div class="faq-item">
            <h4>2. Can I search for programs based on specific interests?</h4>
            <p>Yes! You can use our search tool to find programs based on keywords like "Cyber Security," "Data Science," or any other field of interest.</p>
        </div>

        <div class="faq-item">
            <h4>3. How do I contact the university for further information?</h4>
            <p>You can contact the university through the contact form on our website or find contact details on our Contact page.</p>
        </div>
    </div>
</section>

<!-- Footer Section -->
<footer class="footer">
    <div class="box-container">
        <div class="box">
            <h3>Quick Links</h3>
            <a href="homepage.php"><i class="fas fa-arrow-right"></i> Home</a>
            <a href="programmes.php"><i class="fas fa-arrow-right"></i> Programs</a>
            <a href="about.php"><i class="fas fa-arrow-right"></i> About Us</a>
            <a href="contact.php"><i class="fas fa-arrow-right"></i> Contact</a>
        </div>
        <div class="box">
            <h3>Contact Info</h3>
            <a href="tel:+441234567890"><i class="fas fa-phone"></i> +44 123 456 7890</a>
            <a href="mailto:info@university.com"><i class="fas fa-envelope"></i> info@university.com</a>
        </div>
    </div>
    <div class="credit">
        Created by <span>Your Name</span> | All rights reserved
    </div>
</footer>

</body>
</html>
