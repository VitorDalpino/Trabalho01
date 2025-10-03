<?php
/**
 * Vestibular - Etapa 2: Endereço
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
    $dadosSalvos = $dados[$usuario['id']]['etapa2'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vestibular - Etapa 2 - Sistema Acadêmico</title>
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
            <h1>Inscrição Vestibular - Etapa 2</h1>
            
            <div class="vestibular-progresso">
                <div class="vestibular-etapa concluida">
                    1. Dados Pessoais
                </div>
                <div class="vestibular-etapa ativa">
                    <strong>2. Endereço</strong>
                </div>
                <div class="vestibular-etapa">
                    3. Cursos
                </div>
            </div>

            <form id="form-etapa2" class="vestibular-form">
                <h2>Informações de Endereço</h2>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="cep">CEP:</label>
                            <input type="text" id="cep" name="cep" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['cep'] ?? ''); ?>" 
                                   placeholder="00000-000" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="numero">Número:</label>
                            <input type="text" id="numero" name="numero" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['numero'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="endereco">Endereço (Rua/Avenida):</label>
                    <input type="text" id="endereco" name="endereco" 
                           value="<?php echo htmlspecialchars($dadosSalvos['endereco'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="complemento">Complemento:</label>
                    <input type="text" id="complemento" name="complemento" 
                           value="<?php echo htmlspecialchars($dadosSalvos['complemento'] ?? ''); ?>" 
                           placeholder="Apartamento, bloco, etc. (opcional)">
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bairro">Bairro:</label>
                            <input type="text" id="bairro" name="bairro" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['bairro'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="cidade">Cidade:</label>
                            <input type="text" id="cidade" name="cidade" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['cidade'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado" required>
                                <option value="">Selecione o Estado...</option>
                                <option value="AC" <?php echo ($dadosSalvos['estado'] ?? '') === 'AC' ? 'selected' : ''; ?>>Acre</option>
                                <option value="AL" <?php echo ($dadosSalvos['estado'] ?? '') === 'AL' ? 'selected' : ''; ?>>Alagoas</option>
                                <option value="AP" <?php echo ($dadosSalvos['estado'] ?? '') === 'AP' ? 'selected' : ''; ?>>Amapá</option>
                                <option value="AM" <?php echo ($dadosSalvos['estado'] ?? '') === 'AM' ? 'selected' : ''; ?>>Amazonas</option>
                                <option value="BA" <?php echo ($dadosSalvos['estado'] ?? '') === 'BA' ? 'selected' : ''; ?>>Bahia</option>
                                <option value="CE" <?php echo ($dadosSalvos['estado'] ?? '') === 'CE' ? 'selected' : ''; ?>>Ceará</option>
                                <option value="DF" <?php echo ($dadosSalvos['estado'] ?? '') === 'DF' ? 'selected' : ''; ?>>Distrito Federal</option>
                                <option value="ES" <?php echo ($dadosSalvos['estado'] ?? '') === 'ES' ? 'selected' : ''; ?>>Espírito Santo</option>
                                <option value="GO" <?php echo ($dadosSalvos['estado'] ?? '') === 'GO' ? 'selected' : ''; ?>>Goiás</option>
                                <option value="MA" <?php echo ($dadosSalvos['estado'] ?? '') === 'MA' ? 'selected' : ''; ?>>Maranhão</option>
                                <option value="MT" <?php echo ($dadosSalvos['estado'] ?? '') === 'MT' ? 'selected' : ''; ?>>Mato Grosso</option>
                                <option value="MS" <?php echo ($dadosSalvos['estado'] ?? '') === 'MS' ? 'selected' : ''; ?>>Mato Grosso do Sul</option>
                                <option value="MG" <?php echo ($dadosSalvos['estado'] ?? '') === 'MG' ? 'selected' : ''; ?>>Minas Gerais</option>
                                <option value="PA" <?php echo ($dadosSalvos['estado'] ?? '') === 'PA' ? 'selected' : ''; ?>>Pará</option>
                                <option value="PB" <?php echo ($dadosSalvos['estado'] ?? '') === 'PB' ? 'selected' : ''; ?>>Paraíba</option>
                                <option value="PR" <?php echo ($dadosSalvos['estado'] ?? '') === 'PR' ? 'selected' : ''; ?>>Paraná</option>
                                <option value="PE" <?php echo ($dadosSalvos['estado'] ?? '') === 'PE' ? 'selected' : ''; ?>>Pernambuco</option>
                                <option value="PI" <?php echo ($dadosSalvos['estado'] ?? '') === 'PI' ? 'selected' : ''; ?>>Piauí</option>
                                <option value="RJ" <?php echo ($dadosSalvos['estado'] ?? '') === 'RJ' ? 'selected' : ''; ?>>Rio de Janeiro</option>
                                <option value="RN" <?php echo ($dadosSalvos['estado'] ?? '') === 'RN' ? 'selected' : ''; ?>>Rio Grande do Norte</option>
                                <option value="RS" <?php echo ($dadosSalvos['estado'] ?? '') === 'RS' ? 'selected' : ''; ?>>Rio Grande do Sul</option>
                                <option value="RO" <?php echo ($dadosSalvos['estado'] ?? '') === 'RO' ? 'selected' : ''; ?>>Rondônia</option>
                                <option value="RR" <?php echo ($dadosSalvos['estado'] ?? '') === 'RR' ? 'selected' : ''; ?>>Roraima</option>
                                <option value="SC" <?php echo ($dadosSalvos['estado'] ?? '') === 'SC' ? 'selected' : ''; ?>>Santa Catarina</option>
                                <option value="SP" <?php echo ($dadosSalvos['estado'] ?? '') === 'SP' ? 'selected' : ''; ?>>São Paulo</option>
                                <option value="SE" <?php echo ($dadosSalvos['estado'] ?? '') === 'SE' ? 'selected' : ''; ?>>Sergipe</option>
                                <option value="TO" <?php echo ($dadosSalvos['estado'] ?? '') === 'TO' ? 'selected' : ''; ?>>Tocantins</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="pais">País:</label>
                            <input type="text" id="pais" name="pais" 
                                   value="<?php echo htmlspecialchars($dadosSalvos['pais'] ?? 'Brasil'); ?>" required>
                        </div>
                    </div>
                </div>
            </form>

            <div class="vestibular-navegacao">
                <a href="etapa1.php" class="btn-secundario">← Anterior</a>
                <button id="btn-proximo" class="btn-primario">Próximo →</button>
            </div>
        </div>
    </div>

    <script>
        // Auto-salvar dados a cada mudança
        document.getElementById('form-etapa2').addEventListener('input', salvarDados);
        document.getElementById('form-etapa2').addEventListener('change', salvarDados);

        // Botão próximo
        document.getElementById('btn-proximo').addEventListener('click', function() {
            const form = document.getElementById('form-etapa2');
            if (form.checkValidity()) {
                salvarDados(function() {
                    window.location.href = 'etapa3.php';
                });
            } else {
                form.reportValidity();
            }
        });

        // Máscara para CEP
        document.getElementById('cep').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = value;
        });

        // Busca CEP na API dos correios
        document.getElementById('cep').addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                buscarCEP(cep);
            }
        });

        function buscarCEP(cep) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (!data.erro) {
                        document.getElementById('endereco').value = data.logradouro || '';
                        document.getElementById('bairro').value = data.bairro || '';
                        document.getElementById('cidade').value = data.localidade || '';
                        document.getElementById('estado').value = data.uf || '';
                        
                        // Salva automaticamente após preencher
                        salvarDados();
                    }
                })
                .catch(error => {
                    console.log('Erro ao buscar CEP:', error);
                });
        }

        function salvarDados(callback = null) {
            const form = document.getElementById('form-etapa2');
            const formData = new FormData(form);
            
            // Adiciona informação da etapa
            formData.append('etapa', '2');
            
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
    </script>
</body>
</html>