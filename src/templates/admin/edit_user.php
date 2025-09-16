<?php
global $conn;
include('../../config/db_connection.php');
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../admin-login.html.twig");
    exit();
}

$user_id = $_GET['id'] ?? null;


if ($user_id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newRole = $_POST['role'];

    $update = $conn->prepare("UPDATE users SET role = :role WHERE id = :id");
    $update->bindParam(':role', $newRole);
    $update->bindParam(':id', $user_id);

    if ($update->execute()) {
        header("Location: manage-users.php");
        exit();
    } else {
        echo "Failed to update user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User Role</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<h2>Edit Role for <?= htmlspecialchars($user['email']) ?></h2>
<form method="post">
    <label for="role">Select Role:</label>
    <select name="role" id="role" required>
        <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>Student</option>
        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>
    <button type="submit">Update</button>
</form>
</body>
</html>
