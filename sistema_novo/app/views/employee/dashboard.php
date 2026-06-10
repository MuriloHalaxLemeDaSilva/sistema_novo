<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minha Área - RH System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <h2>👤 Minha Área</h2><br>
            <nav>
                <a href="<?= BASE_URL ?>/employee/dashboard" class="btn btn-primary" style="display:block; margin-bottom:10px; text-align:center; text-decoration:none;">Resumo</a>
                <a href="<?= BASE_URL ?>/employee/profile" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Meus Dados</a>
                <a href="<?= BASE_URL ?>/employee/time-clock" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Registro de Ponto</a>
                <a href="<?= BASE_URL ?>/employee/payroll" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Holerites</a>
                <a href="<?= BASE_URL ?>/logout" style="display:block; padding:10px; color:var(--danger); text-decoration:none; margin-top:30px;">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <h1 style="margin-bottom:20px;">Olá, <?= htmlspecialchars($profile['name']) ?>!</h1>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div class="card">
                    <h3>Cargo</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: var(--accent-color);"><?= htmlspecialchars($profile['role_title']) ?></p>
                </div>
                <div class="card">
                    <h3>Salário Base</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: var(--success);">R$ <?= number_format($profile['base_salary'], 2, ',', '.') ?></p>
                </div>
                <div class="card">
                    <h3>Ponto de Hoje</h3>
                    <p style="font-size: 1.2rem; margin-top:10px;">
                        <?php if ($todayRecord): ?>
                            Entrada: <?= $todayRecord['time_in'] ?><br>
                            <?php if ($todayRecord['time_out']): ?>
                                <span style="color:var(--success)">Jornada encerrada (<?= $todayRecord['total_hours'] ?>h)</span>
                            <?php else: ?>
                                <span style="color:var(--accent-color)">Em andamento</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:var(--text-secondary)">Nenhum registro hoje</span>
                        <?php endif; ?>
                    </p>
                    <a href="<?= BASE_URL ?>/employee/time-clock" class="btn btn-primary" style="margin-top:15px; display:inline-block; text-decoration:none;">Registrar Ponto</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>