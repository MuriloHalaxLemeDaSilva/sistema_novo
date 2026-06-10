<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .login-wrapper { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: var(--bg-primary); }
        .login-box { background: var(--bg-secondary); padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .token-display { background: #f3f4f6; padding: 15px; border-radius: 6px; font-family: monospace; word-break: break-all; margin: 15px 0; border: 1px dashed #9ca3af; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <h2 style="text-align: center; margin-bottom: 25px; color: var(--text-primary);">🔑 Recuperar Senha</h2>
            
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                    <?php if (isset($_SESSION['reset_token_display'])): ?>
                        <p style="margin-top: 10px;"><strong>Seu Token de Recuperação (Simulação de E-mail):</strong></p>
                        <div class="token-display"><?= $_SESSION['reset_token_display']; unset($_SESSION['reset_token_display']); ?></div>
                        <a href="<?= BASE_URL ?>/reset-password" class="btn btn-primary" style="display:block; text-align:center; text-decoration:none; margin-top:10px;">Usar este Token</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/auth/forgot-password" method="POST">
                <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:5px; color:var(--text-primary);">Nome de Usuário</label>
                    <input type="text" name="username" class="form-control" required placeholder="Digite seu usuário">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Gerar Token de Recuperação</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="<?= BASE_URL ?>/login" style="color: var(--accent-color); text-decoration: none;">← Voltar ao Login</a>
            </p>
        </div>
    </div>
</body>
</html>