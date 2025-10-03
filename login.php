<?php
/**
 * Processamento de Login
 */
require_once 'config/database.php';
require_once 'config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

// Autentica o usuário
$userData = autenticarUsuario($usuario, $senha);

if ($userData) {
    // Login bem-sucedido
    iniciarSessao();
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['usuario'] = $userData['usuario'];
    $_SESSION['nome'] = $userData['nome'];
    $_SESSION['email'] = $userData['email'];
    
    header('Location: produtos.php');
    exit();
} else {
    // Login falhou
    header('Location: index.php?erro=credenciais');
    exit();
}
?>