<?php
namespace App\Controller;

use App\Model\StudentModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class StudentController {
    protected $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function dashboard(Request $request, Response $response): Response {
        session_start();

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $model = new StudentModel($this->db);
        $user_data = $model->getStudentDashboardData($_SESSION['user_id']);

        if (!$user_data) {
            $response->getBody()->write("User not found.");
            return $response->withStatus(404);
        }

        // Optional: fetch modules dynamically
        $modules = $model->getStudentModules($user_data['program_id']);

        ob_start();
        include __DIR__ . '/../../templates/Student/student-dashboard.php';
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response;
    }
}
