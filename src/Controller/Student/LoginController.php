<?php

namespace App\Controller\Student;

use App\Config\Database;
use PDO;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class LoginController
{
    protected PDO $db;
    protected Twig $twig;

    public function __construct()
    {
        $this->db = (new Database())->connect();
        $this->twig = Twig::create(__DIR__ . '/../../../views', ['cache' => false]);
    }

    public function login(Request $request, Response $response): Response
    {
        session_start();

        $method = $request->getMethod();

        if ($method === 'POST') {
            $data = (array) $request->getParsedBody();
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['error_message'] = 'Please fill in all fields.';
                return $response->withHeader('Location', '/login')->withStatus(302);
            }

            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Set session data
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role']; // Assuming you have a `role` column

                // Redirect based on role
                switch ($user['role']) {
                    case 'admin':
                        return $response->withHeader('Location', '/admin/dashboard')->withStatus(302);
                    case 'staff':
                        return $response->withHeader('Location', '/staff/list')->withStatus(302);
                    case 'student':
                    default:
                        return $response->withHeader('Location', '/student/dashboard')->withStatus(302);
                }
            } else {
                $_SESSION['error_message'] = 'Invalid email or password.';
                return $response->withHeader('Location', '/login')->withStatus(302);
            }
        }

        // Handle GET request
        $error = $_SESSION['error_message'] ?? null;
        unset($_SESSION['error_message']);

        return $this->twig->render($response, 'login.html.twig', [
            'error_message' => $error
        ]);
    }
}
