<?php
require_once __DIR__ . '/../../config/config.php';

class UserModel {
    private $pdo;
    /**
     * Atualiza a senha do usuário
     * @param int $userId ID do usuário
     * @param string $newPassword Nova senha em texto plano
     * @return bool
     */
    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        
        $stmt = $this->pdo->prepare("UPDATE users SET password_hash = :password_hash WHERE id = :id");
        return $stmt->execute([
            'password_hash' => $hashedPassword,
            'id' => $userId
        ]);
    }
    /**
     * Gera um token de recuperação de senha
     */
    public function generateResetToken($username) {
        $token = bin2hex(random_bytes(32)); // Token seguro de 64 caracteres
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour')); // Válido por 1 hora
        
        $stmt = $this->pdo->prepare("UPDATE users SET reset_token = :token, reset_token_expires = :expires WHERE username = :username");
        $stmt->execute([
            'token' => $token,
            'expires' => $expires,
            'username' => $username
        ]);
        
        return $stmt->rowCount() > 0 ? $token : null;
    }

    /**
     * Redefine a senha usando o token
     */
    public function resetPasswordByToken($username, $token, $newPassword) {
        // 1. Busca usuário com token válido e não expirado
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = :username AND reset_token = :token AND reset_token_expires > NOW()");
        $stmt->execute(['username' => $username, 'token' => $token]);
        $user = $stmt->fetch();

        if (!$user) {
            return false; // Token inválido ou expirado
        }

        // 2. Atualiza a senha e limpa o token
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $updateStmt = $this->pdo->prepare("UPDATE users SET password_hash = :password_hash, reset_token = NULL, reset_token_expires = NULL WHERE id = :id");
        return $updateStmt->execute([
            'password_hash' => $hashedPassword,
            'id' => $user['id']
        ]);
    }
    /**
     * Busca o hash da senha pelo ID do usuário
     * @param int $userId
     * @return string|null
     */
    public function getPasswordHashById($userId) {
        $stmt = $this->pdo->prepare("SELECT password_hash FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch();
        return $result ? $result['password_hash'] : null;
    }
    public function __construct() {
        try {
            $this->pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erro de conexão com o banco de dados: " . $e->getMessage());
        }
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }
}