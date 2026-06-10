<?php
require_once __DIR__ . '/../models/EmployeeAreaModel.php';
require_once __DIR__ . '/../../helpers/Security.php';

class EmployeeAreaController {
    private $model;

    public function __construct() {
        $this->model = new EmployeeAreaModel();
    }

    private function checkAccess() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
    }

    public function dashboard() {
        $this->checkAccess();
        $employeeId = $this->model->getEmployeeId($_SESSION['user_id']);
        $profile = $this->model->getProfile($_SESSION['user_id']);
        $todayRecord = $this->model->getTodayTimeRecord($employeeId);
        
        require_once __DIR__ . '/../views/employee/dashboard.php';
    }

    public function profile() {
        $this->checkAccess();
        $profile = $this->model->getProfile($_SESSION['user_id']);
        require_once __DIR__ . '/../views/employee/profile.php';
    }

    public function updateProfile($post) {
        $this->checkAccess();
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) die("Erro CSRF");

        $result = $this->model->updateProfile($_SESSION['user_id'], $post);
        if ($result) {
            $_SESSION['flash_success'] = "Dados atualizados com sucesso!";
        } else {
            $_SESSION['flash_error'] = "Erro ao atualizar dados.";
        }
        header("Location: " . BASE_URL . "/employee/profile");
        exit;
    }

    public function timeClock() {
        $this->checkAccess();
        $employeeId = $this->model->getEmployeeId($_SESSION['user_id']);
        $todayRecord = $this->model->getTodayTimeRecord($employeeId);
        $history = $this->model->getTimeHistory($employeeId);
        
        require_once __DIR__ . '/../views/employee/time_clock.php';
    }

    public function registerTime($post) {
        $this->checkAccess();
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) die("Erro CSRF");

        $employeeId = $this->model->getEmployeeId($_SESSION['user_id']);
        $result = $this->model->registerTime($employeeId, $post['action']);

        if ($result === true) {
            $_SESSION['flash_success'] = "Registro de ponto realizado com sucesso!";
        } else {
            $_SESSION['flash_error'] = "Ação inválida para o estado atual do ponto.";
        }
        header("Location: " . BASE_URL . "/employee/time-clock");
        exit;
    }

    public function payroll() {
        $this->checkAccess();
        $employeeId = $this->model->getEmployeeId($_SESSION['user_id']);
        $profile = $this->model->getProfile($_SESSION['user_id']);
        $history = $this->model->getPayrollHistory($employeeId);
        
        require_once __DIR__ . '/../views/employee/payroll.php';
    }
}