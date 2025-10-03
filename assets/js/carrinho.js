/**
 * Sistema de Carrinho de Compras
 * Gerencia carrinho usando cookies para persistência no cliente
 */

class CarrinhoCompras {
    constructor() {
        this.carrinho = this.carregarCarrinho();
        this.inicializarEventos();
        this.atualizarInterface();
    }

    // Carrega carrinho do cookie
    carregarCarrinho() {
        const cookie = this.getCookie('sistema_carrinho');
        return cookie ? JSON.parse(cookie) : [];
    }

    // Salva carrinho no cookie
    salvarCarrinho() {
        const cookieValue = JSON.stringify(this.carrinho);
        this.setCookie('sistema_carrinho', cookieValue, 30); // 30 dias
    }

    // Adiciona produto ao carrinho
    adicionarProduto(produto) {
        const itemExistente = this.carrinho.find(item => item.id === produto.id);
        
        if (itemExistente) {
            itemExistente.quantidade++;
        } else {
            this.carrinho.push({
                id: produto.id,
                nome: produto.nome,
                preco: produto.preco,
                quantidade: 1
            });
        }
        
        this.salvarCarrinho();
        this.atualizarInterface();
        this.mostrarNotificacao(`${produto.nome} adicionado ao carrinho!`);
    }

    // Remove produto do carrinho
    removerProduto(produtoId) {
        this.carrinho = this.carrinho.filter(item => item.id !== produtoId);
        this.salvarCarrinho();
        this.atualizarInterface();
    }

    // Atualiza quantidade do produto
    atualizarQuantidade(produtoId, novaQuantidade) {
        const item = this.carrinho.find(item => item.id === produtoId);
        if (item) {
            if (novaQuantidade <= 0) {
                this.removerProduto(produtoId);
            } else {
                item.quantidade = novaQuantidade;
                this.salvarCarrinho();
                this.atualizarInterface();
            }
        }
    }

    // Calcula total do carrinho
    calcularTotal() {
        return this.carrinho.reduce((total, item) => {
            return total + (item.preco * item.quantidade);
        }, 0);
    }

    // Atualiza interface do carrinho
    atualizarInterface() {
        this.atualizarContador();
        this.atualizarSidebar();
    }

    // Atualiza contador de itens no botão do carrinho
    atualizarContador() {
        const contador = document.getElementById('carrinho-contador');
        const totalItens = this.carrinho.reduce((total, item) => total + item.quantidade, 0);
        
        if (contador) {
            contador.textContent = totalItens;
            contador.style.display = totalItens > 0 ? 'inline' : 'none';
        }
    }

    // Atualiza sidebar do carrinho
    atualizarSidebar() {
        const conteudo = document.getElementById('carrinho-itens');
        const totalElement = document.getElementById('carrinho-total-valor');
        
        if (!conteudo) return;

        if (this.carrinho.length === 0) {
            conteudo.innerHTML = '<p style="text-align: center; color: #666; padding: 2rem;">Carrinho vazio</p>';
        } else {
            conteudo.innerHTML = this.carrinho.map(item => `
                <div class="carrinho-item">
                    <div>
                        <h4>${item.nome}</h4>
                        <p>R$ ${item.preco.toFixed(2)}</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <button onclick="carrinho.atualizarQuantidade(${item.id}, ${item.quantidade - 1})" class="btn-quantidade">-</button>
                        <span>${item.quantidade}</span>
                        <button onclick="carrinho.atualizarQuantidade(${item.id}, ${item.quantidade + 1})" class="btn-quantidade">+</button>
                        <button onclick="carrinho.removerProduto(${item.id})" class="btn-remover">🗑️</button>
                    </div>
                </div>
            `).join('');
        }

        if (totalElement) {
            totalElement.textContent = `R$ ${this.calcularTotal().toFixed(2)}`;
        }
    }

    // Inicializa eventos da interface
    inicializarEventos() {
        // Botão do carrinho
        const btnCarrinho = document.getElementById('btn-carrinho');
        if (btnCarrinho) {
            btnCarrinho.addEventListener('click', () => this.toggleCarrinho());
        }

        // Fechar carrinho
        const fecharCarrinho = document.getElementById('fechar-carrinho');
        if (fecharCarrinho) {
            fecharCarrinho.addEventListener('click', () => this.fecharCarrinho());
        }

        // Botões de adicionar produto
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-adicionar')) {
                const produtoCard = e.target.closest('.produto-card');
                const produto = {
                    id: parseInt(produtoCard.dataset.id),
                    nome: produtoCard.dataset.nome,
                    preco: parseFloat(produtoCard.dataset.preco)
                };
                this.adicionarProduto(produto);
            }
        });

        // Fechar carrinho ao clicar fora
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('carrinho-sidebar');
            const btnCarrinho = document.getElementById('btn-carrinho');
            
            if (sidebar && sidebar.classList.contains('ativo') && 
                !sidebar.contains(e.target) && 
                !btnCarrinho.contains(e.target)) {
                this.fecharCarrinho();
            }
        });
    }

    // Mostra/esconde carrinho
    toggleCarrinho() {
        const sidebar = document.getElementById('carrinho-sidebar');
        if (sidebar) {
            sidebar.classList.toggle('ativo');
        }
    }

    // Fecha carrinho
    fecharCarrinho() {
        const sidebar = document.getElementById('carrinho-sidebar');
        if (sidebar) {
            sidebar.classList.remove('ativo');
        }
    }

    // Mostra notificação
    mostrarNotificacao(mensagem) {
        // Remove notificação existente
        const notificacaoExistente = document.querySelector('.notificacao');
        if (notificacaoExistente) {
            notificacaoExistente.remove();
        }

        // Cria nova notificação
        const notificacao = document.createElement('div');
        notificacao.className = 'notificacao';
        notificacao.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 1rem;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        notificacao.textContent = mensagem;

        // Adiciona CSS da animação
        if (!document.querySelector('#notificacao-styles')) {
            const style = document.createElement('style');
            style.id = 'notificacao-styles';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(notificacao);

        // Remove após 3 segundos
        setTimeout(() => {
            if (notificacao.parentNode) {
                notificacao.remove();
            }
        }, 3000);
    }

    // Utilitários para cookies
    setCookie(name, value, days) {
        const expires = new Date();
        expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
    }

    getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
}

// Inicializa carrinho quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    window.carrinho = new CarrinhoCompras();
});

// CSS adicional para botões do carrinho
document.addEventListener('DOMContentLoaded', () => {
    const style = document.createElement('style');
    style.textContent = `
        .btn-quantidade {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        .btn-quantidade:hover {
            background: #0056b3;
        }
        
        .btn-remover {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            cursor: pointer;
        }
        
        .btn-remover:hover {
            background: #c82333;
        }
    `;
    document.head.appendChild(style);
});