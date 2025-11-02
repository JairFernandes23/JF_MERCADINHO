<div class="container_carrinho py-4">
    <!-- CORPO DO CARRINHO -->
    <div class="linha mb-4">
        <div class="coluna">
            <h2 class="texto-negrito"><i class="icone fas fa-clipboard-check me-2"></i> A sua encomenda</h2>
            <p class="texto-neutro"></p>
        </div>
    </div>

    <?php
        if (isset($_SESSION['aviso'])) {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
            echo '<i class="fas fa-exclamation-triangle me-2"></i>' . $_SESSION['aviso'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            unset($_SESSION['aviso']);
        }
        
        if (isset($_SESSION['erro'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo '<i class="fas fa-exclamation-circle me-2"></i>' . $_SESSION['erro'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            unset($_SESSION['erro']);
        }
        
        $total_rows = $carrinho ? count($carrinho) : 0;
    ?>

    <!-- CARRINHO VAZIO -->
    <?php if (!$carrinho || $total_rows <= 0) : ?>
        <div class="row">
            <div class="col-md-8 mx-auto text-center py-4">
                <div class="card p-4">
                    <div class="mb-4">
                        <i class="fas fa-shopping-basket cor_icon" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="mb-3">O seu carrinho está vazio</h4>
                    <p class="text-muted mb-4">Adicione produtos para começar a comprar!</p>
                    <div>
                        <a href="?a=loja" class="btn botao_compras px-4 py-2">
                            <i class="fas fa-store me-2"></i>Começar a comprar
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <!-- CARRINHO COM OS PRODUTOS ADICIONADOS -->
    <?php else : ?>
    <div class="row">
        <!-- LISTA DE PRODUTOS -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-2">
                            <i class="icone fas fa-shopping-basket me-2"></i>Produtos (<span id="item-count"><?= $total_rows ?></span>)
                        </h5>
                    
                        <div class="d-flex gap-2 mb-2">
                            <a href="?a=loja" class="btn btn-outline-success btn-sm compra">
                                <i class="fas fa-plus me-1"></i>Continuar compra
                            </a>
                            <button onclick="abrirModal('limparCarrinho')" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash-alt me-1"></i>Limpar
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php foreach ($carrinho as $produto) : ?>
                        <!-- CARRINHO DE PRODUTO -->
                        <div class="row mx-0 product-item border-bottom py-3" id="product-<?= $produto['id_produto'] ?>">
                            <div class="col-3 col-md-2 d-flex align-items-center justify-content-center position-relative">
                                <?php if($produto['tem_promocao']): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2" style="font-size: 10px;">
                                        -<?= number_format($produto['desconto_percentual'], 0) ?>%
                                    </span>
                                <?php endif; ?>
                                <img src="assets/images/produtos/<?= $produto['imagem'] ?>" class="product-image img-fluid rounded" 
                                     alt="<?= $produto['titulo'] ?>" style="max-height: 80px; object-fit: cover;">
                            </div>
                            <div class="col-9 col-md-4 d-flex flex-column justify-content-center">
                                <h6 class="mb-2 fw-bold product-title"><?= $produto['titulo'] ?></h6>
                                
                                <?php if($produto['tem_promocao']): ?>
                                    <!-- Preço com promoção -->
                                    <div class="mb-1">
                                        <small class="text-muted text-decoration-line-through">
                                            <?= number_format($produto['preco_unitario'], 2, ',', '.') ?> Akz
                                        </small>
                                        <p class="text-danger mb-1 fw-bold">
                                            <?= number_format($produto['preco_final_unitario'], 2, ',', '.') ?> Akz
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <!-- Preço normal -->
                                    <p class="text-success mb-1"><?= number_format($produto['preco_unitario'], 2, ',', '.') ?> Akz</p>
                                <?php endif; ?>
                                
                                <small class="text-muted">Peso: <?= number_format($produto['peso'], 2, ',', '.') ?> kg/un</small>
                                <small class="text-success">Estoque: <?= $produto['stock_disponivel'] ?> unidades</small>
                            </div>
                            <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mt-3 mt-md-0">
                                <div class="quantity-control d-flex align-items-center">
                                    <a href="?a=diminuir_quantidade&id_produto=<?= $produto['id_produto'] ?>" 
                                       class="btn btn-outline-success btn-sm rounded-circle me-2"
                                       onclick="return updateQuantityLink(<?= $produto['id_produto'] ?>, 'decrease')">
                                        <i class="fas fa-minus"></i>
                                    </a>
                                    <span class="quantity-value mx-2 fw-bold" id="quantity-<?= $produto['id_produto'] ?>"><?= $produto['quantidade'] ?></span>
                                    <a href="?a=aumentar_quantidade&id_produto=<?= $produto['id_produto'] ?>" 
                                       class="btn btn-outline-success btn-sm rounded-circle ms-2"
                                       onclick="return updateQuantityLink(<?= $produto['id_produto'] ?>, 'increase')"
                                       <?= ($produto['quantidade'] >= $produto['stock_disponivel']) ? 'style="opacity: 0.5; pointer-events: none;"' : '' ?>>
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 d-flex flex-column align-items-end justify-content-center mt-3 mt-md-0">
                                <p class="fw-bold mb-2 <?= $produto['tem_promocao'] ? 'text-danger' : 'text-success' ?>" id="total-<?= $produto['id_produto'] ?>">
                                    <?= number_format($produto['preco'], 2, ',', '.') ?> Akz
                                </p>
                                <?php if($produto['tem_promocao']): ?>
                                    <small class="text-muted mb-2">
                                        Economia: <?= number_format(($produto['preco_unitario'] - $produto['preco_final_unitario']) * $produto['quantidade'], 2, ',', '.') ?> Akz
                                    </small>
                                <?php endif; ?>
                                <button onclick="abrirModal('removerProduto', <?= $produto['id_produto'] ?>, '<?= addslashes($produto['titulo']) ?>')" 
                                   class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash-alt me-1"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>


        <!-- RESUMO DA ENCOMENDA -->
        <div class="col-lg-4">
            <div class="card mb-4 summary-card">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="icone fas fa-receipt me-2"></i>Resumo do Pedido</h5>
                </div>
                <div class="card-body">
                    <!-- Informações de entrega -->
                    <div class="mb-3">
                        <h6 class="mb-2"><i class="fas fa-truck me-2"></i>Informações de entrega</h6>
                        <?php 
                        $cidade_entrega = isset($_SESSION['endereco_entrega']['cidade']) ? $_SESSION['endereco_entrega']['cidade'] : 'Luanda';
                        $zona_entrega = isset($_SESSION['endereco_entrega']['zona']) ? $_SESSION['endereco_entrega']['zona'] : 'centro';
                        
                        $peso_total = 0;
                        foreach ($carrinho as $produto) {
                            $peso_total += $produto['peso'] * $produto['quantidade'];
                        }
                        ?>
                        <div class="d-flex justify-content-between">
                            <span>Cidade:</span>
                            <strong><?= $cidade_entrega ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Zona:</span>
                            <strong><?= ucfirst($zona_entrega) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Peso total:</span>
                            <strong><?= number_format($peso_total, 2, ',', '.') ?> kg</strong>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <?php
                        // ✅ CALCULAR ECONOMIA TOTAL
                        $economia_total = 0;
                        $tem_produtos_promocao = false;
                        
                        foreach($carrinho as $produto) {
                            if($produto['tem_promocao']) {
                                $tem_produtos_promocao = true;
                                $economia = ($produto['preco_unitario'] - $produto['preco_final_unitario']) * $produto['quantidade'];
                                $economia_total += $economia;
                            }
                        }
                    ?>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                            Subtotal
                            <span id="subtotal"><?= number_format($subtotal, 2, ',', '.') ?> Akz</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            Taxa de entrega
                            <span id="taxa" class="text-" style="color: #ee5337;"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</span>
                        </li>

                        <?php if($tem_produtos_promocao): ?>
                        <!-- ✅ LINHA DE ECONOMIA -->
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-success"> Economia </span>
                            <span class="text-success fw-bold">-<?= number_format($economia_total, 2, ',', '.') ?> Akz</span>
                        </li>
                        <?php endif; ?>

                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                            <div>
                                <strong>Total</strong>
                                <?php if($tem_produtos_promocao): ?>
                                <br>
                                <small class="text-muted text-decoration-line-through">
                                    <?= number_format($subtotal + $economia_total + $taxa_entrega, 2, ',', '.') ?> Akz
                                </small>
                                <?php endif; ?>
                            </div>
                            <span class="total-price fw-bold text-success fs-5" id="total-price"><?= number_format($total, 2, ',', '.') ?> Akz</span>
                        </li>
                    </ul>

                    <div class="mb-4">
                        <label for="delivery-time" class="form-label fw-bold mb-2">
                            <i class="fas fa-clock me-1"></i>Selecione o horário de entrega:
                        </label>
                        <select class="form-select form-select-lg py-1" id="delivery-time" required>
                            <option value="">Escolha um horário...</option>
                            <option value="08:00 - 10:00">08:00 - 10:00</option>
                            <option value="10:00 - 12:00">10:00 - 12:00</option>
                            <option value="12:00 - 14:00">12:00 - 14:00</option>
                            <option value="14:00 - 16:00">14:00 - 16:00</option>
                            <option value="16:00 - 18:00">16:00 - 18:00</option>
                            <option value="18:00 - 20:00">18:00 - 20:00</option>     
                            <option value="20:00 - 22:00">20:00 - 22:00</option>     
                        </select>
                    </div>

                    <div class="alert alert-info d-flex align-items-start mb-3" role="alert">
                        <i class="fas fa-info-circle me-2 mt-1"></i>
                        <div>
                            <strong>Informações importantes:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Entregas disponíveis das 08:00 às 22:00</li>
                            </ul>
                        </div>
                    </div>
            
                    <div class="d-grid">
                        <button id="finalizar-btn" class="btn btn-success btn-lg py-2" onclick="finalizarEncomenda()">
                            <i class="fas fa-check-circle me-2"></i>Finalizar encomenda
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <!-- MODAL DE LIMPAR CARRINHO E PRODUTOS -->
    <div id="modal" class="sobreposicao-modal-moderno">
        <div class="contentor-modal-moderno">
            <div class="conteudo-modal-moderno">
                <!-- Ícone centralizado -->
                <div class="wrapper-icone-modal">
                    <div class="contentor-icone-modal">
                        <i id="icone-modal" class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                
                <!-- Título -->
                <h3 id="titulo-modal" class="titulo-modal">Confirmar ação</h3>
                
                <!-- Mensagem -->
                <p id="mensagem-modal" class="mensagem-modal">
                    Tem certeza que deseja realizar esta ação?
                </p>
                
                <!-- Botões de ação -->
                <div class="acoes-modal">
                    <button id="confirmar-modal" onclick="confirmarAcao()" class="botao-primario">
                        <i class="fas fa-check me-2"></i>Confirmar
                    </button>
                    <button onclick="fecharModal()" class="botao-secundario-contorno">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS PARA MODAIS -->
<style>
    /* Modal Overlay */
    .sobreposicao-modal-moderno {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .sobreposicao-modal-moderno.show {
        display: flex;
        opacity: 1;
    }

    /* Container do Modal */
    .contentor-modal-moderno {
        position: relative;
        transform: scale(0.9) translateY(20px);
        transition: transform 0.3s ease;
    }

    .sobreposicao-modal-moderno.show .contentor-modal-moderno {
        transform: scale(1) translateY(0);
    }

    /* Conteúdo do Modal */
    .conteudo-modal-moderno {
        background: white;
        border-radius: 16px;
        padding: 40px 32px 32px;
        max-width: 420px;
        width: 90vw;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        position: relative;
    }

    /* Ícone do Modal */
    .wrapper-icone-modal {
        margin-bottom: 24px;
    }

    .contentor-icone-modal {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .contentor-icone-modal i {
        font-size: 36px;
        z-index: 2;
    }

    /* Estados do ícone */
    .contentor-icone-modal.perigo {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 2px solid rgba(239, 68, 68, 0.2);
    }

    .contentor-icone-modal.perigo i {
        color: #ef4444;
    }

    .contentor-icone-modal.aviso {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 2px solid rgba(245, 158, 11, 0.2);
    }

    .contentor-icone-modal.aviso i {
        color: #f59e0b;
    }

    /* Título */
    .titulo-modal {
        font-size: 24px;
        font-weight: 600;
        color: #111827;
        margin: 0 0 16px;
        line-height: 1.3;
    }

    /* Mensagem */
    .mensagem-modal {
        font-size: 16px;
        color: #6b7280;
        margin: 0 0 32px;
        line-height: 1.5;
    }

    /* Ações do Modal */
    .acoes-modal {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .botao-primario {
        background: #1f2937;
        color: white;
        border: 2px solid #1f2937;
        padding: 14px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .botao-primario:hover {
        background: #111827;
        border-color: #111827;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(31, 41, 55, 0.3);
    }

    .botao-primario.perigo {
        background: #ef4444;
        border-color: #ef4444;
    }

    .botao-primario.perigo:hover {
        background: #dc2626;
        border-color: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .botao-secundario-contorno {
        background: transparent;
        color: #6b7280;
        border: 1px solid #000;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 16px;
    }

    .botao-secundario-contorno:hover {
        background: #f3f4f6;
        color: #374151;
    }

    /* Estado de loading */
    .botao-carregando {
        opacity: 0.8;
        pointer-events: none;
        position: relative;
    }

    .botao-carregando::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    /* Responsividade */
    @media (max-width: 576px) {
        .conteudo-modal-moderno {
            padding: 32px 24px 24px;
            margin: 20px;
            width: calc(100vw - 40px);
        }
        
        .contentor-icone-modal {
            width: 70px;
            height: 70px;
        }
        
        .contentor-icone-modal i {
            font-size: 32px;
        }
        
        .titulo-modal {
            font-size: 20px;
        }
        
        .mensagem-modal {
            font-size: 15px;
        }
        
        .acoes-modal {
            gap: 8px;
        }
        
        .botao-primario,
        .botao-secundario-contorno {
            padding: 12px 20px;
            font-size: 15px;
        }
    }
    

    /* Estilos de validação */
    .form-select.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<!-- TODOS SCRIPT -->
<script>
    // Variáveis globais
    let acaoModal = null;
    let dadosModal = {};

    // Função universal para abrir modal
    function abrirModal(acao, id = null, nome = null) {
        const modal = document.getElementById('modal');
        const icone = document.getElementById('icone-modal');
        const contentorIcone = icone.parentElement;
        const titulo = document.getElementById('titulo-modal');
        const mensagem = document.getElementById('mensagem-modal');
        const botaoConfirmar = document.getElementById('confirmar-modal');
        
        acaoModal = acao;
        dadosModal = { id, nome };
        
        // Reset classes
        contentorIcone.className = 'contentor-icone-modal';
        botaoConfirmar.className = 'botao-primario';
        
        // Configurar modal baseado na ação
        if (acao === 'limparCarrinho') {
            icone.className = 'fas fa-trash-alt';
            contentorIcone.classList.add('perigo');
            titulo.textContent = 'Limpar Carrinho';
            mensagem.textContent = 'Tem certeza que deseja remover todos os produtos do seu carrinho? Esta ação não pode ser desfeita.';
            botaoConfirmar.innerHTML = '<i class="fas fa-trash-alt me-2"></i>Limpar Carrinho';
            botaoConfirmar.classList.add('perigo');
            
        } else if (acao === 'removerProduto') {
            icone.className = 'fas fa-minus-circle';
            contentorIcone.classList.add('aviso');
            titulo.textContent = 'Remover Produto';
            mensagem.innerHTML = `Tem certeza que deseja remover <strong>${nome}</strong> do seu carrinho?`;
            botaoConfirmar.innerHTML = '<i class="fas fa-trash-alt me-2"></i>Remover Produto';
            botaoConfirmar.classList.add('perigo');
        }
        
        // Mostrar modal
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        
        // Focus no botão de confirmar para acessibilidade
        setTimeout(() => botaoConfirmar.focus(), 100);
    }

    // Fechar modal
    function fecharModal() {
        const modal = document.getElementById('modal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
        acaoModal = null;
        dadosModal = {};
    }

    // Confirmar ação
    function confirmarAcao() {
        const botaoConfirmar = document.getElementById('confirmar-modal');
        
        // Estado de loading
        botaoConfirmar.classList.add('botao-carregando');
        
        if (acaoModal === 'limparCarrinho') {
            botaoConfirmar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Limpando...';
            setTimeout(() => {
                window.location.href = '?a=limpar_carrinho';
            }, 1000);
            
        } else if (acaoModal === 'removerProduto') {
            botaoConfirmar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Removendo...';
            setTimeout(() => {
                window.location.href = `?a=remover_produto_carrinho&id_produto=${dadosModal.id}`;
            }, 1000);
        }
    }

    // Finalizar encomenda
    function finalizarEncomenda() {
        const deliveryTimeSelect = document.getElementById('delivery-time');
        const finalizarBtn = document.getElementById('finalizar-btn');
        
        // Validar horário
        if (!deliveryTimeSelect.value) {
            deliveryTimeSelect.classList.add('is-invalid');
            deliveryTimeSelect.focus();
            
            // Mostrar erro se não existir
            let errorDiv = document.getElementById('horario-error');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = 'horario-error';
                errorDiv.className = 'invalid-feedback d-block';
                errorDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Por favor, selecione um horário de entrega.';
                deliveryTimeSelect.parentNode.appendChild(errorDiv);
            }
            return false;
        }
        
        // Remover erros
        deliveryTimeSelect.classList.remove('is-invalid');
        const errorDiv = document.getElementById('horario-error');
        if (errorDiv) errorDiv.remove();
        
        // Estado de loading
        finalizarBtn.disabled = true;
        finalizarBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processando...';
        
        // Redirecionar
        setTimeout(() => {
            window.location.href = `?a=finalizar_encomenda&horario_entrega=${encodeURIComponent(deliveryTimeSelect.value)}`;
        }, 500);
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // ESC para fechar modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') fecharModal();
        });
        
        // Click fora do modal para fechar
        document.getElementById('modal').addEventListener('click', function(e) {
            if (e.target === this) fecharModal();
        });
        
        // Remover erro ao selecionar horário
        const deliveryTimeSelect = document.getElementById('delivery-time');
        if (deliveryTimeSelect) {
            deliveryTimeSelect.addEventListener('change', function() {
                this.classList.remove('is-invalid');
                const errorDiv = document.getElementById('horario-error');
                if (errorDiv) errorDiv.remove();
            });
        }
    });
</script>