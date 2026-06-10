<?php 
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/Security.php';

// Redireciona se não estiver logado
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha - Sistema de Gestão</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .password-wrapper { display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; background-color: var(--bg-primary); }
        .password-box { background: var(--bg-secondary); padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .password-box h2 { margin-bottom: 25px; color: var(--text-primary); }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .password-requirements { background: var(--bg-primary); padding: 15px; border-radius: 6px; margin-top: 15px; font-size: 0.85rem; color: var(--text-secondary); }
        .password-requirements ul { margin-left: 20px; margin-top: 8px; }
        .back-link { display: inline-block; margin-top: 20px; color: var(--accent-color); text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="password-wrapper">
        <div class="password-box">
            <h2>🔐 Alterar Senha</h2>
            
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-error">
                    <?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/auth/change-password" method="POST">
                <input type="hidden" name="csrf_token" value="<?= Security::generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label for="current_password" style="display:block; margin-bottom:5px; color:var(--text-primary);">
                        Senha Atual
                    </label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required autocomplete="current-password">
                </div>
                
                <div class="form-group">
                    <label for="new_password" style="display:block; margin-bottom:5px; color:var(--text-primary);">
                        Nova Senha
                    </label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6" autocomplete="new-password">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" style="display:block; margin-bottom:5px; color:var(--text-primary);">
                        Confirmar Nova Senha
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6" autocomplete="new-password">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    Alterar Senha
                </button>
            </form>

            <div class="password-requirements">
                <strong>Requisitos da senha:</strong>
                <ul>
                    <li>Mínimo de 6 caracteres</li>
                    <li>Não pode ser igual à senha atual</li>
                    <li>A confirmação deve ser idêntica à nova senha</li>
                </ul>
            </div>
            
            <a href="<?= BASE_URL ?>/dashboard" class="back-link">← Voltar ao Dashboard</a>
        </div>
    </div>
</body>
</html>