# Guia de Instalação - Sistema Web Acadêmico

## 🔧 Instalando o PHP no Windows

### Opção 1: XAMPP (Recomendado para iniciantes)
1. Baixe o XAMPP: https://www.apachefriends.org/download.html
2. Execute o instalador e instale Apache + PHP
3. Abra o Painel de Controle do XAMPP
4. Inicie o Apache
5. Copie a pasta do projeto para `C:\xampp\htdocs\`
6. Acesse: `http://localhost/Trabalho01`

### Opção 2: PHP Standalone
1. Baixe o PHP: https://windows.php.net/download/
2. Extraia para `C:\php`
3. Adicione `C:\php` ao PATH do sistema:
   - Windows + R → `sysdm.cpl`
   - Avançado → Variáveis de Ambiente
   - Adicionar `C:\php` ao PATH
4. Reinicie o terminal
5. Execute: `php -S localhost:8000`

### Opção 3: Laragon (Alternativa moderna)
1. Baixe o Laragon: https://laragon.org/download/
2. Instale e inicie
3. Copie o projeto para a pasta `www`
4. Acesse pelo navegador

## 🚀 Executando o Sistema

### Com XAMPP:
```
http://localhost/Trabalho01
```

### Com PHP Standalone:
```bash
cd "caminho\do\projeto"
php -S localhost:8000
```

### Testando a Instalação:
1. Abra o terminal
2. Digite: `php --version`
3. Se mostrar a versão, está funcionando!

## 👥 Login de Teste

| Usuário | Senha | 
|---------|-------|
| admin | admin123 |
| user1 | senha123 |

## 📱 Funcionalidades a Testar

### E-commerce:
1. ✅ Login com usuários de teste
2. ✅ Visualizar produtos
3. ✅ Adicionar itens ao carrinho
4. ✅ Gerenciar carrinho (+ - remover)
5. ✅ Logout e login (carrinho mantido)

### Vestibular:
1. ✅ Etapa 1: Preencher dados pessoais
2. ✅ Etapa 2: Preencher endereço (teste CEP)
3. ✅ Etapa 3: Escolher 3 cursos diferentes
4. ✅ Navegação livre entre etapas
5. ✅ Auto-salvamento funcionando
6. ✅ Finalizar inscrição

## 🐛 Problemas Comuns

**"php não é reconhecido":**
- PHP não está instalado ou no PATH
- Use XAMPP ou instale PHP standalone

**"Permission denied" na pasta data:**
- Dê permissões de escrita na pasta `data/`

**CEP não funciona:**
- Necessária conexão com internet
- API ViaCEP pode estar indisponível

**Carrinho não salva:**
- Verifique se cookies estão habilitados
- Use `localhost`, não `127.0.0.1`

## 📞 Suporte

Se tiver problemas:
1. Verifique o arquivo README.md
2. Consulte a documentação do PHP/XAMPP
3. Teste com diferentes navegadores