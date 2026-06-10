<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ponto - RH System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .clock-btn { width: 100%; padding: 20px; font-size: 1.2rem; font-weight: bold; border-radius: 8px; border: none; cursor: pointer; margin-bottom: 10px; transition: 0.2s; }
        .btn-in { background: var(--success); color: white; }
        .btn-lunch { background: #f59e0b; color: white; }
        .btn-out { background: var(--danger); color: white; }
        .btn-disabled { background: var(--border-color); color: var(--text-secondary); cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <h2>👤 Minha Área</h2><br>
            <nav>
                <a href="<?= BASE_URL ?>/employee/dashboard" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">← Voltar ao Resumo</a>
            </nav>
        </aside>

        <main class="main-content">
            <h1 style="margin-bottom:20px;">Registro de Ponto</h1>
            
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert" style="background:#d1fae5; color:#065f46; padding:12px; border-radius:6px; margin-bottom:15px;">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <div class="card" style="text-align: center; max-width: 500px; margin: 0 auto;">
                <h2 style="margin-bottom: 20px;">Data: <?= date('d/m/Y') ?></h2>
                <h3 style="margin-bottom: 30px; color: var(--text-secondary);">
                    <?= $todayRecord ? 'Status: Em andamento' : 'Status: Não iniciado' ?>
                </h3>

                <form action="<?= BASE_URL ?>/employee/time-clock/action" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">

                    <?php if (!$todayRecord): ?>
                        <button type="submit" name="action" value="time_in" class="clock-btn btn-in">🟢 REGISTRAR ENTRADA</button>
                    <?php elseif ($todayRecord['time_in'] && !$todayRecord['lunch_start']): ?>
                        <button type="submit" name="action" value="lunch_start" class="clock-btn btn-lunch">🟡 INÍCIO DO ALMOÇO</button>
                    <?php elseif ($todayRecord['lunch_start'] && !$todayRecord['lunch_end']): ?>
                        <button type="submit" name="action" value="lunch_end" class="clock-btn btn-lunch">🟡 RETORNO DO ALMOÇO</button>
                    <?php elseif ($todayRecord['time_in'] && (!$todayRecord['lunch_start'] || $todayRecord['lunch_end']) && !$todayRecord['time_out']): ?>
                        <button type="submit" name="action" value="time_out" class="clock-btn btn-out">🔴 REGISTRAR SAÍDA</button>
                    <?php else: ?>
                        <button class="clock-btn btn-disabled" disabled>✅ JORNADA ENCERRADA</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card" style="margin-top: 30px;">
                <h3 style="margin-bottom: 15px;">Histórico dos Últimos 30 Dias</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-primary);">
                            <th style="padding: 10px; text-align: left;">Data</th>
                            <th style="padding: 10px; text-align: left;">Entrada</th>
                            <th style="padding: 10px; text-align: left;">Almoço</th>
                            <th style="padding: 10px; text-align: left;">Saída</th>
                            <th style="padding: 10px; text-align: left;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $reg): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px;"><?= date('d/m/Y', strtotime($reg['record_date'])) ?></td>
                            <td style="padding: 10px;"><?= $reg['time_in'] ?: '-' ?></td>
                            <td style="padding: 10px;"><?= ($reg['lunch_start'] && $reg['lunch_end']) ? $reg['lunch_start'].' - '.$reg['lunch_end'] : '-' ?></td>
                            <td style="padding: 10px;"><?= $reg['time_out'] ?: '-' ?></td>
                            <td style="padding: 10px; font-weight: bold;"><?= $reg['total_hours'] > 0 ? $reg['total_hours'].'h' : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>