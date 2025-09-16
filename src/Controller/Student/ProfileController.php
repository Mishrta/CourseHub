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

    public function showProfile(Request $request, Response $response): Response {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $model = new StudentModel($this->db);
        $student = $model->getStudentByUserId($_SESSION['user_id']);

        if (!$student) {
            $response->getBody()->write("User not found.");
            return $response->withStatus(404);
        }

        ob_start();
        include __DIR__ . '/../../templates/Student/student-profile.php';
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response;
    }

    public function updateProfile(Request $request, Response $response): Response {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $model = new StudentModel($this->db);

        $success = $model->updateStudentProfile(
            $_SESSION['user_id'],
            $data['first_name'] ?? '',
            $data['last_name'] ?? '',
            $data['phone'] ?? ''
        );

        $redirect = $success ? '/student-profile?status=success' : '/student-profile?status=fail';
        return $response->withHeader('Location', $redirect)->withStatus(302);
    }
}
