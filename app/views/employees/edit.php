<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Funcionário - RH System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <h2>🏢 RH System</h2><br>
            <nav>
                <a href="<?= BASE_URL ?>/employees" class="btn btn-primary" style="display:block; margin-bottom:10px; text-align:center; text-decoration:none;">← Voltar à Lista</a>
            </nav>
        </aside>

        <main class="main-content">
            <h1 style="margin-bottom:20px;">Editar Funcionário: <?= htmlspecialchars($employee['name']) ?></h1>
            
            <div class="card">
                <form action="<?= BASE_URL ?>/employees/update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label>Nome Completo *</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($employee['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>CPF *</label>
                            <input type="text" name="cpf" id="cpf" class="form-control" value="<?= htmlspecialchars($employee['cpf']) ?>" required maxlength="14">
                        </div>
                        <div class="form-group">
                            <label>E-mail *</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($employee['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($employee['phone']) ?>" maxlength="15">
                        </div>
                        <div class="form-group">
                            <label>Cargo *</label>
                            <input type="text" name="role_title" class="form-control" value="<?= htmlspecialchars($employee['role_title']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Salário Base (R$) *</label>
                            <input type="text" name="base_salary" class="form-control" value="<?= number_format($employee['base_salary'], 2, ',', '.') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Data de Admissão *</label>
                            <input type="date" name="hire_date" class="form-control" value="<?= $employee['hire_date'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" <?= $employee['status'] === 'active' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:20px;">
                        <label>Endereço Completo</label>
                        <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($employee['address']) ?></textarea>
                    </div>

                    <hr style="border:0; border-top:1px solid var(--border-color); margin:20px 0;">
                    <h3 style="margin-bottom:15px;">Dados de Acesso (Deixe a senha em branco para manter a atual)</h3>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label>Usuário (Login) *</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($employee['username']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nova Senha (Opcional)</label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Digite apenas se quiser alterar">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alterar Foto do Funcionário</label>
                        <?php if ($employee['photo_path']): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= $employee['photo_path'] ?>" width="60" style="border-radius:50%; margin-bottom:10px; object-fit:cover;">
                        <?php endif; ?>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>

                    <div style="margin-top:20px; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                        <a href="<?= BASE_URL ?>/employees" class="btn" style="background:var(--border-color); color:var(--text-primary); text-decoration:none;">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Máscaras
        document.getElementById('cpf').addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '');
            v = v.replace(/(\d{3})(\d)/, '$1.$2');
            v = v.replace(/(\d{3})(\d)/, '$1.$2');
            v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = v;
        });
        document.getElementById('phone').addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '');
            v = v.replace(/^(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = v;
        });
    </script>
</body>
</html>