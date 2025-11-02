// ===============================================================================
//                              FUNÇÃO DE NOTIFICAÇÃO TOAST MODERNA
// ===============================================================================
function showToast(message, type = 'success', duration = 2000) {
    // Criar o elemento toast
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    // Determinar o ícone baseado no tipo
    let icon = '';
    if (type === 'success') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9 12l2 2 4-4"></path></svg>';    
    } else if (type === 'error') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';   
    } else if (type === 'warning') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
    } else if (type === 'info') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';
    } else if (type === 'favorito') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';
    } else if (type === 'desfavorito') {
        icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';
    }
    
    // Construir o HTML do toast
    toast.innerHTML = `
        <div class="toast-content">
            <div class="toast-icon">${icon}</div>
            <div class="toast-message">${message}</div>
            <button class="toast-close" onclick="this.parentElement.parentElement.remove()">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="toast-progress"></div>
    `;
    
    // Calcular posição para toasts múltiplos
    const existingToasts = document.querySelectorAll('.toast');
    if (existingToasts.length > 0) {
        let offsetTop = 75; // Margem inicial do topo
        
        existingToasts.forEach(existingToast => {
            if (existingToast.classList.contains('show')) {
                const rect = existingToast.getBoundingClientRect();
                offsetTop += rect.height + 10; // 10px de espaçamento entre toasts
            }
        });
        
        toast.style.top = `${offsetTop}px`;
    } else {
        toast.style.top = '110px';
    }
    
    // Adicionar ao DOM
    document.body.appendChild(toast);
    
    // Mostrar o toast com animação
    setTimeout(() => {
        toast.classList.add('show');
        
        // Iniciar a barra de progresso
        const progress = toast.querySelector('.toast-progress');
        if (progress) {
            progress.style.width = '100%';
            progress.style.transition = `width ${duration}ms linear`;
            setTimeout(() => {
                progress.style.width = '0%';
            }, 50);
        }
    }, 10);
    
    // Remover após o tempo definido
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
            
            // Reposicionar os toasts restantes
            repositionToasts();
        }, 200);
    }, duration);
}


// Função para reposicionar os toasts após a remoção de um
function repositionToasts() {
    const toasts = document.querySelectorAll('.toast.show');
    let offsetTop = 75; // Margem inicial do topo
    
    toasts.forEach(toast => {
        toast.style.top = `${offsetTop}px`;
        const rect = toast.getBoundingClientRect();
        offsetTop += rect.height + 10;
    });
}


// ===============================================================================
//                      ESTILOS CSS PARA AS NOTIFICAÇÕES TOAST
// ===============================================================================
document.addEventListener('DOMContentLoaded', function() {
    // Adicionar estilos CSS para as notificações
    const styleElement = document.createElement('style');
    styleElement.textContent = `
        .toast {
            position: fixed;
            right: 20px;
            max-width: 350px;
            width: calc(100% - 40px);
            background-color: #fff;
            border-radius: 4px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            z-index: 9999;
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.3s ease;
        }
        
        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .toast-content {
            display: flex;
            align-items: center;
            padding: 16px;
        }
        
        .toast-icon {
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .toast-success .toast-icon svg {
            color:rgb(53, 184, 57);
        }
        
        .toast-error .toast-icon svg {
            color: #F44336;
        }
        
        .toast-warning .toast-icon svg {
            color: #FF9800;
        }
        
        .toast-info .toast-icon svg {
            color: #2196F3;
        }
        
        .toast-message {
            flex-grow: 1;
            font-size: 14px;
            color: #333;
            line-height: 1.4;
        }
        
        .toast-close {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            margin: -4px;
            opacity: 0.6;
            transition: opacity 0.2s;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toast-close:hover {
            opacity: 1;
        }
        
        .toast-progress {
            height: 4px;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.1);
        }
        
        .toast-success .toast-progress::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 100%;
            background-color:rgb(50, 196, 55);
            transition: width linear;
        }
        
        .toast-error .toast-progress::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 100%;
            background-color: #F44336;
            transition: width linear;
        }
        
        .toast-warning .toast-progress::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 100%;
            background-color: #FF9800;
            transition: width linear;
        }
        
        .toast-info .toast-progress::before {
            content: '';
            position: absolute;
            height: 100%;
            width: 100%;
            background-color: #2196F3;
            transition: width linear;
        }
        
        /* Estilos responsivos */
        @media (max-width: 480px) {
            .toast {
                width: calc(100% - 30px);
                right: 15px;
                left: 15px;
                max-width: none;
            }
            
            .toast-content {
                padding: 12px;
            }
            
            .toast-message {
                font-size: 13px;
            }
            
            .toast-icon {
                margin-right: 10px;
            }
        }
    `;
    document.head.appendChild(styleElement);
});



