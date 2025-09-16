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
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    if ($stmt->execute()) {
        header("Location: manage-users.php");
        exit();
    } else {
        echo "Failed to delete user.";
    }
} else {
    echo "No user ID provided.";
}
?>
