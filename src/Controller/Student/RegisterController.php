<?php
namespace App\Controller\Student;

use App\Model\RegisterModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class RegisterController {
    protected $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function register(Request $request, Response $response): Response {
        session_start();
        $data = $request->getParsedBody();

        $first_name = htmlspecialchars(trim($data['name']));
        $last_name = htmlspecialchars(trim($data['last_name']));
        $email = htmlspecialchars(trim($data['email']));
        $password = htmlspecialchars(trim($data['password']));
        $phone = htmlspecialchars(trim($data['phone_number']));

        // ✅ updated to get program ID directly
        $program_id = (int) $data['program'];
        if ($program_id <= 0) {
            $_SESSION['error_message'] = "Selected program not found.";
            return $response->withHeader('Location', '/CourseHub/src/templates/Student/registerinterest')->withStatus(302);
        }

        $model = new RegisterModel($this->db);

        if ($model->emailExists($email)) {
            $_SESSION['error_message'] = "This email is already registered. Please log in.";
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $user_id = $model->createUser($email, $hashed_password, $name . ' ' . $last_name);

        $student_id = $model->createStudent($user_id, $name, $last_name, $email, $phone, $program_id);
        $model->saveInterest($student_id, $program_id);

        $_SESSION['success_message'] = "You have successfully registered and submitted your program interest!";
        return $response->withHeader('Location', '/thank-you')->withStatus(302);
    }

    // ✅ Add this below the register() method
    public function showForm(Request $request, Response $response): Response {
        session_start();

        $model = new RegisterModel($this->db);
        $programs = $model->getAllPrograms();

        // Make $programs available to the view
        ob_start();
        include VIEW_PATH . '/Student/registerinterest.php';
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response;
    }
}
