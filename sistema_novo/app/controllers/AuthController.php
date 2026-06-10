<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../../helpers/Security.php';

class AuthController {
    
    /**
     * Processa o login do usuário
     */
    public function login($post) {
        // 1. Validação CSRF
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) {
            die("Erro de Segurança: Token CSRF inválido.");
        }

        // 2. Sanitização dos dados
        $username = Security::sanitize($post['username']);
        $password = $post['password'];

        // 3. Busca o usuário no banco
        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        // 4. Verifica se o usuário existe e a senha está correta
        if ($user && password_verify($password, $user['password_hash'])) {
            // Login bem-sucedido
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            
            // Log de auditoria
            $this->logAction($user['id'], 'Login realizado com sucesso');
            
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        }
        
        // Login falhou
        $_SESSION['error'] = "Credenciais inválidas.";
        if ($user['role'] === 'admin') {
    header("Location: " . BASE_URL . "/dashboard");
} else {
    header("Location: " . BASE_URL . "/employee/dashboard");
}

exit;
    }
    /**
     * Solicita o envio do token de recuperação
     */
    public function requestPasswordReset($post) {
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) {
            die("Erro de Segurança: Token CSRF inválido.");
        }

        $username = Security::sanitize($post['username']);
        $userModel = new UserModel();
        
        // Gera o token (se o usuário existir)
        $token = $userModel->generateResetToken($username);

        if ($token) {
            // NOTA: Em produção, aqui você enviaria um e-mail. 
            // Como é ambiente local, salvamos o token na sessão para exibição.
            $_SESSION['reset_token_display'] = $token;
            $_SESSION['reset_username'] = $username;
            $_SESSION['flash_success'] = "Token gerado com sucesso! (Ambiente local: use o token exibido abaixo)";
        } else {
            // Mensagem genérica por segurança (não revela se o usuário existe ou não)
            $_SESSION['flash_error'] = "Se o usuário existir, um token de recuperação foi gerado.";
        }

        header("Location: " . BASE_URL . "/forgot-password");
        exit;
    }

    /**
     * Processa a redefinição de senha com o token
     */
    public function processPasswordReset($post) {
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) {
            die("Erro de Segurança: Token CSRF inválido.");
        }

        $username = Security::sanitize($post['username']);
        $token = Security::sanitize($post['token']);
        $newPassword = $post['new_password'] ?? '';
        $confirmPassword = $post['confirm_password'] ?? '';

        if (empty($username) || empty($token) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['flash_error'] = "Todos os campos são obrigatórios.";
            header("Location: " . BASE_URL . "/reset-password");
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['flash_error'] = "As senhas não coincidem.";
            header("Location: " . BASE_URL . "/reset-password");
            exit;
        }

        if (strlen($newPassword) < 6) {
            $_SESSION['flash_error'] = "A senha deve ter no mínimo 6 caracteres.";
            header("Location: " . BASE_URL . "/reset-password");
            exit;
        }

        $userModel = new UserModel();
        if ($userModel->resetPasswordByToken($username, $token, $newPassword)) {
            $_SESSION['flash_success'] = "Senha redefinida com sucesso! Faça login com a nova senha.";
            header("Location: " . BASE_URL . "/login");
        } else {
            $_SESSION['flash_error'] = "Token inválido ou expirado. Solicite um novo.";
            header("Location: " . BASE_URL . "/reset-password");
        }
        exit;
    }
    /**
     * Processa o logout do usuário
     */
    public function logout() {
        // Log de auditoria (antes de destruir a sessão)
        if (isset($_SESSION['user_id'])) {
            $this->logAction($_SESSION['user_id'], 'Logout realizado');
        }
        
        session_destroy();
        header("Location: " . BASE_URL . "/login");
        exit;
    }

    /**
     * Processa a alteração de senha do usuário logado
     */
    public function changePassword($post) {
        // 1. Validação CSRF
        if (!Security::verifyCsrfToken($post['csrf_token'] ?? '')) {
            $_SESSION['flash_error'] = "Erro de segurança: Token CSRF inválido. Recarregue a página.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        // 2. Verifica se o usuário está logado
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $currentPassword = $post['current_password'] ?? '';
        $newPassword = $post['new_password'] ?? '';
        $confirmPassword = $post['confirm_password'] ?? '';

        // 3. Validações de entrada
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['flash_error'] = "Todos os campos são obrigatórios.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        if (strlen($newPassword) < 6) {
            $_SESSION['flash_error'] = "A nova senha deve ter no mínimo 6 caracteres.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['flash_error'] = "A nova senha e a confirmação não coincidem.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        if ($currentPassword === $newPassword) {
            $_SESSION['flash_error'] = "A nova senha deve ser diferente da senha atual.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        // 4. Verifica se a senha atual está correta
        $userModel = new UserModel();
        $currentHash = $userModel->getPasswordHashById($userId);

        if (!$currentHash || !password_verify($currentPassword, $currentHash)) {
            $_SESSION['flash_error'] = "Senha atual incorreta.";
            header("Location: " . BASE_URL . "/change-password");
            exit;
        }

        // 5. Atualiza a senha
        if ($userModel->updatePassword($userId, $newPassword)) {
            // Log de auditoria
            $this->logAction($userId, 'Senha alterada com sucesso');
            
            $_SESSION['flash_success'] = "Senha alterada com sucesso! Use a nova senha no próximo login.";
        } else {
            $_SESSION['flash_error'] = "Erro ao alterar a senha. Tente novamente.";
        }

        header("Location: " . BASE_URL . "/change-password");
        exit;
    }

    /**
     * Registra ações do usuário para auditoria
     */
    private function logAction($userId, $action) {
        try {
            require_once __DIR__ . '/../../config/config.php';
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (:user_id, :action, :ip)");
            $stmt->execute([
                'user_id' => $userId,
                'action' => $action,
                'ip' => $ip
            ]);
        } catch (PDOException $e) {
            // Em produção, logar em arquivo ao invés de exibir erro
            error_log("Erro ao registrar log de auditoria: " . $e->getMessage());
        }
    }
}