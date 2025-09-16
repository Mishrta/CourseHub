<?php

// Inside ProgrammeController.php

namespace App\Controller\Student;


use App\Model\ProgrammeModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ProgrammeController
{
    protected $view;
    protected $db;
    protected $ProgrammeModel;

    // Constructor to inject dependencies (view and database connection)
    public function __construct($view, $db)
    {
        $this->view = $view;
        $this->db = $db;
        $this->ProgrammeModel = new ProgrammeModel($db);
    }

    // Method to show all programmes
    public function showAllProgrammes(Request $request, Response $response): Response
    {
        $programmes = $this->ProgrammeModel->getAllProgrammes(); // Example method in the model
        return $this->view->render($response, 'Student/programmes.php', [
            'programmes' => $programmes
        ]);
    }

    // Method to handle searching programmes
    public function searchProgrammes($request, $response)
    {
        $searchQuery = $request->getParsedBody()['query'];
        $programmes = $this->ProgrammeModel->searchProgrammes($searchQuery); // Example method in the model

        if (count($programmes) > 0) {
            return $response->withJson($programmes);
        } else {
            return $response->getBody()->write("No programmes found.");
        }
    }
}


