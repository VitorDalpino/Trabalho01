<?php
/**
 * Salva dados do vestibular via AJAX
 */
require_once '../config/session.php';

// Verifica se está logado
if (!verificarLogin()) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autenticado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erro' => 'Método não permitido']);
    exit();
}

$usuario = obterUsuarioLogado();
$etapa = $_POST['etapa'] ?? '';

if (!in_array($etapa, ['1', '2', '3'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Etapa inválida']);
    exit();
}

$arquivo = '../data/vestibular.json';

// Carrega dados existentes ou cria array vazio
$dados = [];
if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    $dados = json_decode($conteudo, true) ?: [];
}

// Inicializa dados do usuário se não existirem
if (!isset($dados[$usuario['id']])) {
    $dados[$usuario['id']] = [
        'etapa1' => [],
        'etapa2' => [],
        'etapa3' => []
    ];
}

// Processa dados baseado na etapa
switch ($etapa) {
    case '1':
        $dados[$usuario['id']]['etapa1'] = [
            'nome' => $_POST['nome'] ?? '',
            'cpf' => $_POST['cpf'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefone' => $_POST['telefone'] ?? '',
            'data_nascimento' => $_POST['data_nascimento'] ?? '',
            'rg' => $_POST['rg'] ?? '',
            'estado_civil' => $_POST['estado_civil'] ?? '',
            'sexo' => $_POST['sexo'] ?? ''
        ];
        break;
        
    case '2':
        $dados[$usuario['id']]['etapa2'] = [
            'cep' => $_POST['cep'] ?? '',
            'endereco' => $_POST['endereco'] ?? '',
            'numero' => $_POST['numero'] ?? '',
            'complemento' => $_POST['complemento'] ?? '',
            'bairro' => $_POST['bairro'] ?? '',
            'cidade' => $_POST['cidade'] ?? '',
            'estado' => $_POST['estado'] ?? '',
            'pais' => $_POST['pais'] ?? ''
        ];
        break;
        
    case '3':
        $dados[$usuario['id']]['etapa3'] = [
            'curso1' => $_POST['curso1'] ?? '',
            'curso2' => $_POST['curso2'] ?? '',
            'curso3' => $_POST['curso3'] ?? '',
            'periodo' => $_POST['periodo'] ?? '',
            'modalidade' => $_POST['modalidade'] ?? '',
            'observacoes' => $_POST['observacoes'] ?? ''
        ];
        break;
}

// Adiciona timestamp da última atualização
$dados[$usuario['id']]['ultima_atualizacao'] = date('Y-m-d H:i:s');

// Salva no arquivo
$sucesso = file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT));

if ($sucesso !== false) {
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Dados salvos com sucesso'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'erro' => 'Erro ao salvar dados',
        'sucesso' => false
    ]);
}
?>