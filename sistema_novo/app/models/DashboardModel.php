<?php
require_once __DIR__ . '/../../config/config.php';

class DashboardModel {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function getAdminStats() {
        $stats = [];

        // Total de funcionários
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM employees");
        $stats['total_employees'] = $stmt->fetch()['total'];

        // Funcionários Ativos
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM employees WHERE status = 'active'");
        $stats['active_employees'] = $stmt->fetch()['total'];

        // Funcionários Inativos
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM employees WHERE status = 'inactive'");
        $stats['inactive_employees'] = $stmt->fetch()['total'];

        // Férias Pendentes
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM vacations WHERE status = 'pending'");
        $stats['pending_vacations'] = $stmt->fetch()['total'];

        // Custo Salarial Mensal Base (Soma dos salários dos ativos)
        $stmt = $this->pdo->query("SELECT SUM(base_salary) as total FROM employees WHERE status = 'active'");
        $stats['monthly_payroll'] = $stmt->fetch()['total'] ?? 0;

        return $stats;
    }
}