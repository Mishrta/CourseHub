<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Course Hub| Home</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="/coursehub/public/css/homepage.css" />

    <link rel="icon" href="images/logo.png" type="image/png" />
</head>
<body>


<nav class="navbar">
    <div class="navbar-container">
        <a href="/" class="logo">Course Hub</a>
        <ul class="navbar-links">
            <li><a href="/CourseHub/public/programmes">Programs</a></li>
            <li><a href="/CourseHub/public/registerinterest">Register</a></li>
            <li><a href="/CourseHub/public/contact">Contact</a></li>
        </ul>
        <div class="navbar-login">
            <a href="/CourseHub/src/templates/Student//login.html.twig">Login</a>

        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="overlay">
        <img src="/courseHub/public/images/uni.png" alt="Students collaborating">
        <h1>WELCOME TO COURSE HUB</h1>
        <p>A center of excellence for STEM education with diverse pathways to innovation and success</p>
        <div class="hero-buttons">
            <a href="/CourseHub/src/templates/Student/programmes.php" class="btn primary">Register your interest</a>
            <a href="/CourseHub/src/templates/Student/programmes.php" class="btn">Browse STEM Degrees</a>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="section">
    <div class="container">
        <div class="programs-container">
            <div class="program-image">
                <img src="/courseHub/public/images/working.png" alt="Students collaborating">
            </div>
            <div class="program-info">
                <h3>Course Hub College of STEM Excellence</h3>
                <p>Course Hub has established a reputation for excellence in Science, Technology, Engineering, and Mathematics education, providing high-quality, industry-responsive programs relevant to the national and global marketplace.</p>
                <p>Studying programs at Course Hub is a great way to enhance your career. In today's competitive environment, professionals need specialized skills to stand out. At Course Hub, we give our students the skills that enable them to find real-world success.</p>
                <a href="/CourseHub/src/templates/Student/programmes.php" class="btn primary">Discover Programs <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Get Started Section -->
<section class="get-started">
    <div class="container">
        <div class="section-title">
            <h2>Let's Get Started</h2>
        </div>
        <div class="get-started-buttons">
            <a href="/CourseHub/src/templates/Student/programmes.php" class="btn">Find The Right Program</a>
            <a href="/CourseHub/public/registerinterest" class="btn">Register your interest</a>
            <a href="/CourseHub/src/templates/Student/contact.php" class="btn primary">Contact Us</a>
        </div>
    </div>
</section>

<!-- Student Stories -->
<section class="section student-stories">
    <div class="container">
        <div class="section-title">
            <h2>Student Stories</h2>
        </div>
        <div class="stories-grid">
            <div class="story-card">
                <div class="story-image">
                    <img src="/courseHub/public/images/story11.png" alt="Student Story 1">
                </div>
                <div class="story-content">
                    <div class="story-number">01</div>
                    <h3 class="story-title">My Experience with Computational Engineering</h3>
                    <p class="story-student">Morgan Stephenson - Computer Science Student</p>
                </div>
            </div>
            <div class="story-card">
                <div class="story-image">
                    <img src="/courseHub/public/images/story2.png" alt="Student Story 2">
                </div>
                <div class="story-content">
                    <div class="story-number">02</div>
                    <h3 class="story-title">My top 5 STEM camp memories</h3>
                    <p class="story-student">Jamie Henderson - Electrical Engineering Student</p>
                </div>
            </div>
            <div class="story-card">
                <div class="story-image">
                    <img src="/courseHub/public/images/story3.png" alt="Student Story 3">
                </div>
                <div class="story-content">
                    <div class="story-number">03</div>
                    <h3 class="story-title">Should you consider taking a gap year?</h3>
                    <p class="story-student">Charlie Davis - Mathematics Student</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Explore Majors -->
