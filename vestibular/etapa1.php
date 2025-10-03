<?php
/**
 * Vestibular - Etapa 1: Dados Pessoais
 */
require_once '../config/session.php';
require_once '../config/database.php';

// Verifica se está logado
requererLogin();

$usuario = obterUsuarioLogado();

// Carrega dados salvos (se existirem)
$dadosSalvos = [];
$arquivo = '../data/vestibular.json';

if (file_exists($arquivo)) {
    $dados = json_decode(file_get_contents($arquivo), true) ?: [];
    $dadosSalvos = $dados[$usuario['id']]['etapa1'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vestibular - Etapa 1 - Sistema Acadêmico</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">Sistema Acadêmico</div>
            <nav>
                <ul>
                    <li><a href="../produtos.php">Produtos</a></li>
                    <li><a href="etapa1.php">Vestibular</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Olá, <?php echo htmlspecialchars($usuario['nome']); ?>!</span>
                <a href="../logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="vestibular-container">
            <h1>Inscrição Vestibular - Etapa 1</h1>
            
            <div class="vestibular-progresso">
                <div class="vestibular-etapa ativa">
                    <strong>1. Dados Pessoais</strong>
                </div>
                <div class="vestibular-etapa">
                    2. Endereço
                </div>
                <div class="vestibular-etapa">
                    3. Cursos
                </div>
            </div>

            <form id="form-etapa1" class="vestibular-form">
                <h2>Dados Pessoais</h2>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nome">Nome Completo:</label>
                            <input type="text" id="nome" name="nome" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['nome'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="cpf">CPF:</label>
                            <input type="text" id="cpf" name="cpf" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['cpf'] ?? ''); ?>" 
                                   placeholder="000.000.000-00" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="email">E-mail:</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['email'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="telefone">Telefone:</label>
                            <input type="tel" id="telefone" name="telefone" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['telefone'] ?? ''); ?>" 
                                   placeholder="(11) 99999-9999" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="data_nascimento">Data de Nascimento:</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['data_nascimento'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="rg">RG:</label>
                            <input type="text" id="rg" name="rg" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['rg'] ?? ''); ?>" 
                                   placeholder="00.000.000-0" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="estado_civil">Estado Civil:</label>
                            <select id="estado_civil" name="estado_civil" required>
                                <option value="">Selecione...</option>
                                <option value="solteiro" <?php echo ($dadosSalvos['estado_civil'] ?? '') === 'solteiro' ? 'selected' : ''; ?>>Solteiro(a)</option>
                                <option value="casado" <?php echo ($dadosSalvos['estado_civil'] ?? '') === 'casado' ? 'selected' : ''; ?>>Casado(a)</option>
                                <option value="divorciado" <?php echo ($dadosSalvos['estado_civil'] ?? '') === 'divorciado' ? 'selected' : ''; ?>>Divorciado(a)</option>
                                <option value="viuvo" <?php echo ($dadosSalvos['estado_civil'] ?? '') === 'viuvo' ? 'selected' : ''; ?>>Viúvo(a)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="sexo">Sexo:</label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Selecione...</option>
                                <option value="masculino" <?php echo ($dadosSalvos['sexo'] ?? '') === 'masculino' ? 'selected' : ''; ?>>Masculino</option>
                                <option value="feminino" <?php echo ($dadosSalvos['sexo'] ?? '') === 'feminino' ? 'selected' : ''; ?>>Feminino</option>
                                <option value="outro" <?php echo ($dadosSalvos['sexo'] ?? '') === 'outro' ? 'selected' : ''; ?>>Outro</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>

            <div class="vestibular-navegacao">
                <a href="../produtos.php" class="btn-secundario">← Voltar</a>
                <button id="btn-proximo" class="btn-primario">Próximo →</button>
            </div>
        </div>
    </div>

    <script>
        // Auto-salvar dados a cada mudança
        document.getElementById('form-etapa1').addEventListener('input', salvarDados);
        document.getElementById('form-etapa1').addEventListener('change', salvarDados);

        // Botão próximo
        document.getElementById('btn-proximo').addEventListener('click', function() {
            const form = document.getElementById('form-etapa1');
            if (form.checkValidity()) {
                salvarDados(function() {
                    window.location.href = 'etapa2.php';
                });
            } else {
                form.reportValidity();
            }
        });

        function salvarDados(callback = null) {
            const form = document.getElementById('form-etapa1');
            const formData = new FormData(form);
            
            // Adiciona informação da etapa
            formData.append('etapa', '1');
            
            fetch('salvar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.sucesso && callback) {
                    callback();
                }
            })
            .catch(error => console.error('Erro:', error));
        }

        // Máscaras para os campos
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        });

        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = value;
        });

        document.getElementById('rg').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{2})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1})$/, '$1-$2');
            e.target.value = value;
        });
    </script>
</body>
</html>