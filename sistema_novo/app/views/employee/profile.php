<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Dados - RH System</title>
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
            <h1 style="margin-bottom:20px;">Meus Dados Pessoais</h1>
            
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert" style="background:#d1fae5; color:#065f46; padding:12px; border-radius:6px; margin-bottom:15px;">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <h3 style="margin-bottom:15px; color:var(--text-secondary);">Informações Bloqueadas (Somente Leitura)</h3>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:20px; opacity: 0.7;">
                    <div><strong>Nome:</strong> <?= htmlspecialchars($profile['name']) ?></div>
                    <div><strong>CPF:</strong> <?= htmlspecialchars($profile['cpf']) ?></div>
                    <div><strong>Cargo:</strong> <?= htmlspecialchars($profile['role_title']) ?></div>
                    <div><strong>Admissão:</strong> <?= date('d/m/Y', strtotime($profile['hire_date'])) ?></div>
                </div>

                <hr style="border:0; border-top:1px solid var(--border-color); margin:20px 0;">
                
                <h3 style="margin-bottom:15px;">Informações para Contato (Editáveis)</h3>
                <form action="<?= BASE_URL ?>/employee/profile/update" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label>E-mail</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profile['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($profile['phone']) ?>" maxlength="15">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Endereço Completo</label>
                        <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($profile['address']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top:10px;">Salvar Alterações</button>
                </form>
            </div>
        </main>
    </div>
    <script>
        // Máscara simples de telefone
        document.getElementById('phone').addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '');
            v = v.replace(/^(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = v;
        });
    </script>
</body>
</html>