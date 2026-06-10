<?php

require_once __DIR__ . '/db/connection.php';
require_once __DIR__ . '/models/DecisionModel.php';
require_once __DIR__ . '/controllers/DecisionController.php';

$controller = new DecisionController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $controller->index();
        break;

    case 'roll':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->roll();
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        break;

    case 'saveDeck':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->saveDeck();
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        break;

    case 'loadDeck':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->loadDeck();
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        break;

    case 'history':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->history();
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        break;

    case 'deleteDeck':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->deleteDeck();
        } else {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}