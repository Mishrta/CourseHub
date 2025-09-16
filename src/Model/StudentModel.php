<?php
namespace App\Model;

use PDO;

class StudentModel {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // ✅ Fetch student profile data
    public function getStudentProfile(int $user_id): ?array {
        $query = "SELECT students.*, programmes.name AS program_name 
                  FROM students 
                  JOIN programmes ON students.program_id = programmes.id 
                  WHERE students.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // ✅ Update student profile
    public function updateStudentProfile(int $user_id, string $name, string $phone): bool {
        $query = "UPDATE students 
                  SET first_name = :first_name, phone_number = :phone 
                  WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ✅ Dashboard: basic profile + program
    public function getStudentDashboardData(int $user_id): ?array {
        $query = "SELECT students.*, programmes.name AS program_name 
                  FROM students 
                  JOIN programmes ON students.program_id = programmes.id 
                  WHERE students.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // ✅ Get modules linked to student’s program
    public function getStudentModules(int $program_id): array {
        $query = "SELECT name FROM modules WHERE program_id = :program_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':program_id', $program_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
