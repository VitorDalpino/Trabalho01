<?php
/**
 * Utilitários para gerenciamento de sessão
 */

// Inicia sessão se não estiver ativa
function iniciarSessao() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Verifica se o usuário está logado
function verificarLogin() {
    iniciarSessao();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Redireciona para login se não estiver autenticado
function requererLogin() {
    if (!verificarLogin()) {
        header('Location: index.php');
        exit();
    }
}

// Obter dados do usuário logado
function obterUsuarioLogado() {
    iniciarSessao();
    if (verificarLogin()) {
        return [
            'id' => $_SESSION['user_id'],
            'usuario' => $_SESSION['usuario'] ?? '',
            'nome' => $_SESSION['nome'] ?? '',
            'email' => $_SESSION['email'] ?? ''
        ];
    }
    return false;
}

// Fazer logout
function fazerLogout() {
    iniciarSessao();
    session_destroy();
}
?>