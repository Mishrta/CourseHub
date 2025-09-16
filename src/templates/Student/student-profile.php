<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/student.css">
    <link rel="stylesheet" href="css/sidebar.css">
</head>
<body>

<?php include('../framework/sidebar.php'); ?>

<section class="student-profile">
    <div class="container">
        <h2>Edit Profile</h2>
        <form action="../controller/Student/ProfileController.php" method="POST">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="program">Program</label>
                <input type="text" id="program" name="program" value="<?php echo htmlspecialchars($student['program_name']); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($student['phone_number']); ?>" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn">Update Profile</button>
            </div>
        </form>
    </div>
</section>

</body>
</html>
