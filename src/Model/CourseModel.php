<?php
namespace App\Model;

use PDO;

class CourseModel {

    private $conn;

    // Inject the PDO connection
    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    // Method to search for programs and modules
    public function searchCourses(string $searchQuery): array {
        $search = '%' . $searchQuery . '%';

        $stmt = $this->conn->prepare("
            SELECT p.name AS program_name, m.name AS module_name
            FROM programs p
            LEFT JOIN program_modules pm ON p.id = pm.program_id
            LEFT JOIN modules m ON m.id = pm.module_id
            WHERE p.name LIKE :search OR m.name LIKE :search
        ");
        $stmt->bindParam(':search', $search);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
