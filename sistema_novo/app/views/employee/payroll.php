<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Holerites - RH System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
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
            <h1 style="margin-bottom:20px;">Meus Holerites e Pagamentos</h1>
            
            <div class="card">
                <h3 style="margin-bottom:15px;">Resumo Salarial Atual</h3>
                <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:20px; margin-bottom:20px;">
                    <div><strong>Cargo:</strong> <?= htmlspecialchars($profile['role_title']) ?></div>
                    <div><strong>Salário Base:</strong> R$ <?= number_format($profile['base_salary'], 2, ',', '.') ?></div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:15px;">Histórico de Pagamentos</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-primary);">
                            <th style="padding: 12px; text-align: left;">Mês Referência</th>
                            <th style="padding: 12px; text-align: right;">Salário Base</th>
                            <th style="padding: 12px; text-align: right;">Horas Extras</th>
                            <th style="padding: 12px; text-align: right;">Descontos</th>
                            <th style="padding: 12px; text-align: right;">Valor Líquido</th>
                            <th style="padding: 12px; text-align: center;">Status</th>
                            <th style="padding: 12px; text-align: center;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr><td colspan="7" style="padding:20px; text-align:center;">Nenhum pagamento registrado ainda.</td></tr>
                        <?php else: ?>
                            <?php foreach ($history as $pay): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px;"><?= date('m/Y', strtotime($pay['reference_month'] . '-01')) ?></td>
                                <td style="padding: 12px; text-align: right;">R$ <?= number_format($pay['base_salary'], 2, ',', '.') ?></td>
                                <td style="padding: 12px; text-align: right; color: var(--success);">+ R$ <?= number_format($pay['overtime_amount'], 2, ',', '.') ?></td>
                                <td style="padding: 12px; text-align: right; color: var(--danger);">- R$ <?= number_format($pay['discounts'], 2, ',', '.') ?></td>
                                <td style="padding: 12px; text-align: right; font-weight: bold;">R$ <?= number_format($pay['net_value'], 2, ',', '.') ?></td>
                                <td style="padding: 12px; text-align: center;">
                                    <span style="padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; background: <?= $pay['status'] === 'paid' ? '#d1fae5' : '#fee2e2' ?>; color: <?= $pay['status'] === 'paid' ? '#065f46' : '#b91c1c' ?>;">
                                        <?= $pay['status'] === 'paid' ? 'Pago' : 'Pendente' ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; text-align: center;">
                                    <button class="btn btn-sm" style="background:var(--accent-color); color:white; border:none; cursor:pointer;" onclick="alert('Funcionalidade de impressão do holerite do mês <?= $pay['reference_month'] ?>')">🖨️ Imprimir</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>