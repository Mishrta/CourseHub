<?php

global $conn;
include('../../config/db_connection.php');


$stmt = $conn->prepare("SELECT id, name, description, level FROM programs");
$stmt->execute();
$programs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Programs</title>
    <link rel="stylesheet" href="../../public/css/admin.css">
</head>
<body>
<main>
    <h1>Manage Programs</h1>
    <a href="add_program.php">Add New Program</a>
    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Level</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($programs as $program): ?>
            <tr>
                <td><?= htmlspecialchars($program['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($program['description'] ?? '') ?>
                </td>
                <td><?= htmlspecialchars($program['level'] ?? '') ?></td>
                <td>
                    <a href="edit_program.php?id=<?= $program['id'] ?>">Edit</a>
                    <a href="delete_program.php?id=<?= $program['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
