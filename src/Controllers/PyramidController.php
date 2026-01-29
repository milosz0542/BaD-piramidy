<?php

require_once __DIR__ . '/../Models/Pyramid.php';
require_once __DIR__ . '/../Models/Pharaon.php';
require_once __DIR__ . '/../Models/Location.php';
require_once __DIR__ . '/../Models/Material.php';

class PyramidController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $pyramidModel = new Pyramid($this->pdo);

        $pyramids = $pyramidModel->getAll();

        require __DIR__ . '/../Views/pyramids/index.php';
    }

    // Public user-facing browse with sorting/filtering
    public function browse() {
        $params = [
            'sort' => $_GET['sort'] ?? 'nazwa',
            'dir' => $_GET['dir'] ?? 'asc',
            'pharaon' => isset($_GET['pharaon']) && $_GET['pharaon'] !== '' ? (int)$_GET['pharaon'] : null,
            'lokalizacja' => isset($_GET['lokalizacja']) && $_GET['lokalizacja'] !== '' ? (int)$_GET['lokalizacja'] : null,
            'q' => trim($_GET['q'] ?? '')
        ];

        $pyramidModel = new Pyramid($this->pdo);
        $pharaonModel = new Pharaon($this->pdo);
        $locationModel = new Location($this->pdo);

        $pyramids = $pyramidModel->find($params);
        $pharaons = $pharaonModel->getAll();
        $locations = $locationModel->getAll();

        // expose to view
        $filters = $params;
        require __DIR__ . '/../Views/pyramids/browse.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                http_response_code(400);
                echo 'Invalid CSRF token';
                return;
            }
            $data = [
                'nazwa' => trim($_POST['nazwa'] ?? ''),
                'wysokosc_pierwotna' => $_POST['wysokosc_pierwotna'] !== '' ? (float)$_POST['wysokosc_pierwotna'] : null,
                'id_far' => $_POST['id_far'] !== '' ? (int)$_POST['id_far'] : null,
                'id_lok' => $_POST['id_lok'] !== '' ? (int)$_POST['id_lok'] : null,
            ];
            $pyramidModel = new Pyramid($this->pdo);
            $pyramidModel->create($data);
            header('Location: /?page=piramidy');
            return;
        }
        // render form inside index for simplicity
        $this->index();
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                http_response_code(400);
                echo 'Invalid CSRF token';
                return;
            }
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                $pyramidModel = new Pyramid($this->pdo);
                $pyramidModel->delete($id);
            }
            header('Location: /?page=piramidy');
            return;
        }
        http_response_code(405);
    }

    public function addMaterial() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                http_response_code(400);
                echo 'Invalid CSRF token';
                return;
            }
            $pyramidId = (int)($_POST['id_pir'] ?? 0);
            $materialId = (int)($_POST['id_mat'] ?? 0);
            $usage = trim($_POST['zastosowanie'] ?? '');

            if ($pyramidId > 0 && $materialId > 0) {
                $materialModel = new Material($this->pdo);
                $materialModel->addToPyramid($pyramidId, $materialId, $usage);
            }
            header('Location: /?page=piramidy&action=show&id=' . $pyramidId);
            return;
        }

        $pyramidModel = new Pyramid($this->pdo);
        $materialModel = new Material($this->pdo);

        $pyramids = $pyramidModel->getAll();
        $materials = $materialModel->getAll();

        require __DIR__ . '/../Views/pyramids/add_material.php';
    }

    public function show($id) {
        $pyramidModel = new Pyramid($this->pdo);
        $materialModel = new Material($this->pdo);

        $pyramid = $pyramidModel->getDetailsById($id);
        if (!$pyramid) {
            http_response_code(404);
            echo 'Nie znaleziono piramidy';
            return;
        }

        // Optional: materials relation
        $materials = method_exists($materialModel, 'getByPyramidId') ? $materialModel->getByPyramidId($id) : [];

        $allMaterials = $materialModel->getAll();

        require __DIR__ . '/../Views/pyramids/show.php';
    }
}

?>