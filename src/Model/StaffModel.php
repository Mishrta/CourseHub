<?php

namespace App\Model;

use PDO;

class StaffModel
{
    private $db;

    public function __construct()
    {
        // Database connection (Use environment variables in production)
        $this->db ;
    }

    // Method to add a new staff member to the database
    public function addNewStaff($name, $email, $hashedPassword)
    {
        try {
            // Prepare the SQL statement to insert the new staff member
            $stmt = $this->db->prepare("INSERT INTO staff (name, email, password) VALUES (:name, :email, :password)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);

            // Execute the query
            return $stmt->execute();
        } catch (\PDOException $e) {
            // Log error for debugging and return false if the operation fails
            error_log('Error adding staff: ' . $e->getMessage());
            return false;
        }
    }
}
