<?php

require_once __DIR__ . '/../Models/Material.php';

class MaterialController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $model = new Material($this->pdo);
        $materials = $model->getAll();
        require __DIR__ . '/../Views/materials/index.php';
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
        $name = trim($_POST['nazwa'] ?? '');
        $twardosc = $_POST['twardosc'] !== '' ? (int)$_POST['twardosc'] : null;
        if ($name !== '') {
            $model = new Material($this->pdo);
            $model->create([
                'nazwa' => $name,
                'twardosc_skala_mohsa' => $twardosc
            ]);
        }
        header('Location: /?page=materialy');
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
            $model = new Material($this->pdo);
            $model->delete($id);
        }
        header('Location: /?page=materialy');
    }
}
