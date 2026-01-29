<?php

require_once __DIR__ . '/../Models/Pharaon.php';

class PharaonController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $model = new Pharaon($this->pdo);
        $pharaons = $model->getAll();
        require __DIR__ . '/../Views/pharaons/index.php';
    }

    public function browse() {
        $model = new Pharaon($this->pdo);
        $pharaons = $model->getAll();
        require __DIR__ . '/../Views/pharaons/browse.php';
    }

    public function logs() {
        $model = new Pharaon($this->pdo);
        $logs = $model->getLogs();
        require __DIR__ . '/../Views/pharaons/logs.php';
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
        $name = trim($_POST['imie'] ?? '');
        $dynasty = trim($_POST['dynastia'] ?? '');
        $years = trim($_POST['lata_panowania'] ?? '');
        if ($name !== '') {
            $model = new Pharaon($this->pdo);
            $model->create([
                'imie' => $name,
                'dynastia' => $dynasty,
                'lata_panowania' => $years
            ]);
        }
        header('Location: /?page=faraonowie');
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
            $model = new Pharaon($this->pdo);
            $model->delete($id);
        }
        header('Location: /?page=faraonowie');
    }
}
