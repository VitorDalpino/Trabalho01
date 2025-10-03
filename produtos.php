<?php
/**
 * Página de Produtos - E-commerce
 */
require_once 'config/session.php';
require_once 'config/database.php';

// Verifica se está logado
requererLogin();

$usuario = obterUsuarioLogado();
$produtos = obterTodosProdutos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Sistema Acadêmico</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">Sistema Acadêmico</div>
            <nav>
                <ul>
                    <li><a href="produtos.php">Produtos</a></li>
                    <li><a href="vestibular/etapa1.php">Vestibular</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Olá, <?php echo htmlspecialchars($usuario['nome']); ?>!</span>
                <a href="logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h1>Catálogo de Produtos</h1>
        <div class="produtos-grid">
            <?php foreach ($produtos as $produto): ?>
                <div class="produto-card" 
                     data-id="<?php echo $produto['id']; ?>"
                     data-nome="<?php echo htmlspecialchars($produto['nome']); ?>"
                     data-preco="<?php echo $produto['preco']; ?>">
                    <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
                         alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                         class="produto-imagem">
                    <div class="produto-info">
                        <h3 class="produto-nome"><?php echo htmlspecialchars($produto['nome']); ?></h3>
                        <p class="produto-preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                        <p class="produto-descricao"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                        <button class="btn-adicionar">Adicionar ao Carrinho</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Botão do Carrinho -->
    <button id="btn-carrinho" class="btn-carrinho">
        🛒 Carrinho
        <span id="carrinho-contador" style="background: #dc3545; color: white; border-radius: 50%; padding: 0.2rem 0.5rem; font-size: 0.8rem; margin-left: 0.5rem; display: none;">0</span>
    </button>

    <!-- Sidebar do Carrinho -->
    <div id="carrinho-sidebar" class="carrinho-sidebar">
        <div class="carrinho-header">
            <h3>Meu Carrinho</h3>
            <button id="fechar-carrinho" class="fechar-carrinho">&times;</button>
        </div>
        <div class="carrinho-conteudo">
            <div id="carrinho-itens">
                <!-- Itens do carrinho serão inseridos aqui via JavaScript -->
            </div>
            <div class="carrinho-total">
                Total: <span id="carrinho-total-valor">R$ 0,00</span>
            </div>
        </div>
    </div>

    <script src="assets/js/carrinho.js"></script>
</body>
</html>