<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .login-wrapper { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: var(--bg-primary); }
        .login-box { background: var(--bg-secondary); padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <h2 style="text-align: center; margin-bottom: 25px; color: var(--text-primary);">🔒 Redefinir Senha</h2>
            
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/auth/reset-password" method="POST">
                <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:5px; color:var(--text-primary);">Nome de Usuário</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label style="display:block; margin-bottom:5px; color:var(--text-primary);">Token de Recuperação</label>
                    <input type="text" name="token" class="form-control" required placeholder="Cole o token recebido">
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:5px; color:var(--text-primary);">Nova Senha</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:5px; color:var(--text-primary);">Confirmar Nova Senha</label>
                    <input type="password" name="confirm_password" class="form-control" required minlength="6">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Redefinir Senha</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="<?= BASE_URL ?>/login" style="color: var(--accent-color); text-decoration: none;">← Voltar ao Login</a>
            </p>
        </div>
    </div>
</body>
</html>