<?php
require_once __DIR__ . '/../../config/config.php';

class EmployeeModel {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function getAll($search = '') {
        $sql = "SELECT e.*, u.username FROM employees e 
                LEFT JOIN users u ON e.user_id = u.id";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE e.name LIKE :search OR e.cpf LIKE :search OR e.role_title LIKE :search";
            $params[':search'] = "%$search%";
        }

        $sql .= " ORDER BY e.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT e.*, u.username FROM employees e LEFT JOIN users u ON e.user_id = u.id WHERE e.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data, $photoPath = null) {
        try {
            $this->pdo->beginTransaction();

            // 1. Criar usuário
            $hash = password_hash($data['password'], PASSWORD_BCRYPT);
            $stmtUser = $this->pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (:username, :password, 'employee')");
            $stmtUser->execute(['username' => $data['username'], 'password' => $hash]);
            $userId = $this->pdo->lastInsertId();

            // 2. Criar funcionário
            $sql = "INSERT INTO employees (user_id, name, cpf, email, role_title, base_salary, phone, address, hire_date, status, photo_path) 
                    VALUES (:user_id, :name, :cpf, :email, :role_title, :base_salary, :phone, :address, :hire_date, :status, :photo_path)";
            
            $stmtEmp = $this->pdo->prepare($sql);
            $result = $stmtEmp->execute([
                'user_id' => $userId,
                'name' => $data['name'],
                'cpf' => $data['cpf'],
                'email' => $data['email'],
                'role_title' => $data['role_title'],
                'base_salary' => str_replace(',', '.', $data['base_salary']),
                'phone' => $data['phone'],
                'address' => $data['address'],
                'hire_date' => $data['hire_date'],
                'status' => $data['status'],
                'photo_path' => $photoPath
            ]);

            $this->pdo->commit();
            return $result;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            // Verifica se é erro de duplicidade (CPF, Email ou Username)
            if ($e->getCode() == 23000) {
                return "duplicate";
            }
            throw $e;
        }
    }

    public function update($id, $data, $photoPath = null) {
        try {
            $this->pdo->beginTransaction();

            // Atualizar senha apenas se fornecida
            if (!empty($data['password'])) {
                $hash = password_hash($data['password'], PASSWORD_BCRYPT);
                $stmtUser = $this->pdo->prepare("UPDATE users SET username = :username, password_hash = :password WHERE id = (SELECT user_id FROM employees WHERE id = :id)");
                $stmtUser->execute(['username' => $data['username'], 'password' => $hash, 'id' => $id]);
            } else {
                $stmtUser = $this->pdo->prepare("UPDATE users SET username = :username WHERE id = (SELECT user_id FROM employees WHERE id = :id)");
                $stmtUser->execute(['username' => $data['username'], 'id' => $id]);
            }

            $sql = "UPDATE employees SET name = :name, cpf = :cpf, email = :email, role_title = :role_title, 
                    base_salary = :base_salary, phone = :phone, address = :address, hire_date = :hire_date, status = :status";
            
            $params = [
                'name' => $data['name'], 'cpf' => $data['cpf'], 'email' => $data['email'],
                'role_title' => $data['role_title'], 'base_salary' => str_replace(',', '.', $data['base_salary']),
                'phone' => $data['phone'], 'address' => $data['address'], 'hire_date' => $data['hire_date'],
                'status' => $data['status'], 'id' => $id
            ];

            if ($photoPath !== null) {
                $sql .= ", photo_path = :photo_path";
                $params['photo_path'] = $photoPath;
            }

            $sql .= " WHERE id = :id";
            $stmtEmp = $this->pdo->prepare($sql);
            $result = $stmtEmp->execute($params);

            $this->pdo->commit();
            return $result;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            if ($e->getCode() == 23000) return "duplicate";
            throw $e;
        }
    }

    public function delete($id) {
        // Soft delete: altera status para inativo em vez de apagar do banco
        $stmt = $this->pdo->prepare("UPDATE employees SET status = 'inactive' WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}