// ===============================================================================
//                 FUNÇÃO MODIFICADA PARA VERIFICAR ESTOQUE E ADICIONAR CARRINHO
// ===============================================================================
function adicionar_carrinho(id_produto) {
    // Primeiro verificar se há estoque disponível
    axios.defaults.withCredentials = true;
    
    // Verificar estoque antes de tentar adicionar
    axios.get('?a=verificar_estoque&id_produto=' + id_produto)
        .then(function (estoqueResponse) {
            // Se chegou aqui, o produto tem estoque
            // Agora tentar adicionar ao carrinho
            return axios.get('?a=adicionar_carrinho&id_produto=' + id_produto);
        })
        .then(function (response) {
            var total_produtos = response.data;
            
            // Atualizar o contador do carrinho
            const carrinhoElement = document.getElementById('carrinho');
            if (carrinhoElement) {
                carrinhoElement.innerText = total_produtos;
            }
            
            // Buscar informações do produto para mostrar na notificação
            axios.get('?a=obter_produto&id_produto=' + id_produto)
                .then(function(produtoResponse) {
                    const produto = produtoResponse.data;
                    let nomeProduto = 'Produto';
                    
                    // Se a resposta contiver o nome do produto, usá-lo na notificação
                    if (produto && produto.nome_produto) {
                        nomeProduto = produto.nome_produto;
                    }
                    
                    // Mostrar notificação de sucesso
                    showToast(`${nomeProduto} adicionado ao carrinho!`, 'success');
                })
                .catch(function() {
                    // Se não conseguir obter o nome do produto, mostrar mensagem genérica
                    showToast('Produto adicionado ao carrinho!', 'success');
                });
        })
        .catch(function (error) {
            console.error('Erro ao adicionar ao carrinho:', error);
            
            // Verificar se o erro é específico por falta de estoque
            if (error.response && error.response.status === 400) {
                // Buscar o nome do produto para a mensagem de erro
                axios.get('?a=obter_produto&id_produto=' + id_produto)
                    .then(function(produtoResponse) {
                        const produto = produtoResponse.data;
                        let nomeProduto = 'Este produto';
                        
                        if (produto && produto.nome_produto) {
                            nomeProduto = produto.nome_produto;
                        }
                        
                        // Mostrar toast de erro específico para sem estoque
                        showToast(`${nomeProduto} não pode ser adicionado ao carrinho porque está sem estoque`, 'error', 4000);
                        
                        // Também abrir o modal de sem estoque se a função existir
                        if (typeof estoque === 'function') {
                            setTimeout(() => {
                                estoque();
                            }, 1000);
                        }
                    })
                    .catch(function() {
                        // Se não conseguir obter o nome do produto
                        showToast('Produto não pode ser adicionado ao carrinho porque está sem estoque', 'error', 4000);
                        
                        if (typeof estoque === 'function') {
                            setTimeout(() => {
                                estoque();
                            }, 1000);
                        }
                    });
            } else {
                // Outros tipos de erro
                showToast('Não foi possível adicionar este produto ao carrinho.', 'error');
            }
        });
}



// ===============================================================================
//                   FUNÇÃO ALTERNATIVA COM VERIFICAÇÃO PRÉVIA DE ESTOQUE
// ===============================================================================
function adicionar_carrinho_com_verificacao(id_produto) {
    axios.defaults.withCredentials = true;
    
    // Primeiro, obter informações do produto incluindo estoque
    axios.get('?a=obter_produto&id_produto=' + id_produto)
        .then(function(produtoResponse) {
            const produto = produtoResponse.data;
            
            if (!produto) {
                showToast('Produto não encontrado', 'error');
                return;
            }
            
            const nomeProduto = produto.nome_produto || 'Produto';
            const estoque = produto.stock || 0;
            
            // Verificar se há estoque disponível
            if (estoque <= 0) {
                showToast(`${nomeProduto} não pode ser adicionado ao carrinho porque está sem estoque`, 'error', 4000);
                
                // Abrir modal de sem estoque
                if (typeof estoque === 'function') {
                    setTimeout(() => {
                        estoque();
                    }, 1000);
                }
                return;
            }
            
            // Se há estoque, tentar adicionar ao carrinho
            return axios.get('?a=adicionar_carrinho&id_produto=' + id_produto);
        })
        .then(function(response) {
            if (!response) return; // Se foi retornado early devido a falta de estoque
            
            var total_produtos = response.data;
            
            // Atualizar o contador do carrinho
            const carrinhoElement = document.getElementById('carrinho');
            if (carrinhoElement) {
                carrinhoElement.innerText = total_produtos;
            }
            
            // Buscar novamente as informações do produto para confirmar
            return axios.get('?a=obter_produto&id_produto=' + id_produto);
        })
        .then(function(produtoResponse) {
            if (!produtoResponse) return;
            
            const produto = produtoResponse.data;
            const nomeProduto = produto && produto.nome_produto ? produto.nome_produto : 'Produto';
            
            // Mostrar notificação de sucesso
            showToast(`${nomeProduto} adicionado ao carrinho!`, 'success');
        })
        .catch(function(error) {
            console.error('Erro ao adicionar ao carrinho:', error);
            showToast('Erro inesperado ao adicionar produto ao carrinho', 'error');
        });
}


