<?php
/**
 * Configuração de dados do sistema
 * Simula um banco de dados com arrays PHP
 */

// Usuários cadastrados no sistema
$usuarios = [
    1 => [
        'id' => 1,
        'usuario' => 'admin',
        'senha' => 'admin123',
        'nome' => 'Administrador',
        'email' => 'admin@sistema.com'
    ],
    2 => [
        'id' => 2,
        'usuario' => 'user1',
        'senha' => 'senha123',
        'nome' => 'João Silva',
        'email' => 'joao@email.com'
    ]
];

// Produtos disponíveis no e-commerce
$produtos = [
    1 => [
        'id' => 1,
        'nome' => 'Notebook Dell Inspiron',
        'preco' => 2999.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Notebook',
        'descricao' => 'Notebook com Intel i5, 8GB RAM, 256GB SSD'
    ],
    2 => [
        'id' => 2,
        'nome' => 'Mouse Gamer RGB',
        'preco' => 129.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Mouse',
        'descricao' => 'Mouse gamer com iluminação RGB e 6 botões'
    ],
    3 => [
        'id' => 3,
        'nome' => 'Teclado Mecânico',
        'preco' => 299.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Teclado',
        'descricao' => 'Teclado mecânico com switches blue'
    ],
    4 => [
        'id' => 4,
        'nome' => 'Monitor 24" Full HD',
        'preco' => 899.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Monitor',
        'descricao' => 'Monitor LED 24 polegadas Full HD IPS'
    ],
    5 => [
        'id' => 5,
        'nome' => 'Webcam HD',
        'preco' => 199.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Webcam',
        'descricao' => 'Webcam Full HD com microfone integrado'
    ],
    6 => [
        'id' => 6,
        'nome' => 'Headset Gamer',
        'preco' => 249.99,
        'imagem' => 'https://via.placeholder.com/200x150?text=Headset',
        'descricao' => 'Headset gamer com som 7.1 surround'
    ]
];

// Cursos disponíveis para o vestibular
$cursos = [
    'Administração',
    'Ciência da Computação',
    'Direito',
    'Enfermagem',
    'Engenharia Civil',
    'Medicina',
    'Psicologia',
    'Sistemas de Informação'
];

// Função para autenticar usuário
function autenticarUsuario($usuario, $senha) {
    global $usuarios;
    
    foreach ($usuarios as $user) {
        if ($user['usuario'] === $usuario && $user['senha'] === $senha) {
            return $user;
        }
    }
    return false;
}

// Função para obter produto por ID
function obterProduto($id) {
    global $produtos;
    return isset($produtos[$id]) ? $produtos[$id] : false;
}

// Função para obter todos os produtos
function obterTodosProdutos() {
    global $produtos;
    return $produtos;
}

// Função para obter todos os cursos
function obterTodosCursos() {
    global $cursos;
    return $cursos;
}
?>