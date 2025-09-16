<?php
// Include the existing database connection
global $conn;
include('H:/p3t/phpappfolder/public_php/studentcoursehub/config/db_connection.php');

try {
    // Fetch all programs from the 'programs' table
    $stmt = $conn->prepare("SELECT name FROM programs"); // Adjust the table name if needed
    $stmt->execute();
    $programs = $stmt->fetchAll(PDO::FETCH_ASSOC);  // Fetch as associative array
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}
?>