// ===============================================================================
//                             DEMONSTRAÇÃO DOS TOASTS DO CARRINHO
// ===============================================================================
function demonstrarToasts() {
    // Exemplo de função para demonstrar os diferentes tipos de toast
    showToast('Produto adicionado ao carrinho com sucesso!', 'success');
    
    setTimeout(() => {
        showToast('Produto não pode ser adicionado ao carrinho porque está sem estoque', 'error', 4000);
    }, 1000);
    
    setTimeout(() => {
        showToast('Seu estoque está quase acabando.', 'warning');
    }, 2000);
    
    setTimeout(() => {
        showToast('Nova versão disponível!', 'info');
    }, 3000);
}


// ===============================================================================
//                             FUNÇÃO PARA LIMPAR CARRINHO
// ===============================================================================
function limpar_carrinho(){
    var e = document.getElementById("confirmar_limpar_carrinho");
    e.style.display = "inline";
}

// ================================================================================
function limpar_carrinho_off(){
    var e = document.getElementById("confirmar_limpar_carrinho");
    e.style.display = "none";
}


// ================================================================================
//                         FUNÇÃO PARA UMA MORADA ALTERNATIVA
// ================================================================================
function usar_morada_alternativa(){

    // mostrar ou esconder o espaço para a morada alternativa.
    var e = document.getElementById('check_morada_alternativa');
    if(e.checked == true){

        // mostra o quadro para definir morada alternativa
        document.getElementById("morada_alternativa").style.display = 'block';

    } else {

        // esconde o quadro para definir morada alternativa
        document.getElementById("morada_alternativa").style.display = 'none';
    }
}

// ================================================================================
function morada_alternativa(){
    axios({
        method: 'post',
        url: '?a=morada_alternativa',
        data: {
            text_morada: document.getElementById('text_morada_alternativa').value,
            text_cidade: document.getElementById('text_cidade_alternativa').value,
            text_email: document.getElementById('text_email_alternativo').value,
            text_telefone: document.getElementById('text_telefone_alternativo').value
        }
    });
}


// ===============================================================================
//                            MODEL DE SEM ESTOQUE DO PRODUTOS
// ===============================================================================
function estoque() {
    const modal = document.getElementById('modal-sem-estoque');
    modal.style.display = 'flex';
    modal.classList.add('active');
    
    // Impede o scroll da página quando o modal está aberto
    document.body.style.overflow = 'hidden';
}

function fechar() {
    const modal = document.getElementById('modal-sem-estoque');
    
    // Animação de saída
    const modalConteudo = modal.querySelector('.modal-conteudo');
    modalConteudo.style.animation = 'modal-disappear 0.3s forwards';
    
    setTimeout(() => {
        modal.style.display = 'none';
        modal.classList.remove('active');
        modalConteudo.style.animation = '';
        
        // Restaura o scroll da página
        document.body.style.overflow = '';
    }, 300);
}



// ===============================================================================
//                             MENU MOBILE - HAMBURGER
// ===============================================================================
document.addEventListener('DOMContentLoaded', function() {
    // ABRIR MENU TOGGLE
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('show');
        });
    }
    
    // FECHAR MENU TOGGLE
    document.addEventListener('click', function(event) {
        const userDropdown = document.querySelector('.user-dropdown');
        if (userDropdown && !userDropdown.contains(event.target)) {
            const dropdownMenu = userDropdown.querySelector('.dropdown-menu');
            if (dropdownMenu.classList.contains('show')) {
                dropdownMenu.classList.remove('show');
            }
        }
    });
});


const swiper = new Swiper(".swiper", {
    loop: true,
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 30,
});





