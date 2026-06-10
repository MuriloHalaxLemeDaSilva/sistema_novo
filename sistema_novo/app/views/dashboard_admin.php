<?php 
// O $stats já vem do DashboardController
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão de Funcionários</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>🏢 RH System</h2>
            <br>
            <nav>
                <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary" style="display:block; margin-bottom:10px; text-align:center; text-decoration:none;">Dashboard</a>
                <a href="<?= BASE_URL ?>/employees" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Funcionários</a>
                <a href="<?= BASE_URL ?>/payroll" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Folha de Pagamento</a>
                <a href="<?= BASE_URL ?>/change-password" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">🔐 Alterar Senha</a>
                <a href="<?= BASE_URL ?>/logout" style="display:block; padding:10px; color:var(--danger); text-decoration:none; margin-top:20px;">Sair</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
                <h1>Dashboard Administrativo</h1>
                <button id="theme-toggle" class="btn">🌙 Alternar Tema</button>
            </div>

            <!-- Cards de Métricas DINÂMICOS -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card">
                    <h3>Total Funcionários</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: var(--accent-color);"><?= number_format($stats['total_employees']) ?></p>
                </div>
                <div class="card">
                    <h3>Ativos</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: var(--success);"><?= number_format($stats['active_employees']) ?></p>
                </div>
                <div class="card">
                    <h3>Inativos</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: var(--text-secondary);"><?= number_format($stats['inactive_employees']) ?></p>
                </div>
                <div class="card">
                    <h3>Férias Pendentes</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: var(--danger);"><?= number_format($stats['pending_vacations']) ?></p>
                </div>
                <div class="card" style="grid-column: span 2;">
                    <h3>Custo Salarial Mensal (Base)</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: var(--success);">R$ <?= number_format($stats['monthly_payroll'], 2, ',', '.') ?></p>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="card">
                <div class="card-header">Custos Salariais por Mês (Exemplo Estático para Demonstração)</div>
                <canvas id="salaryChart" height="100"></canvas>
            </div>
        </main>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>