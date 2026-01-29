<?php

class Pyramid {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT
                    p.id_pir,
                    p.nazwa,
                    p.wysokosc_pierwotna AS wysokosc_pierwotna_m,
                    f.imie AS faraon,
                    l.nazwa_regionu AS region
                FROM piramidy p
                LEFT JOIN faraonowie f ON p.id_far = f.id_far
                LEFT JOIN regiony l ON p.id_lok = l.id_lok";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM piramidy WHERE id_pir = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Detailed single record with joins (for user view)
    public function getDetailsById($id) {
        $sql = "SELECT 
                    p.id_pir,
                    p.nazwa,
                    p.wysokosc_pierwotna AS wysokosc_pierwotna_m,
                    p.id_far,
                    p.id_lok,
                    f.imie AS faraon,
                    l.nazwa_regionu AS region
                FROM piramidy p
                LEFT JOIN faraonowie f ON p.id_far = f.id_far
                LEFT JOIN regiony l ON p.id_lok = l.id_lok
                WHERE p.id_pir = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Flexible finder with filters and sorting (for user browse)
    public function find(array $params = []) {
        $where = [];
        $bind = [];

        if (!empty($params['pharaon'])) {
            $where[] = 'p.id_far = :pharaon';
            $bind['pharaon'] = (int)$params['pharaon'];
        }
        if (!empty($params['lokalizacja'])) {
            $where[] = 'p.id_lok = :lokalizacja';
            $bind['lokalizacja'] = (int)$params['lokalizacja'];
        }
        if (isset($params['q']) && $params['q'] !== '') {
            $where[] = 'p.nazwa LIKE :q';
            $bind['q'] = '%' . $params['q'] . '%';
        }

        $orderWhitelist = [
            'nazwa' => 'p.nazwa',
            'faraon' => 'f.imie',
            'region' => 'l.nazwa_regionu',
            'wysokosc' => 'p.wysokosc_pierwotna'
        ];
        $sortKey = $params['sort'] ?? 'nazwa';
        $orderBy = $orderWhitelist[$sortKey] ?? $orderWhitelist['nazwa'];
        $dir = strtolower($params['dir'] ?? 'asc');
        $dir = $dir === 'desc' ? 'DESC' : 'ASC';

        $sql = "SELECT 
                    p.id_pir,
                    p.nazwa,
                    p.wysokosc_pierwotna AS wysokosc_pierwotna_m,
                    f.imie AS faraon,
                    l.nazwa_regionu AS region
                FROM piramidy p
                LEFT JOIN faraonowie f ON p.id_far = f.id_far
                LEFT JOIN regiony l ON p.id_lok = l.id_lok";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= " ORDER BY $orderBy $dir";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bind);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO piramidy (nazwa, wysokosc_pierwotna, id_far, id_lok)
                VALUES (:nazwa, :wysokosc, :id_far, :id_lok)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nazwa' => $data['nazwa'],
            'wysokosc' => $data['wysokosc_pierwotna'] ?? null,
            'id_far' => $data['id_far'] ?? null,
            'id_lok' => $data['id_lok'] ?? null,
        ]);
        return $this->pdo->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM piramidy WHERE id_pir = :id");
        return $stmt->execute(['id' => $id]);
    }
}

?>