
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register and Submit Interest - Student Course Hub</title>
    <link rel="stylesheet" href="/Coursehub/public/css/registerinterest.css">
</head>
<body>

<!-- Register Section (Split Layout) -->
<section class="register-interest">
    <div class="form-container">
        <h2>Create Your Account And Register Interest</h2>
        <p>Fill out the form below to register your interest in a program.</p>

        <form action="/CourseHub/public/registerinterest" method="POST">
        <div class="form-group">
                <label for="name">First Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your first name" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>
            </div>

            <div class="form-group">
                <label for="phone_number">Phone Number</label>
                <input type="text" id="phone_number" name="phone_number" placeholder="Enter your phone number" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="form-group">
                <label for="program">Program of Interest</label>
                <select id="program" name="program" required>
                    <option value="" disabled selected>Select a Program</option>
                    <?php foreach ($programs as $program): ?>
                        <option value="<?= htmlspecialchars($program['id']) ?>">
                            <?= htmlspecialchars($program['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn">Submit</button>
            </div>
        </form>
    </div>
</section>
</body>
</html>
