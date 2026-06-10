<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Gestão</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .login-wrapper { display: flex; justify-content: center; align-items: center; height: 100vh; background-color: var(--bg-primary); }
        .login-box { background: var(--bg-secondary); padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .login-box h2 { text-align: center; margin-bottom: 25px; color: var(--text-primary); }
        .alert { padding: 12px; background: #fee2e2; color: #b91c1c; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #fecaca; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <h2>🏢 RH System</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/auth/login" method="POST">
                <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label for="username" style="display:block; margin-bottom:5px; color:var(--text-primary);">Usuário</label>
                    <input type="text" id="username" name="username" class="form-control" required autocomplete="username">
                </div>
                
                <div class="form-group">
                    <label for="password" style="display:block; margin-bottom:5px; color:var(--text-primary);">Senha</label>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Entrar no Sistema</button>
                <!-- ... (mantenha o início do arquivo igual) ... -->
                
                <div style="text-align: center; margin-top: 15px;">
                    <a href="<?= BASE_URL ?>/forgot-password" style="color: var(--accent-color); text-decoration: none; font-size: 0.9rem;">
                        Esqueci minha senha
                    </a>
                </div>
<!-- ... (mantenha o restante do arquivo igual) ... -->
            </form>
            
            <p style="text-align: center; margin-top: 25px; font-size: 0.85rem; color: var(--text-secondary);">
                <strong>Credenciais de Teste:</strong><br>
                Usuário: <code>admin</code> | Senha: <code>Admin@123</code>
            </p>
        </div
    </div>
</body>
</html>