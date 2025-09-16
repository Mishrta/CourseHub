
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Interest - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage-programs.php">Manage Programs</a></li>
            <li><a href="student-interests.php" class="active">View Student Interest</a></li>
            <li><a href="manage-users.php">User Management</a></li>
            <li><a href="controllers\LogoutController.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <h1>Student Interest Overview</h1>
    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for names or programs...">
    <table id="studentInterestTable">
        <thead>
        <tr>
            <th>Student Name</th>
            <th>Email Address</th>
            <th>Program of Interest</th>
            <th>Date of Registration</th>
            <th>Follow-up Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($interests as $interest): ?>
            <tr>
                <td><?= htmlspecialchars($interest['first_name'] . " " . $interest['last_name']) ?></td>
                <td><?= htmlspecialchars($interest['email']) ?></td>
                <td><?= htmlspecialchars($interest['program_name']) ?></td>
                <td><?= htmlspecialchars($interest['date_registered']) ?></td>
                <td><a href="send_reminder.php?student_id=<?= $interest['student_id'] ?>">Send Reminder</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button onclick="exportTableToCSV('student_interests.csv')">Export to CSV</button>
    <button onclick="exportTableToExcel('student_interests.xlsx')">Export to Excel</button>
</main>
<footer>
    <p>&copy; 2025 Karishna & Mishrta</p>
</footer>

<script>
    function searchTable() {
        let input = document.getElementById("searchInput");
        let filter = input.value.toUpperCase();
        let table = document.getElementById("studentInterestTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 0; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName("td")[0];
            if (td) {
                let txtValue = td.textContent || td.innerText;
                tr[i].style.display = (txtValue.toUpperCase().indexOf(filter) > -1) ? "" : "none";
            }
        }
    }
</script>
</body>
</html>

