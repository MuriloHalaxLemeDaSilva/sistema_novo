<?php
require_once __DIR__ . '/../models/EmployeeModel.php';
require_once __DIR__ . '/../../helpers/Security.php';

class EmployeeController {
    private $model;

    public function __construct() {
        $this->model = new EmployeeModel();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $employees = $this->model->getAll($search);
        require_once __DIR__ . '/../views/employees/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/employees/create.php';
    }

    public function store($post, $files) {
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) die("Erro CSRF");

        $photoPath = $this->handleUpload($files['photo'] ?? null);
        $result = $this->model->create($post, $photoPath);

        if ($result === "duplicate") {
            $_SESSION['flash_error'] = "Erro: CPF, E-mail ou Usuário já cadastrados.";
        } elseif ($result) {
            $_SESSION['flash_success'] = "Funcionário cadastrado com sucesso!";
        } else {
            $_SESSION['flash_error'] = "Erro ao cadastrar funcionário.";
        }
        header("Location: " . BASE_URL . "/employees");
        exit;
    }

    public function edit($id) {
        $employee = $this->model->getById($id);
        if (!$employee) {
            header("Location: " . BASE_URL . "/employees");
            exit;
        }
        require_once __DIR__ . '/../views/employees/edit.php';
    }

    public function update($id, $post, $files) {
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) die("Erro CSRF");

        $photoPath = $this->handleUpload($files['photo'] ?? null);
        $result = $this->model->update($id, $post, $photoPath);

        if ($result === "duplicate") {
            $_SESSION['flash_error'] = "Erro: CPF, E-mail ou Usuário já cadastrados.";
        } elseif ($result) {
            $_SESSION['flash_success'] = "Funcionário atualizado com sucesso!";
        } else {
            $_SESSION['flash_error'] = "Erro ao atualizar funcionário.";
        }
        header("Location: " . BASE_URL . "/employees");
        exit;
    }

    public function delete($id) {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) die("Erro CSRF");
        
        $this->model->delete($id);
        $_SESSION['flash_success'] = "Funcionário inativado com sucesso.";
        header("Location: " . BASE_URL . "/employees");
        exit;
    }

    private function handleUpload($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed)) return null;

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('emp_') . '.' . $ext;
        $uploadDir = __DIR__ . '/../../uploads/';
        
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
            return $fileName;
        }
        return null;
    }
}