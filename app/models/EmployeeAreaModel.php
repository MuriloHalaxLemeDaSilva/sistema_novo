<?php
require_once __DIR__ . '/../../config/config.php';

class EmployeeAreaModel {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    // Busca o ID do funcionário baseado no ID do usuário logado
    public function getEmployeeId($userId) {
        $stmt = $this->pdo->prepare("SELECT id FROM employees WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    }

    public function getProfile($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM employees WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch();
    }

    public function updateProfile($userId, $data) {
        // ATENÇÃO: Atualiza APENAS telefone, email e endereço. Protegido por user_id.
        $sql = "UPDATE employees SET phone = :phone, email = :email, address = :address WHERE user_id = :user_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'user_id' => $userId
        ]);
    }

    public function getTodayTimeRecord($employeeId) {
        $stmt = $this->pdo->prepare("SELECT * FROM time_records WHERE employee_id = :employee_id AND record_date = CURDATE()");
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetch();
    }

    public function registerTime($employeeId, $type) {
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $record = $this->getTodayTimeRecord($employeeId);

        if (!$record) {
            if ($type !== 'time_in') return "invalid_action"; // Deve começar com entrada
            $stmt = $this->pdo->prepare("INSERT INTO time_records (employee_id, record_date, time_in) VALUES (:emp, :date, :time)");
            return $stmt->execute(['emp' => $employeeId, 'date' => $today, 'time' => $now]);
        }

        if ($record['time_in'] && !$record['lunch_start'] && $type === 'lunch_start') {
            $stmt = $this->pdo->prepare("UPDATE time_records SET lunch_start = :time WHERE id = :id");
            return $stmt->execute(['time' => $now, 'id' => $record['id']]);
        }

        if ($record['lunch_start'] && !$record['lunch_end'] && $type === 'lunch_end') {
            $stmt = $this->pdo->prepare("UPDATE time_records SET lunch_end = :time WHERE id = :id");
            return $stmt->execute(['time' => $now, 'id' => $record['id']]);
        }

        if ($record['time_in'] && (!$record['lunch_start'] || $record['lunch_end']) && !$record['time_out'] && $type === 'time_out') {
            // Calcular horas totais antes de salvar
            $totalHours = $this->calculateTotalHours($record['time_in'], $now, $record['lunch_start'], $record['lunch_end']);
            $stmt = $this->pdo->prepare("UPDATE time_records SET time_out = :time_out, total_hours = :total WHERE id = :id");
            return $stmt->execute(['time_out' => $now, 'total' => $totalHours, 'id' => $record['id']]);
        }

        return "invalid_action";
    }

    private function calculateTotalHours($in, $out, $lunchStart, $lunchEnd) {
        $start = strtotime($in);
        $end = strtotime($out);
        $totalSeconds = $end - $start;

        if ($lunchStart && $lunchEnd) {
            $lunchSeconds = strtotime($lunchEnd) - strtotime($lunchStart);
            $totalSeconds -= $lunchSeconds;
        }

        return round($totalSeconds / 3600, 2); // Retorna em horas decimais (ex: 8.50)
    }

    public function getTimeHistory($employeeId) {
        $stmt = $this->pdo->prepare("SELECT * FROM time_records WHERE employee_id = :employee_id ORDER BY record_date DESC LIMIT 30");
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetchAll();
    }

    public function getPayrollHistory($employeeId) {
        $stmt = $this->pdo->prepare("SELECT * FROM payroll WHERE employee_id = :employee_id ORDER BY reference_month DESC");
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetchAll();
    }
}