<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
    header("Location: admin-login.html.twig");
    exit();
}


include('../config/db_connection.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $confirm_password = htmlspecialchars(trim($_POST['confirm_password']));


    if ($password !== $confirm_password) {
        $_SESSION['error_message'] = "Passwords do not match!";
        header("Location: add_staff.php");
        exit();
    }


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO staff (name, email, password, role) VALUES (:name, :email, :password, :role)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->bindParam(':role', $role);

    $role = 'staff';

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Staff member added successfully!";
        header("Location: admin_dashboard.php");
    } else {
        $_SESSION['error_message'] = "Error adding staff member!";
        header("Location: add_staff.php");
    }
    exit();
}
?>
