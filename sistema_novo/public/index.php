<?php
// 1. Configuração de Erros (Desative 'display_errors' em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Carregar Dependências (CORE)
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/Security.php';

// 3. Carregar Controllers e Models
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php'; // <-- ADICIONADO
require_once __DIR__ . '/../app/models/UserModel.php';
// O EmployeeModel é carregado dentro do EmployeeController, mas podemos adicionar aqui se preferir
require_once __DIR__ . '/../app/controllers/DashboardController.php';
// 4. Normalização da URL (Roteamento)
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = parse_url(BASE_URL, PHP_URL_PATH);

if ($basePath && strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Remove /public se estiver presente na URL
$requestUri = str_replace('/public', '', $requestUri);

// Remove query string e normaliza
$url = parse_url($requestUri, PHP_URL_PATH);
$url = rtrim($url, '/');
$url = $url ?: '/';

// 5. Dispatch (Roteamento das Requisições)
switch ($url) {
    // --- AUTENTICAÇÃO ---
    case '/':
    case '/login':
    if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] === 'admin') {
        header("Location: " . BASE_URL . "/dashboard");
    } else {
        header("Location: " . BASE_URL . "/employee/dashboard");
    }

    exit;
}
        require_once __DIR__ . '/../app/views/login.php';
        break;
case '/dashboard':
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/login");
        exit;
    }
    $controller = new DashboardController();
    $controller->index();
    break;
    case '/auth/login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new AuthController();
            $controller->login($_POST);
        } else {
            header("Location: " . BASE_URL . "/login");
        }
        break;

    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case '/forgot-password':
        require_once __DIR__ . '/../app/views/forgot_password.php';
        break;

    case '/auth/forgot-password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new AuthController();
            $controller->requestPasswordReset($_POST);
        }
        break;

    case '/reset-password':
        require_once __DIR__ . '/../app/views/reset_password.php';
        break;

    case '/auth/reset-password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new AuthController();
            $controller->processPasswordReset($_POST);
        }
        break;

    case '/change-password':
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
        require_once __DIR__ . '/../app/views/change_password.php';
        break;

    // --- DASHBOARD ---
    case '/dashboard':
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
        require_once __DIR__ . '/../app/views/dashboard_admin.php';
        break;

    // --- MÓDULO DE FUNCIONÁRIOS (CRUD) ---
    case '/employees':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        }
        $controller = new EmployeeController();
        $controller->index();
        break;

    case '/employees/create':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        }
        $controller = new EmployeeController();
        $controller->create();
        break;

    case '/employees/store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new EmployeeController();
            $controller->store($_POST, $_FILES);
        } else {
            header("Location: " . BASE_URL . "/employees/create");
        }
        break;

    case '/employees/edit':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller = new EmployeeController();
            $controller->edit($id);
        } else {
            header("Location: " . BASE_URL . "/employees");
        }
        break;

    case '/employees/update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new EmployeeController();
            $controller->update($_POST['id'], $_POST, $_FILES);
        } else {
            header("Location: " . BASE_URL . "/employees");
        }
        break;

    case '/employees/delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new EmployeeController();
            $controller->delete($_POST['id']);
        } else {
            header("Location: " . BASE_URL . "/employees");
        }
        break;
    // --- ÁREA DO FUNCIONÁRIO ---
    case '/employee/dashboard':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
        
        $controller = new EmployeeAreaController();
        $controller->dashboard();
        break;

    case '/employee/profile':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') exit;
        $controller = new EmployeeAreaController();
        $controller->profile();
        break;

    case '/employee/profile/update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new EmployeeAreaController();
            $controller->updateProfile($_POST);
        }
        break;

    case '/employee/time-clock':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') exit;
        $controller = new EmployeeAreaController();
        $controller->timeClock();
        break;

    case '/employee/time-clock/action':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller = new EmployeeAreaController();
            $controller->registerTime($_POST);
        }
        break;

    case '/employee/payroll':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') exit;
        $controller = new EmployeeAreaController();
        $controller->payroll();
        break;
    // --- ROTA PADRÃO (404) ---
    default:
        http_response_code(404);
        echo "<h1>404 - Página Não Encontrada</h1>";
        echo "<p>O caminho <strong>$url</strong> não existe no sistema.</p>";
        echo "<p><strong>URL original:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
        echo "<a href='" . BASE_URL . "/login'>Voltar ao Login</a>";
        break;
}