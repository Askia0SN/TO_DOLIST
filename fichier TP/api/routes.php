<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\TaskController;



// Initialisation
$database = new Database();
$db = $database->connect();
$taskController = new TaskController($db);

// Récupération de la route
$requestMethod = $_SERVER['REQUEST_METHOD'];
$uri = explode('/', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Gestion des routes
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);


if ($uri[1] === 'tasks') {
    switch ($requestMethod) {
        case 'GET':
            //Vérifier si on a l'id 
            if(isset($uri[2])) {
                $id = $uri[2];
                $task = $taskController->getTask($id);
                echo json_encode($task);
                break;
            }
            $tasks = $taskController->getAllTasks();
            echo json_encode($tasks);
            break;

        case 'POST':
            $id = $taskController->addTask($input['libelle']);
            echo json_encode(['id' => $id]);
            break;

        case 'PUT':
            $id = $uri[2];
           
            $taskController->updateTask($id,$input['etat']);
            echo json_encode(['message' => 'Task updated successfully']);
            break;
        case 'DELETE':
            $id = $uri[2];
            $taskController->deleteTask($id);
            echo json_encode(['message' => 'Task deleted']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method not allowed']);
            break;
    }
} 

else {
    http_response_code(404);
    echo json_encode(['message' => 'Endpoint not found']);
}
