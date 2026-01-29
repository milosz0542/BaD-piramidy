<?php

class Pharaon {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM faraonowie ORDER BY id_far ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM faraonowie WHERE id_far = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO faraonowie (imie, dynastia, lata_panowania) VALUES (:imie, :dynastia, :lata_panowania)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'imie' => $data['imie'],
            'dynastia' => $data['dynastia'] ?? null,
            'lata_panowania' => $data['lata_panowania'] ?? null
        ]);
        return $this->pdo->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM faraonowie WHERE id_far = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getLogs() {
        $sql = "SELECT * FROM logi_faraonowie ORDER BY data_modyfikacji DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}