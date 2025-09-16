<?php
session_start();

include(__DIR__ . '/../../config/db_connection.php');
include(__DIR__ . '/../../Model/AdminModel.php');


if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin-login.html.twig");
    exit();
}

$totalStudents = AdminModel::getTotalStudents($conn);
$totalPrograms = AdminModel::getTotalPrograms($conn);
$totalRegistrations = AdminModel::getTotalRegistrations($conn);
$programs = AdminModel::getPrograms($conn);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Course Hub</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<header>
    <h1>Admin Dashboard</h1>
    <nav>
        <ul>
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage-programs.php">Manage Programs</a></li>
            <li><a href="student-interests.php" class="active">View Student Interest</a></li>
            <li><a href="manage-users.php">User Management</a></li>
            <li><a href="../../controllers/LogoutController.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="dashboard-overview">
    <h2>Welcome, Admin!</h2>
    <p>Here’s a quick overview of the system:</p>

    <div class="overview-stats">
        <div class="stat-item">
            <h3>Total Students: <?php echo $totalStudents; ?></h3>
        </div>
        <div class="stat-item">
            <h3>Total Programs: <?php echo $totalPrograms; ?></h3>
        </div>
        <div class="stat-item">
            <h3>Total Registrations: <?php echo $totalRegistrations; ?></h3>
        </div>
    </div>
</section>

<section class="manage-programs">
    <h2>Manage Degree Programs</h2>
    <a href="manage-programs.php">Add New Program</a>
    <ul>
        <?php foreach ($programs as $program): ?>
            <li>
                <a href="edit_program.php?id=<?php echo $program['id']; ?>"><?php echo htmlspecialchars($program['name']); ?></a>
                <button>Delete</button>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="view-student-interest">
    <h2>View Student Interest</h2>
    <p>Click below to see a list of students who have shown interest in various degree programs.</p>
    <a href="student_interest.php">View Registrations</a>
</section>
</body>
</html>
