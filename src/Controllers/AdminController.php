<?php

class AdminController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        require __DIR__ . '/../Views/admin/index.php';
    }
}

?>
