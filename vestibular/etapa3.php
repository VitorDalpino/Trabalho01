<?php
/**
 * Vestibular - Etapa 3: Escolha de Cursos
 */
require_once '../config/session.php';
require_once '../config/database.php';

// Verifica se está logado
requererLogin();

$usuario = obterUsuarioLogado();
$cursos = obterTodosCursos();

// Carrega dados salvos (se existirem)
$dadosSalvos = [];
$arquivo = '../data/vestibular.json';

if (file_exists($arquivo)) {
    $dados = json_decode(file_get_contents($arquivo), true) ?: [];
    $dadosSalvos = $dados[$usuario['id']]['etapa3'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vestibular - Etapa 3 - Sistema Acadêmico</title>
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
            <h1>Inscrição Vestibular - Etapa 3</h1>
            
            <div class="vestibular-progresso">
                <div class="vestibular-etapa concluida">
                    1. Dados Pessoais
                </div>
                <div class="vestibular-etapa concluida">
                    2. Endereço
                </div>
                <div class="vestibular-etapa ativa">
                    <strong>3. Cursos</strong>
                </div>
            </div>

            <form id="form-etapa3" class="vestibular-form">
                <h2>Escolha de Cursos</h2>
                <p style="margin-bottom: 2rem; color: #666;">
                    Selecione 3 opções de curso em ordem de preferência. Você deve escolher exatamente 3 cursos.
                </p>
                
                <div class="form-group">
                    <label for="curso1">1ª Opção de Curso:</label>
                    <select id="curso1" name="curso1" required>
                        <option value="">Selecione o 1º curso...</option>
                        <?php foreach ($cursos as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" 
                                    <?php echo ($dadosSalvos['curso1'] ?? '') === $curso ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($curso); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="curso2">2ª Opção de Curso:</label>
                    <select id="curso2" name="curso2" required>
                        <option value="">Selecione o 2º curso...</option>
                        <?php foreach ($cursos as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" 
                                    <?php echo ($dadosSalvos['curso2'] ?? '') === $curso ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($curso); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="curso3">3ª Opção de Curso:</label>
                    <select id="curso3" name="curso3" required>
                        <option value="">Selecione o 3º curso...</option>
                        <?php foreach ($cursos as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" 
                                    <?php echo ($dadosSalvos['curso3'] ?? '') === $curso ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($curso); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="periodo">Período de Preferência:</label>
                    <select id="periodo" name="periodo" required>
                        <option value="">Selecione o período...</option>
                        <option value="matutino" <?php echo ($dadosSalvos['periodo'] ?? '') === 'matutino' ? 'selected' : ''; ?>>Matutino</option>
                        <option value="vespertino" <?php echo ($dadosSalvos['periodo'] ?? '') === 'vespertino' ? 'selected' : ''; ?>>Vespertino</option>
                        <option value="noturno" <?php echo ($dadosSalvos['periodo'] ?? '') === 'noturno' ? 'selected' : ''; ?>>Noturno</option>
                        <option value="integral" <?php echo ($dadosSalvos['periodo'] ?? '') === 'integral' ? 'selected' : ''; ?>>Integral</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="modalidade">Modalidade de Ensino:</label>
                    <select id="modalidade" name="modalidade" required>
                        <option value="">Selecione a modalidade...</option>
                        <option value="presencial" <?php echo ($dadosSalvos['modalidade'] ?? '') === 'presencial' ? 'selected' : ''; ?>>Presencial</option>
                        <option value="ead" <?php echo ($dadosSalvos['modalidade'] ?? '') === 'ead' ? 'selected' : ''; ?>>Ensino à Distância (EAD)</option>
                        <option value="hibrido" <?php echo ($dadosSalvos['modalidade'] ?? '') === 'hibrido' ? 'selected' : ''; ?>>Híbrido</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="observacoes">Observações (opcional):</label>
                    <textarea id="observacoes" name="observacoes" rows="4" 
                              placeholder="Alguma informação adicional que gostaria de compartilhar..."><?php echo htmlspecialchars($dadosSalvos['observacoes'] ?? ''); ?></textarea>
                </div>

                <div id="erro-cursos" style="display: none; color: #dc3545; padding: 1rem; background: #f8d7da; border-radius: 5px; margin-top: 1rem;">
                    Você deve selecionar 3 cursos diferentes.
                </div>
            </form>

            <div class="vestibular-navegacao">
                <a href="etapa2.php" class="btn-secundario">← Anterior</a>
                <button id="btn-finalizar" class="btn-primario">Finalizar Inscrição</button>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="modal-confirmacao" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: 10px; max-width: 500px; width: 90%;">
            <h3 style="margin-bottom: 1rem;">Confirmar Inscrição</h3>
            <p style="margin-bottom: 2rem;">
                Tem certeza de que deseja finalizar sua inscrição no vestibular? 
                Você poderá editar os dados posteriormente se necessário.
            </p>
            <div style="text-align: right; gap: 1rem; display: flex; justify-content: flex-end;">
                <button id="btn-cancelar" class="btn-secundario">Cancelar</button>
                <button id="btn-confirmar" class="btn-primario">Confirmar Inscrição</button>
            </div>
        </div>
    </div>

    <script>
        // Auto-salvar dados a cada mudança
        document.getElementById('form-etapa3').addEventListener('change', salvarDados);
        document.getElementById('observacoes').addEventListener('input', salvarDados);

        // Validação de cursos únicos
        const selects = ['curso1', 'curso2', 'curso3'];
        selects.forEach(id => {
            document.getElementById(id).addEventListener('change', validarCursos);
        });

        // Botão finalizar
        document.getElementById('btn-finalizar').addEventListener('click', function() {
            if (validarFormulario()) {
                document.getElementById('modal-confirmacao').style.display = 'block';
            }
        });

        // Modal
        document.getElementById('btn-cancelar').addEventListener('click', function() {
            document.getElementById('modal-confirmacao').style.display = 'none';
        });

        document.getElementById('btn-confirmar').addEventListener('click', function() {
            salvarDados(function() {
                alert('Inscrição finalizada com sucesso! Seus dados foram salvos.');
                window.location.href = '../produtos.php';
            });
        });

        function validarCursos() {
            const curso1 = document.getElementById('curso1').value;
            const curso2 = document.getElementById('curso2').value;
            const curso3 = document.getElementById('curso3').value;
            
            const cursos = [curso1, curso2, curso3].filter(c => c !== '');
            const cursosUnicos = new Set(cursos);
            
            const erro = document.getElementById('erro-cursos');
            
            if (cursos.length === 3 && cursosUnicos.size !== 3) {
                erro.style.display = 'block';
                return false;
            } else {
                erro.style.display = 'none';
                return true;
            }
        }

        function validarFormulario() {
            const form = document.getElementById('form-etapa3');
            
            if (!form.checkValidity()) {
                form.reportValidity();
                return false;
            }
            
            return validarCursos();
        }

        function salvarDados(callback = null) {
            const form = document.getElementById('form-etapa3');
            const formData = new FormData(form);
            
            // Adiciona informação da etapa
            formData.append('etapa', '3');
            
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