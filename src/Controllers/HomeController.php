<?php

class HomeController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        // simple landing page linking to admin
        require __DIR__ . '/../Views/home.php';
    }
}
