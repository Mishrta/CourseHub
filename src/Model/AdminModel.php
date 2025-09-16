<?php

namespace App\Model;

use PDO;

class AdminModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Get admin by username
    public function getAdminByUsername($username)
    {
        $sql = "SELECT * FROM admin_users WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalStudents()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM students");
        return $stmt->fetchColumn();
    }

    public function getTotalPrograms()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM programs");
        return $stmt->fetchColumn();
    }

    public function getStudentInterests()
    {
        $sql = "SELECT students.first_name, students.last_name, students.email, 
                       programs.name AS program_name, student_interest.created_at AS date_registered, 
                       student_interest.student_id 
                FROM student_interest 
                JOIN students ON student_interest.student_id = students.student_id 
                JOIN programs ON student_interest.programme_id = programs.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


