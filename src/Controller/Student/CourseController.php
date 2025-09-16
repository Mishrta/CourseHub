<?php
namespace App\Controller;

use App\Model\CourseModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CourseController {

    public function searchCourses(Request $request, Response $response): Response {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        $parsedBody = $request->getParsedBody();
        $searchQuery = $parsedBody['query'] ?? '';

        if ($searchQuery) {
            $courses = CourseModel::searchCourses($searchQuery);

            if (count($courses) > 0) {
                $html = "<ul>";
                foreach ($courses as $course) {
                    $html .= "<li><strong>Program:</strong> " . htmlspecialchars($course['program_name']) .
                        " | <strong>Module:</strong> " . htmlspecialchars($course['module_name']) . "</li>";
                }
                $html .= "</ul>";
            } else {
                $html = "No courses or modules found for your search query.";
            }

            $response->getBody()->write($html);
        }

        return $response;
    }
}
