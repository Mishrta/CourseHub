<?php
namespace App\Controller;

use App\Model\ContactModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ContactController {
    protected PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function submit(Request $request, Response $response): Response {
        $data = $request->getParsedBody();

        $name = htmlspecialchars(trim($data['name'] ?? ''));
        $email = htmlspecialchars(trim($data['email'] ?? ''));
        $subject = htmlspecialchars(trim($data['subject'] ?? ''));
        $message = htmlspecialchars(trim($data['message'] ?? ''));

        if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
            if (ContactModel::saveMessageToDatabase($name, $email, $subject, $message, $this->db)) {
                $response->getBody()->write("Thank you for contacting us. Your message has been saved.");
            } else {
                $response->getBody()->write("There was an error saving your message. Please try again later.");
            }
        } else {
            $response->getBody()->write("Please fill in all the fields.");
        }

        return $response;
    }

    public function showForm(Request $request, Response $response): Response {
        ob_start();
        include __DIR__ . '/../../templates/Student/contact.php';
        $html = ob_get_clean();
        $response->getBody()->write($html);
        return $response;
    }
}
