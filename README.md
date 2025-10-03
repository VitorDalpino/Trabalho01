# Sistema Web Acadêmico

Sistema web desenvolvido em HTML, CSS, JavaScript e PHP que implementa duas funcionalidades principais:
- **E-commerce com carrinho de compras**
- **Sistema de inscrição para vestibular**

## 🚀 Como Executar

### Pré-requisitos
- PHP 7.4 ou superior
- Navegador web moderno

### Iniciando o Servidor
1. Abra o terminal/prompt de comando
2. Navegue até a pasta do projeto:
   ```bash
   cd "g:\Meu Drive\Faculdade\ProgramaçãoWebII\Trabalho01"
   ```
3. Inicie o servidor PHP:
   ```bash
   php -S localhost:8000
   ```
4. Acesse no navegador: `http://localhost:8000`

## 👥 Usuários de Teste

| Usuário | Senha | Tipo |
|---------|-------|------|
| admin | admin123 | Administrador |
| user1 | senha123 | Usuário comum |

## 🛍️ Funcionalidades do E-commerce

- **Catálogo de produtos** com 6 produtos disponíveis
- **Carrinho de compras** armazenado em cookies no navegador
- **Persistência do carrinho** entre sessões (logout/login)
- **Interface responsiva** para desktop e mobile
- **Notificações** ao adicionar produtos

### Como usar:
1. Faça login com um dos usuários de teste
2. Navegue pelos produtos na página inicial
3. Clique em "Adicionar ao Carrinho" nos produtos desejados
4. Use o botão do carrinho (canto inferior direito) para visualizar itens
5. Ajuste quantidades ou remova produtos conforme necessário
6. O carrinho é mantido mesmo após logout

## 📝 Sistema de Vestibular

Formulário dividido em **3 etapas sequenciais**:

### Etapa 1 - Dados Pessoais
- Nome completo, CPF, email, telefone
- Data de nascimento, RG
- Estado civil e sexo
- **Máscaras automáticas** para CPF, telefone e RG

### Etapa 2 - Endereço
- CEP com **busca automática** via API ViaCEP
- Endereço completo (rua, número, complemento)
- Bairro, cidade, estado e país
- **Preenchimento automático** ao informar CEP válido

### Etapa 3 - Escolha de Cursos
- Seleção de **3 cursos** em ordem de preferência
- Validação para evitar cursos duplicados
- Período e modalidade de ensino
- Campo para observações adicionais

### Características técnicas:
- **Auto-salvamento** em tempo real via AJAX
- **Persistência por usuário** em arquivo JSON
- **Navegação livre** entre etapas sem perder dados
- **Validações client-side e server-side**
- **Modal de confirmação** antes de finalizar

## 🏗️ Arquitetura do Sistema

### Estrutura de Arquivos
```
/
├── index.php              # Página de login
├── login.php              # Processamento de autenticação  
├── logout.php             # Encerramento de sessão
├── produtos.php           # Catálogo de produtos
├── config/
│   ├── database.php       # Dados dos usuários e produtos
│   └── session.php        # Utilitários de sessão
├── vestibular/
│   ├── etapa1.php         # Formulário - dados pessoais
│   ├── etapa2.php         # Formulário - endereço
│   ├── etapa3.php         # Formulário - cursos
│   └── salvar.php         # Endpoint AJAX para salvar dados
├── assets/
│   ├── css/style.css      # Estilos CSS responsivos
│   └── js/carrinho.js     # Lógica do carrinho (JavaScript)
└── data/
    └── vestibular.json    # Dados do vestibular por usuário
```

### Tecnologias Utilizadas
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Backend**: PHP 7.4+
- **Persistência**: 
  - Cookies (carrinho de compras)
  - JSON (dados do vestibular)
  - Arrays PHP (usuários e produtos)
- **APIs Externas**: ViaCEP para busca de endereços

### Padrões Implementados
- **Sessões PHP** para autenticação
- **AJAX** para comunicação assíncrona
- **Responsive Design** com CSS Grid/Flexbox
- **Validação dupla** (client-side e server-side)
- **Auto-save** para melhor UX
- **Cookies** para persistência client-side

## 🔧 Recursos Técnicos

### Segurança
- Validação de sessões em todas as páginas protegidas
- Sanitização de dados de entrada com `htmlspecialchars()`
- Verificação de métodos HTTP apropriados

### UX/UI
- Design moderno com gradientes e sombras
- Animações suaves de transição
- Notificações em tempo real
- Interface intuitiva e responsiva
- Máscaras de entrada para campos específicos

### Performance
- Auto-salvamento otimizado (evita requisições desnecessárias)
- Carregamento sob demanda via AJAX
- CSS e JavaScript otimizados

## 📱 Responsividade

O sistema é totalmente responsivo e funciona em:
- **Desktop** (1200px+)
- **Tablet** (768px - 1199px)  
- **Mobile** (até 767px)

## 🐛 Solução de Problemas

### Problemas Comuns

**Erro "Permission denied" ao salvar vestibular:**
- Verifique permissões da pasta `data/`
- No Linux/Mac: `chmod 755 data/`

**Carrinho não salva:**
- Verifique se cookies estão habilitados no navegador
- Certifique-se de estar acessando via `localhost` (não `127.0.0.1`)

**Busca de CEP não funciona:**
- Verifique conexão com internet
- API ViaCEP pode estar temporariamente indisponível

### Logs de Debug
- Erros PHP: verificar console do navegador (Network tab)
- Erros JavaScript: verificar console do navegador (Console tab)

## 🎯 Objetivos Acadêmicos Atendidos

Este projeto demonstra:
- ✅ Sistema de autenticação com sessões PHP
- ✅ E-commerce com carrinho persistente via cookies
- ✅ Formulário multi-etapas com validação
- ✅ Comunicação AJAX para melhor UX
- ✅ Integração com APIs externas
- ✅ Design responsivo e moderno
- ✅ Estrutura organizada e comentada
- ✅ Boas práticas de desenvolvimento web

---

**Desenvolvido para:** Programação Web II  
**Tecnologias:** HTML, CSS, JavaScript, PHP  
**Objetivo:** Demonstrar conhecimentos em desenvolvimento web full-stack