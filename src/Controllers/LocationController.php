<?php

require_once __DIR__ . '/../Models/Location.php';

class LocationController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $model = new Location($this->pdo);
        $locations = $model->getAll();
        require __DIR__ . '/../Views/locations/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->index();
        }
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }
        $name = trim($_POST['nazwa_regionu'] ?? '');
        if ($name !== '') {
            $model = new Location($this->pdo);
            $model->create(['nazwa_regionu' => $name]);
        }
        header('Location: /?page=regiony');
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $model = new Location($this->pdo);
            $model->delete($id);
        }
        header('Location: /?page=regiony');
    }
}
