<?php
/**
 * Página inicial - Sistema de Login
 */
require_once 'config/session.php';

// Se já estiver logado, redireciona para produtos
if (verificarLogin()) {
    header('Location: produtos.php');
    exit();
}

$erro = '';
if (isset($_GET['erro'])) {
    switch ($_GET['erro']) {
        case 'credenciais':
            $erro = 'Usuário ou senha incorretos.';
            break;
        case 'logout':
            $erro = ''; // Não é erro, apenas logout
            break;
        default:
            $erro = 'Erro desconhecido.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Acadêmico - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <form class="login-form" action="login.php" method="POST">
            <h2>Sistema Acadêmico</h2>
            
            <?php if ($erro): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit" class="btn">Entrar</button>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 5px; font-size: 0.9rem;">
                <h4 style="margin-bottom: 0.5rem;">Usuários de Teste:</h4>
                <p><strong>Admin:</strong> usuario: admin | senha: admin123</p>
                <p><strong>Usuário:</strong> usuario: user1 | senha: senha123</p>
            </div>
        </form>
    </div>
</body>
</html>