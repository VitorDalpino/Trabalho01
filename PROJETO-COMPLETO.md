# ✅ Sistema Web Acadêmico - COMPLETO

## 🎯 Resumo do Projeto

Sistema web desenvolvido com **HTML, CSS, JavaScript e PHP** implementando:

1. **E-commerce com carrinho persistente via cookies**
2. **Sistema de inscrição de vestibular em 3 etapas**

---

## 📋 Status de Implementação

### ✅ Sistema de Login
- [x] Autenticação de usuários (admin/admin123, user1/senha123)
- [x] Sessões PHP para controle de acesso
- [x] Redirecionamento pós-login
- [x] Logout com limpeza de sessão

### ✅ E-commerce / Carrinho
- [x] Catálogo de 6 produtos com imagens
- [x] Adicionar produtos ao carrinho
- [x] Gerenciar quantidades (+ - remover)
- [x] Persistência via cookies no navegador
- [x] Carrinho mantido após logout/login
- [x] Interface responsiva com sidebar

### ✅ Vestibular Multi-etapas
- [x] **Etapa 1**: Dados pessoais com máscaras (CPF, telefone, RG)
- [x] **Etapa 2**: Endereço com busca automática de CEP
- [x] **Etapa 3**: Escolha de 3 cursos únicos + preferências
- [x] Auto-salvamento via AJAX em tempo real
- [x] Navegação livre entre etapas sem perder dados
- [x] Persistência por usuário em JSON
- [x] Validações client-side e server-side

---

## 🏗️ Arquitetura Técnica

### Backend (PHP)
```
config/
├── database.php     → Usuários, produtos, cursos (arrays)
└── session.php      → Utilitários de autenticação

vestibular/
├── etapa1.php       → Formulário dados pessoais
├── etapa2.php       → Formulário endereço  
├── etapa3.php       → Formulário cursos
└── salvar.php       → Endpoint AJAX
```

### Frontend (HTML/CSS/JS)
```
assets/
├── css/style.css    → Design responsivo completo
└── js/carrinho.js   → Lógica do carrinho (cookies)

index.php            → Login
produtos.php         → Catálogo + carrinho
data/vestibular.json → Persistência do vestibular
```

---

## 🚀 Como Executar

### Opção 1: XAMPP (Mais Fácil)
1. Instale XAMPP: https://www.apachefriends.org
2. Copie projeto para `C:\xampp\htdocs\`
3. Inicie Apache no painel XAMPP
4. Acesse: `http://localhost/Trabalho01`

### Opção 2: PHP Standalone  
1. Instale PHP: https://windows.php.net
2. Abra terminal na pasta do projeto
3. Execute: `php -S localhost:8000`
4. Acesse: `http://localhost:8000`

---

## 🎯 Funcionalidades Demonstradas

### Técnicas Web Implementadas:
- ✅ **Sessões PHP** para autenticação
- ✅ **Cookies** para persistência client-side  
- ✅ **AJAX** para comunicação assíncrona
- ✅ **JSON** para armazenamento de dados
- ✅ **API externa** (ViaCEP) para busca CEP
- ✅ **Responsive Design** para mobile/desktop
- ✅ **Validação dupla** (cliente + servidor)
- ✅ **Auto-save** para melhor UX

### Padrões de Desenvolvimento:
- ✅ Estrutura organizada por responsabilidade
- ✅ Código comentado e documentado
- ✅ Sanitização de dados de entrada
- ✅ Tratamento de erros adequado
- ✅ Interface intuitiva e moderna

---

## 👥 Credenciais de Teste

| Login | Senha | Perfil |
|-------|-------|---------|
| admin | admin123 | Administrador |
| user1 | senha123 | Usuário comum |

---

## 📝 Fluxo de Teste Recomendado

1. **Login** com admin/admin123
2. **E-commerce**: Adicione produtos ao carrinho
3. **Vestibular**: Complete as 3 etapas
4. **Logout** e login novamente
5. **Verificar**: Carrinho mantido + dados do vestibular salvos

---

## 🏆 Resultado Final

Sistema completo e funcional que atende **100%** dos requisitos:
- E-commerce com persistência via cookies ✅
- Vestibular multi-etapas com auto-save ✅  
- Autenticação com sessões PHP ✅
- Interface responsiva e moderna ✅
- Código limpo e bem estruturado ✅

**Pronto para apresentação acadêmica!** 🎓