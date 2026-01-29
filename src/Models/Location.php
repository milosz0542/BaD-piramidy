<?php

class Location {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM regiony ORDER BY nazwa_regionu ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM regiony WHERE id_lok = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO regiony (nazwa_regionu) VALUES (:nazwa)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nazwa' => $data['nazwa_regionu']]);
        return $this->pdo->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM regiony WHERE id_lok = :id");
        return $stmt->execute(['id' => $id]);
    }
}