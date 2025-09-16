<?php

namespace App\Model;

class ProgrammeModel
{
    protected $db;

    // Constructor to inject the database connection into the model
    public function __construct($db)
    {
        $this->db = $db;
    }

    // Function to search for programmes and their modules
    public function searchProgrammes($searchQuery)
    {
        // Prepare the search query (use LIKE for partial matching)
        $searchQuery = "%" . $searchQuery . "%";
        $stmt = $this->db->prepare("
            SELECT p.name AS programme_name, m.name AS module_name
            FROM programmes p
            LEFT JOIN programme_modules pm ON p.id = pm.programme_id
            LEFT JOIN modules m ON m.id = pm.module_id
            WHERE p.name LIKE ? OR m.name LIKE ?
        ");
        $stmt->bindParam(1, $searchQuery, \PDO::PARAM_STR);
        $stmt->bindParam(2, $searchQuery, \PDO::PARAM_STR);
        $stmt->execute();

        // Return the result as an array
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    // Get all programmes
    public function getAllProgrammes()
    {
        $stmt = $this->db->query("SELECT * FROM programmes"); // Adjust SQL query to your needs
        return $stmt->fetchAll();
    }


}


