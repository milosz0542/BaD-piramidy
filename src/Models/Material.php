<?php

class Material {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM materialy ORDER BY nazwa ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM materialy WHERE id_mat = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByPyramidId($id) {
        $sql = "SELECT 
                    m.nazwa,
                    m.twardosc_skala_mohsa,
                    pm.zastosowanie
                FROM materialy m
                JOIN piramida_material pm ON pm.id_mat = m.id_mat
                WHERE pm.id_pir = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO materialy (nazwa, twardosc_skala_mohsa) VALUES (:nazwa, :twardosc)");
        $stmt->execute([
            'nazwa' => $data['nazwa'],
            'twardosc' => $data['twardosc_skala_mohsa'] ?? null
        ]);
        return $this->pdo->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM materialy WHERE id_mat = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function addToPyramid($pyramidId, $materialId, $usage) {
        $stmt = $this->pdo->prepare("INSERT INTO piramida_material (id_pir, id_mat, zastosowanie) VALUES (:id_pir, :id_mat, :zastosowanie)");
        return $stmt->execute([
            'id_pir' => $pyramidId,
            'id_mat' => $materialId,
            'zastosowanie' => $usage
        ]);
    }
}