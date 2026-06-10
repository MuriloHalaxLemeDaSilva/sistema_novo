<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Funcionários - RH System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background-color: var(--bg-primary); color: var(--text-secondary); font-weight: 600; }
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
        .badge-active { background: #d1fae5; color: #065f46; }
        .badge-inactive { background: #fee2e2; color: #b91c1c; }
        .actions { display: flex; gap: 8px; }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; text-decoration: none; display: inline-block; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-bar input { flex: 1; }
    </style>
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <h2>🏢 RH System</h2><br>
            <nav>
                <a href="<?= BASE_URL ?>/dashboard" style="display:block; padding:10px; color:var(--text-primary); text-decoration:none;">Dashboard</a>
                <a href="<?= BASE_URL ?>/employees" class="btn btn-primary" style="display:block; margin-bottom:10px; text-align:center; text-decoration:none;">Funcionários</a>
                <a href="<?= BASE_URL ?>/logout" style="display:block; padding:10px; color:var(--danger); text-decoration:none; margin-top:20px;">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h1>Gerenciar Funcionários</h1>
                <a href="<?= BASE_URL ?>/employees/create" class="btn btn-primary">+ Novo Funcionário</a>
            </div>

            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert" style="background:#d1fae5; color:#065f46; padding:12px; border-radius:6px; margin-bottom:15px;">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <form method="GET" action="<?= BASE_URL ?>/employees" class="search-bar">
                <input type="text" name="search" class="form-control" placeholder="Buscar por nome, CPF ou cargo..." value="<?= $_GET['search'] ?? '' ?>">
                <button type="submit" class="btn btn-primary">Pesquisar</button>
            </form>

            <div class="card table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>Cargo</th>
                            <th>CPF</th>
                            <th>Salário</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td>
                                <?php if ($emp['photo_path']): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= $emp['photo_path'] ?>" width="40" height="40" style="border-radius:50%; object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:40px; height:40px; background:var(--border-color); border-radius:50%; display:flex; align-items:center; justify-content:center;">👤</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($emp['name']) ?></td>
                            <td><?= htmlspecialchars($emp['role_title']) ?></td>
                            <td><?= htmlspecialchars($emp['cpf']) ?></td>
                            <td>R$ <?= number_format($emp['base_salary'], 2, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $emp['status'] === 'active' ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $emp['status'] === 'active' ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="<?= BASE_URL ?>/employees/edit?id=<?= $emp['id'] ?>" class="btn btn-sm" style="background:var(--accent-color); color:white;">Editar</a>
                                <form method="POST" action="<?= BASE_URL ?>/employees/delete" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja inativar este funcionário?');">
                                    <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                                    <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                                    <button type="submit" class="btn btn-sm" style="background:var(--danger); color:white; border:none; cursor:pointer;">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($employees)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:20px;">Nenhum funcionário encontrado.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>