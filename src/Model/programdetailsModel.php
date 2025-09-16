<?php
namespace App\Model;

use PDO;

class programdetailsModel {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getProgram(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM programs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $program = $stmt->fetch(PDO::FETCH_ASSOC);

        return $program ?: null;
    }

    public function getModulesGroupedByYear(int $program_id): array {
        $stmt = $this->conn->prepare("
            SELECT * FROM modules 
            WHERE program_id = :program_id 
            ORDER BY year ASC
        ");
        $stmt->bindParam(':program_id', $program_id, PDO::PARAM_INT);
        $stmt->execute();

        $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($modules as $module) {
            $grouped[$module['year']][] = $module['name'];
        }

        return $grouped;
    }
}
