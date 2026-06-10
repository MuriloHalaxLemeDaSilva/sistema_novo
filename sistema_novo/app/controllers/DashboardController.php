<?php
require_once __DIR__ . '/../models/DashboardModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new DashboardModel();
    }

    public function index() {
        // Verifica se é admin (opcional, mas recomendado)
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        $stats = $this->model->getAdminStats();
        require_once __DIR__ . '/../views/dashboard_admin.php';
    }
}