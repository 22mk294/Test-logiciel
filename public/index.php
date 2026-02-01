<?php

require_once __DIR__ . '/../vendor/autoload.php';

use TaskFlow\TaskRepository;
use TaskFlow\TaskController;

$pdo = new PDO('sqlite:'.__DIR__.'/database.db');
$TaskRepository = new TaskRepository($pdo);
$TaskController = new TaskController($TaskRepository);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

if($method == 'POST' and $uri == '/api/tasks'){
    $json = file_get_contents('php://input');
    $data = json_decode($json, true)?? [];

    $response = $TaskController->store($data);
    http_response_code($response['status']);
    header('Content-Type: application/json');
    echo json_encode($response);
} 
elseif($method == 'GET' and $uri == '/api/tasks') {
    $response = $TaskController->index();

    http_response_code($response['status']);
    echo json_encode($response);
    exit;
} 
else {
    http_response_code(404);
    echo json_encode(['error' => 'Route introuvable']);
    exit;
}