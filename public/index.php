<?php

require_once __DIR__ . '/../vendor/autoload.php';

$sessionStarted = session_status() === PHP_SESSION_ACTIVE;
if (!$sessionStarted) {
    session_start();
}

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$pdo = require_once __DIR__ . '/../config/database.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// very small helper for CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

function require_controller($name) {
    require_once __DIR__ . "/../src/Controllers/{$name}.php";
}

switch($page) {
    case 'piramidy':
        require_controller('PyramidController');
        $controller = new PyramidController($pdo);
        if ($action === 'create') {
            $controller->create();
        } elseif ($action === 'delete') {
            $controller->delete();
        } elseif ($action === 'add_material') {
            $controller->addMaterial();
        } elseif ($action === 'browse') {
            $controller->browse();
        } elseif ($action === 'show') {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id > 0) {
                $controller->show($id);
            } else {
                http_response_code(400);
                echo 'Brak prawidłowego identyfikatora piramidy';
            }
        } else {
            $controller->index();
        }
        break;

    case 'faraonowie':
        require_controller('PharaonController');
        $controller = new PharaonController($pdo);
        if ($action === 'create') {
            $controller->create();
        } elseif ($action === 'delete') {
            $controller->delete();
        } elseif ($action === 'browse') {
            $controller->browse();
        } elseif ($action === 'logs') {
            $controller->logs();
        } else {
            $controller->index();
        }
        break;

    case 'regiony':
        require_controller('LocationController');
        $controller = new LocationController($pdo);
        if ($action === 'create') {
            $controller->create();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;

    case 'materialy':
        require_controller('MaterialController');
        $controller = new MaterialController($pdo);
        if ($action === 'create') {
            $controller->create();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;

    case 'admin':
        require_controller('AdminController');
        $controller = new AdminController($pdo);
        $controller->index();
        break;

    case 'home':
    default:
        require_controller('HomeController');
        $controller = new HomeController($pdo);
        $controller->index();
}