<section class="explore-majors">
    <div class="overlay"></div>
    <div class="container">
        <div class="explore-content">
            <h2>Explore Majors & Programs</h2>
            <p>Choose from 16 undergraduate majors and multiple graduate programs designed to prepare you for success in the STEM industry.</p>
            <div class="program-buttons">
                <a href="undergrad-programs.php" class="btn primary">Undergraduate programs</a>
                <a href="graduate-programs.php" class="btn">Graduate programs</a>
                <a href="continuing-education.php" class="btn">Continuing education programs</a>
                <a href="research.php" class="btn">Research at Course Hub</a>
            </div>
        </div>
    </div>
</section>

<!-- What's Happening Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>What's Happening at Course Hub</h2>
        </div>
        <div class="events-grid">
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/stem1.png" alt="News 1">
                </div>
                <div class="event-content">
                    <span class="event-category">CAMPUS LIFE</span>
                    <h3 class="event-title">Latest STEM hackathon and talent showcase results</h3>
                    <span class="event-date">March 15, 2025</span>
                </div>
            </div>
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/stem2.png" alt="News 2">
                </div>
                <div class="event-content">
                    <span class="event-category">RESEARCH</span>
                    <h3 class="event-title">Course Hub researchers win national award for innovative AI solution</h3>
                    <span class="event-date">February 26, 2025</span>
                </div>
            </div>
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/stem3.png" alt="News 3">
                </div>
                <div class="event-content">
                    <span class="event-category">CAMPUS LIFE</span>
                    <h3 class="event-title">New student spaces opened with state-of-the-art digital learning facilities</h3>
                    <span class="event-date">February 12, 2025</span>
                </div>
            </div>
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/stem4.png"alt="News 4">
                </div>
                <div class="event-content">
                    <span class="event-category">ACADEMICS</span>
                    <h3 class="event-title">Course Hub upgrades to higher education growth initiative</h3>
                    <span class="event-date">January 30, 2025</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Events Section -->
<section class="section student-stories">
    <div class="container">
        <div class="section-title">
            <h2>Course Hub Events</h2>
        </div>
        <div class="events-grid">
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/event3.png" alt="Event 1">
                </div>
                <div class="event-content">
                    <div class="event-date">19</div>
                    <h3 class="event-title">Workshop in the Sustainable Development Tools</h3>
                    <div class="event-details">
                        <span><i class="far fa-clock"></i> 13:00 - 15:00</span>
                        <span><i class="fas fa-map-marker-alt"></i> STEM Building</span>
                    </div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/event2.png" alt="Event 2">
                </div>
                <div class="event-content">
                    <div class="event-date">28</div>
                    <h3 class="event-title">Research in Software Engineering Conference, 2025</h3>
                    <div class="event-details">
                        <span><i class="far fa-clock"></i> 09:00 - 17:00</span>
                        <span><i class="fas fa-map-marker-alt"></i> Tech Hub Auditorium</span>
                    </div>
                </div>
            </div>
            <div class="event-card">
                <div class="event-image">
                    <img src="/courseHub/public/images/event1.png" alt="Event 3">
                </div>
                <div class="event-content">
                    <div class="event-date">20</div>
                    <h3 class="event-title">The Role of STEM in a Digital Society Annual Lecture</h3>
                    <div class="event-details">
                        <span><i class="far fa-clock"></i> 18:30 - 20:30</span>
                        <span><i class="fas fa-map-marker-alt"></i> Main Lecture Hall</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <p>Your gateway to excellence in STEM education, research, and professional development.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Get in touch</h3>
                <div class="contact-info">
                    <i class="fas fa-phone"></i>
                    <span>800 555 01 05</span>
                </div>
                <div class="contact-info">
                    <i class="fas fa-envelope"></i>
                    <span>info@coursehub.ac.uk</span>
                </div>
                <div class="contact-info">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>1234 Innovation Way, Tech City, TC 54321</span>
                </div>
            </div>
            <div class="footer-section">
                <h3>About</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="faculty.php">Faculty & Staff</a></li>
                    <li><a href="history.php">History</a></li>
                    <li><a href="facilities.php">Campus & Facilities</a></li>
                    <li><a href="careers.php">Careers</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Links</h3>
                <ul>
                    <li><a href="news.php">News</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="library.php">Library</a></li>

<script src="js/main.js"></script>
</body>
</html>
