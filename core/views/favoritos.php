<div class="container-favoritos">
    <div class="favoritos-header">
        <h2 class="favoritos-titulo">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
            </svg>
            Meus Favoritos
        </h2>
        <p class="favoritos-total" id="favoritos-total-local"><?= $total_favoritos ?> produto<?= $total_favoritos != 1 ? 's' : '' ?></p>
    </div>

    <?php if (empty($favoritos)): ?>
        <div class="favoritos-vazio">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
            </svg>
            <h3>Nenhum produto favorito ainda</h3>
            <p>Adicione produtos aos favoritos para vê-los aqui</p>
            <a href="?a=loja" class="btn-explorar">Explorar produtos</a>
        </div>
    <?php else: ?>
        <div class="favoritos-grid">
            <?php foreach ($favoritos as $produto): ?>
                <div class="produto-card favorito-card" data-produto-id="<?= $produto->id_produto ?>">
                    <button class="btn-remover-favorito" 
                            onclick="removerFavorito(<?= $produto->id_produto ?>, this)"
                            title="Remover dos favoritos">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                        </svg>
                    </button>
                    
                    <div class="produto-imagem">
                        <img src="assets/images/produtos/<?= $produto->imagem ?>" alt="<?= $produto->nome_produto ?>">
                        <?php if($produto->stock <= 10 && $produto->stock > 0): ?>
                            <span class="badge-estoque estoque-baixo">Últimas unidades</span>
                        <?php elseif($produto->stock == 0): ?>
                            <span class="badge-estoque estoque-esgotado">Esgotado</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="produto-info">
                        <h3 class="produto-nome"><?= $produto->nome_produto ?></h3>
                        
                        <div class="produto-preco-estoque">
                            <div class="produto-preco">
                                <span class="preco-valor"><?= number_format($produto->preco, 2, ',', '.') ?></span>
                                <span class="preco-moeda">Akz</span>
                            </div>
                            <div class="produto-estoque <?= $produto->stock > 0 ? 'estoque-disponivel' :  'estoque-esgotado' ?>">
                                <?php if($produto->stock > 0): ?>
                                    <span><?= $produto->stock ?> un.</span>
                                <?php else: ?>
                                    <span style="color: #721c24;">Esgotado</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if($produto->stock > 0): ?>
                            <button class="btn-adicionar" onclick="adicionarCarrinho(<?= $produto->id_produto ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M9 5.5a.5.5 0 0 0-1 0V7H6.5a.5.5 0 0 0 0 1H8v1.5a.5.5 0 0 0 1 0V8h1.5a.5.5 0 0 0 0-1H9V5.5z"/>
                                    <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4h7a2 2 0 1 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                </svg>
                                Adicionar ao carrinho
                            </button>
                        <?php else: ?>
                            <button class="btn-esgotado" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M15 8a6.97 6.97 0 0 0-1.71-4.584l-9.874 9.875A7 7 0 0 0 15 8M2.71 12.584l9.874-9.875a7 7 0 0 0-9.874 9.874ZM16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0"/>
                                </svg>
                                Sem estoque
                            </button>
                        <?php endif; ?>
                        
                        <small class="favorito-data">Adicionado: <?= date('d/m/Y', strtotime($produto->data_favorito)) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // ===================================
    // FUNÇÃO: ATUALIZAR BADGE DE FAVORITOS NO HEADER
    // ===================================
    function atualizarBadgeFavoritosHeader(decrementar = true) {
        const badgeFavoritos = document.getElementById('badge-favoritos');
        
        if (!badgeFavoritos) return;
        
        let totalAtual = parseInt(badgeFavoritos.textContent) || 0;
        
        if (decrementar) {
            totalAtual = Math.max(0, totalAtual - 1);
        } else {
            totalAtual++;
        }
        
        // Atualizar o texto do badge no header
        if (totalAtual > 0) {
            badgeFavoritos.textContent = totalAtual > 99 ? '99+' : totalAtual;
            badgeFavoritos.style.display = '';
        } else {
            badgeFavoritos.style.display = 'none';
        }
    }

    // ===================================
    // FUNÇÃO: ATUALIZAR CONTADOR LOCAL DA PÁGINA
    // ===================================
    function atualizarContadorLocalFavoritos(novoTotal) {
        const contadorLocal = document.getElementById('favoritos-total-local');
        
        if (contadorLocal) {
            contadorLocal.textContent = novoTotal + ' produto' + (novoTotal != 1 ? 's' : '');
            
            // Animação de atualização
            contadorLocal.style.transition = 'all 0.3s ease';
            contadorLocal.style.transform = 'scale(1.1)';
            
            setTimeout(() => {
                contadorLocal.style.transform = 'scale(1)';
            }, 300);
        }
    }

    // ===================================
    // FUNÇÃO: REMOVER FAVORITO - SEM ANIMAÇÕES NO BOTÃO
    // ===================================
    function removerFavorito(idProduto, botao) {
        if (!confirm('Deseja remover este produto dos favoritos?')) {
            return;
        }
        
        // Desabilitar botão durante a requisição (sem animações)
        botao.disabled = true;
        
        // Buscar o nome do produto antes de remover
        const card = botao.closest('.produto-card');
        const nomeProdutoElement = card.querySelector('.produto-nome');
        const nomeProduto = nomeProdutoElement ? nomeProdutoElement.textContent.trim() : 'Produto';
        
        fetch('?a=remover_favorito&id=' + idProduto)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro HTTP: ' + response.status);
                }
                
                return response.text().then(text => {
                    // Tentar extrair JSON da resposta
                    const jsonStart = text.indexOf('{');
                    const jsonEnd = text.lastIndexOf('}') + 1;
                    
                    if (jsonStart !== -1 && jsonEnd > jsonStart) {
                        const jsonText = text.substring(jsonStart, jsonEnd);
                        return JSON.parse(jsonText);
                    } else {
                        throw new Error('Nenhum JSON válido encontrado na resposta');
                    }
                });
            })
            .then(data => {
                if (!data || typeof data !== 'object') {
                    throw new Error('Dados inválidos');
                }
                
                if (data.status === 'success') {
                    // Animar a remoção do card
                    card.style.transition = 'all 0.3s ease';
                    card.style.transform = 'scale(0.9)';
                    card.style.opacity = '0';
                    
                    // Mostrar toast de desfavorito com o nome do produto
                    showToast(`${nomeProduto} removido dos favoritos`, 'desfavorito', 3000);
                    
                    // ===== ATUALIZAR BADGE NO HEADER =====
                    atualizarBadgeFavoritosHeader(true); // true = decrementar
                    // =====================================
                    
                    setTimeout(() => {
                        card.remove();
                        
                        // Verificar se ainda há produtos na grade
                        const grid = document.querySelector('.favoritos-grid');
                        if (grid && grid.children.length === 0) {
                            // Se não há mais produtos, recarregar a página para mostrar mensagem vazia
                            setTimeout(() => {
                                location.reload();
                            }, 500);
                        } else {
                            // Atualizar contador local de produtos
                            const novoTotal = grid.children.length;
                            atualizarContadorLocalFavoritos(novoTotal);
                        }
                    }, 300);
                    
                } else if (data.status === 'error') {
                    // Erro ao remover - reabilitar botão
                    showToast(data.message || 'Erro ao remover favorito', 'error', 3000);
                    botao.disabled = false;
                    
                } else {
                    // Outro status - reabilitar botão
                    showToast(data.message || 'Ação não pôde ser completada', 'warning', 3000);
                    botao.disabled = false;
                }
            })
            .catch(error => {
                console.error('Erro ao remover favorito:', error);
                showToast('Erro ao processar solicitação. Tente novamente.', 'error', 3000);
                
                // Reabilitar botão em caso de erro
                botao.disabled = false;
            });
    }

    // ===================================
    // FUNÇÃO: ADICIONAR AO CARRINHO COM TOAST
    // ===================================
    function adicionarCarrinho(idProduto) {
        // Verificar se a função adicionar_carrinho existe (do arquivo principal)
        if (typeof adicionar_carrinho === 'function') {
            adicionar_carrinho(idProduto);
        } else {
            // Fallback: implementação local
            axios.defaults.withCredentials = true;
            
            // Buscar informações do produto
            axios.get('?a=obter_produto&id_produto=' + idProduto)
                .then(function(produtoResponse) {
                    const produto = produtoResponse.data;
                    const nomeProduto = produto && produto.nome_produto ? produto.nome_produto : 'Produto';
                    const estoque = produto && produto.stock ? produto.stock : 0;
                    
                    // Verificar estoque
                    if (estoque <= 0) {
                        showToast(`${nomeProduto} está sem estoque`, 'error', 3000);
                        return;
                    }
                    
                    // Adicionar ao carrinho
                    return axios.get('?a=adicionar_carrinho&id_produto=' + idProduto)
                        .then(function(response) {
                            const total_produtos = response.data;
                            
                            // Atualizar contador do carrinho
                            const carrinhoElement = document.getElementById('carrinho');
                            if (carrinhoElement) {
                                carrinhoElement.innerText = total_produtos;
                            }
                            
                            // Mostrar toast de sucesso
                            showToast(`${nomeProduto} adicionado ao carrinho!`, 'success', 3000);
                        });
                })
                .catch(function(error) {
                    console.error('Erro ao adicionar ao carrinho:', error);
                    
                    if (error.response && error.response.status === 400) {
                        showToast('Produto sem estoque', 'error', 3000);
                    } else {
                        showToast('Erro ao adicionar ao carrinho', 'error', 3000);
                    }
                });
        }
    }

    // ===================================
    // ANIMAÇÕES DE ENTRADA DOS CARDS
    // ===================================
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.favorito-card');
        
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.4s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

    // ===================================
    // FUNÇÃO: VERIFICAR DISPONIBILIDADE DOS PRODUTOS
    // ===================================
    function verificarDisponibilidadeProdutos() {
        const cards = document.querySelectorAll('.favorito-card');
        
        cards.forEach(card => {
            const estoqueElement = card.querySelector('.produto-estoque');
            const btnAdicionar = card.querySelector('.btn-adicionar');
            
            if (estoqueElement && estoqueElement.textContent.includes('Esgotado')) {
                // Produto esgotado - desabilitar botão se ainda não estiver
                if (btnAdicionar && !btnAdicionar.disabled) {
                    btnAdicionar.disabled = true;
                    btnAdicionar.classList.remove('btn-adicionar');
                    btnAdicionar.classList.add('btn-esgotado');
                    btnAdicionar.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M15 8a6.97 6.97 0 0 0-1.71-4.584l-9.874 9.875A7 7 0 0 0 15 8M2.71 12.584l9.874-9.875a7 7 0 0 0-9.874 9.874ZM16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0"/>
                        </svg>
                        Sem estoque
                    `;
                }
            }
        });
    }

    // Executar verificação ao carregar a página
    document.addEventListener('DOMContentLoaded', function() {
        verificarDisponibilidadeProdutos();
    });
</script>