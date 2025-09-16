<?php
namespace App\Model;

use PDO;

class RegisterModel {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    public function emailExists(string $email): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createUser(string $email, string $password, string $name): int {
        $stmt = $this->conn->prepare("INSERT INTO users (email, password, name, role) VALUES (:email, :password, :name, 'student')");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return (int) $this->conn->lastInsertId();
    }

    public function getProgramIdByName(string $name): ?int {
        $stmt = $this->conn->prepare("SELECT id FROM programmes WHERE name = :name");
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['id'] ?? null;
    }

    public function createStudent(int $user_id, string $name, string $last_name, string $email, string $phone, int $program_id): int {
        $stmt = $this->conn->prepare("INSERT INTO students (user_id, name, last_name, email, phone_number, program_id)
            VALUES (:user_id, :first_name, :last_name, :email, :phone_number, :program_id)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone_number', $phone);
        $stmt->bindParam(':program_id', $program_id);
        $stmt->execute();
        return (int) $this->conn->lastInsertId();
    }

    public function saveInterest(int $student_id, int $program_id): void {
        $stmt = $this->conn->prepare("INSERT INTO student_interest (student_id, program_id)
            VALUES (:student_id, :program_id)");
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':program_id', $program_id);
        $stmt->execute();


    }

    public function getAllPrograms() {
        $stmt = $this->conn->query("SELECT * FROM programmes"); // adjust table name if needed
        return $stmt->fetchAll();
    }

}
