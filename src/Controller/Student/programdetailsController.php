<?php
// Include necessary files
namespace App\Controller;

use App\Model\programdetailsModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class programdetailsController
{
    protected $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        $model = new programdetailsModel($this->db);
        $program = $model->getProgram($id);

        if (!$program) {
            $response->getBody()->write("Program not found.");
            return $response->withStatus(404);
        }

        $modules_by_year = $model->getModulesGroupedByYear($id);

        // Capture the view
        ob_start();
        include __DIR__ . '/../../templates/Student/program-details.php';
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response;
    }
}
