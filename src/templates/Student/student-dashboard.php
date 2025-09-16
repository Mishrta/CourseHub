
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
<nav class="navbar">
    <ul>
        <li><a href="student-dashboard.php">Dashboard</a></li>
        <li><a href="student-profile.php">Edit Profile</a></li>
        <li><a href="../../Controller/Student/LogoutController.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <div class="dashboard-header">
        <!-- Display dynamic student name -->
        <h1>Welcome, <?php echo htmlspecialchars($user_data['first_name']); ?>!</h1>
        <p>Your journey starts here.</p>
    </div>

    <div class="dashboard-card">
        <h2>Program Details</h2>
        <?php if (isset($program_data['name'])): ?>
            <p>Program: <?php echo htmlspecialchars($program_data['name']); ?></p>
            <!-- You can also display a description if available -->
            <!-- <p>Description: [Program description here]</p> -->
        <?php else: ?>
            <p>Program not available.</p>
        <?php endif; ?>
    </div>

    <div class="dashboard-card">
        <h2>Modules</h2>
        <ul>
            <li>Introduction to Programming</li>
            <li>Data Structures</li>
            <li>Algorithms</li>
            <li>Operating Systems</li>
            <!-- In a dynamic version, you could fetch these from your database -->
        </ul>
    </div>

    <div class="dashboard-card">
        <h2>Upcoming Events</h2>
        <ul>
            <li>Open Day - 15/04/2025</li>
            <li>Application Deadline - 30/04/2025</li>
            <!-- Or dynamically load events if you implement that functionality -->
        </ul>
    </div>
</div>

<footer class="footer">
    &copy; Created by M&K. All rights reserved.
</footer>
</body>
</html>

