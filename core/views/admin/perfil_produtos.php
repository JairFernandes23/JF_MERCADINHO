<?php
    use core\classes\Store;
    
    // Ordenar produtos alfabeticamente por nome_produto (se existir)
    if(isset($produtos) && is_array($produtos) && count($produtos) > 0) {
        usort($produtos, function($a, $b) {
            $nomeA = isset($a->nome_produto) ? strtolower(trim($a->nome_produto)) : '';
            $nomeB = isset($b->nome_produto) ? strtolower(trim($b->nome_produto)) : '';
            return strcmp($nomeA, $nomeB);
        });
    }
?>

<div class="container-fluid">
    <div class="row mt-4">  
        <div class="col-lg-2 col-md-3">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>

        <div class="col-lg-10 col-md-9">
            <div class="card shadow-sm mb-4">

                <!-- CARTÃO DE CORPO -->
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fas fa-box me-2"></i> Gerenciar Produtos</h5>
                        <div>
                            <button class="btn btn-outline-secondary me-2" id="toggle-view">
                                <i class="fas fa-table"></i> Ver tabela
                            </button>
                            <a href="?a=adicionar_produtos" class="btn btn-success">
                                <i class="fas fa-plus"></i> Novo produto
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- FILTROS RÁPIDOS -->
                    <div class="mb-4 bg-light p-3 rounded border">
                        <h6 class="mb-3 text-secondary"><i class="fas fa-filter me-2"></i>Filtros rápidos</h6>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label for="filtro-categoria" class="form-label small text-muted">Categoria</label>
                                <select class="form-select" id="filtro-categoria">
                                    <option value="">Todas as categorias</option>
                                    <?php if(isset($categorias) && is_array($categorias)): ?>
                                        <?php foreach($categorias as $categoria): ?>
                                            <option value="<?= htmlspecialchars($categoria->categoria ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($categoria->categoria ?? '', ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filtro-visibilidade" class="form-label small text-muted">Visibilidade</label>
                                <select class="form-select" id="filtro-visibilidade">
                                    <option value="">Todos</option>
                                    <option value="sim">Visível</option>
                                    <option value="nao">Não visível</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filtro-stock" class="form-label small text-muted">Estoque</label>
                                <select class="form-select" id="filtro-stock">
                                    <option value="">Todos</option>
                                    <option value="disponivel">Em estoque</option>
                                    <option value="esgotado">Esgotado</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="d-block form-label small text-muted">Ação</label>
                                <button class="btn btn-primary w-100" id="aplicar-filtros">
                                    <i class="fas fa-search me-2"></i>Aplicar filtros
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MENSAGEM DE ALERTAS -->
                    <?php if(isset($_SESSION['erro'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= htmlspecialchars($_SESSION['erro'], ENT_QUOTES, 'UTF-8') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <?php unset($_SESSION['erro']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['sucesso'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= htmlspecialchars($_SESSION['sucesso'], ENT_QUOTES, 'UTF-8') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <?php unset($_SESSION['sucesso']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if(!isset($produtos) || count($produtos) == 0): ?>
                        <div class="alert alert-info text-center p-4">
                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                            <p class="mb-0">Não existe nenhum produto na base de dados</p>
                        </div>
                    <?php else: ?>

                        <!-- VISTA EM CARTÃO COM PAGINAÇÃO - AGORA PADRÃO -->
                        <div id="vista-cards" class="mb-4">
                            <!-- Controles de paginação superior -->
                            <div class="d-flex justify-content-between align-items-center mb-3" id="cards-controls-top">
                                <div class="d-flex align-items-center">
                                    <label class="me-2">Mostrar:</label>
                                    <select id="cards-page-size" class="form-select form-select-sm" style="width: auto;">
                                        <option value="10">10 produtos</option>
                                        <option value="12" selected>12 produtos</option>
                                        <option value="24">24 produtos</option>
                                        <option value="48">48 produtos</option>
                                        <option value="-1">Todos</option>
                                    </select>
                                </div>
                                
                                <div id="cards-info" class="text-muted small">
                                    <!-- Info de paginação será inserida aqui -->
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <input type="text" 
                                           id="cards-search" 
                                           class="form-control form-control-sm me-2" 
                                           placeholder="🔍 Pesquisar produtos..."
                                           style="width: 200px;">
                                </div>
                            </div>
                            
                            <!-- Container dos cartões -->
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4" id="cards-container">
                                <?php 
                                // Cache para evitar múltiplas chamadas de função
                                $encrypted_ids = [];
                                foreach($produtos as $produto): 
                                    // Cache do ID encriptado
                                    if (!isset($encrypted_ids[$produto->id_produto])) {
                                        $encrypted_ids[$produto->id_produto] = Store::aesEncriptar($produto->id_produto);
                                    }
                                    $encrypted_id = $encrypted_ids[$produto->id_produto];
                                    
                                    // Sanitização de dados
                                    $nome_produto = htmlspecialchars($produto->nome_produto ?? '', ENT_QUOTES, 'UTF-8');
                                    $categoria = htmlspecialchars($produto->categoria ?? '', ENT_QUOTES, 'UTF-8');
                                    $imagem = htmlspecialchars($produto->imagem ?? 'default.jpg', ENT_QUOTES, 'UTF-8');
                                    $preco = isset($produto->preco) ? number_format((float)$produto->preco, 2, ',', '.') : '0,00';
                                    $stock = (int)($produto->stock ?? 0);
                                    $visivel = ($produto->visivel ?? '0') === '1';
                                    $data_criado = isset($produto->criado_em) ? date('d/m/Y', strtotime($produto->criado_em)) : 'N/A';
                                    $data_atualizacao = isset($produto->atualizado_em) ? date('d/m/Y', strtotime($produto->atualizado_em)) : 'N/A';
                                ?>
                                    <div class="col produto-card" 
                                         data-categoria="<?= $categoria ?>" 
                                         data-visivel="<?= $produto->visivel ?? '0' ?>" 
                                         data-stock="<?= $stock > 0 ? 'disponivel' : 'esgotado' ?>"
                                         data-nome="<?= strtolower($nome_produto) ?>"
                                         data-preco="<?= $produto->preco ?? 0 ?>"
                                         data-criado-em="<?= $data_criado ?>"
                                         data-atualizado-em="<?= $data_atualizacao ?>">
                                        <div class="card h-100 shadow-sm border-0 produto-card-item">
                                            <div class="position-relative">
                                                <div class="card-badges position-absolute top-0 start-0 m-2">
                                                    <?php 
                                                    // Badge de visibilidade
                                                    if($visivel): ?>
                                                        <span class="badge bg-success"><i class="fas fa-eye me-1"></i>Visível</span>
                                                    <?php endif; ?>
                                                    
                                                    <?php 
                                                    // Badges de estoque com lógica if/else
                                                    if($stock <= 0): ?>
                                                        <span class="badge bg-danger ms-1"><i class="fas fa-exclamation-circle me-1"></i>Esgotado</span>
                                                    <?php elseif($stock <= 10): ?>
                                                        <span class="badge bg-warning text-black ms-1"><i class="fas fa-exclamation-triangle me-1"></i>Últimas unidades</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-center pt-3 pb-2">
                                                    <img src="../assets/images/produtos/<?= $imagem ?>" 
                                                         class="img-fluid produto-card-img" 
                                                         alt="<?= $nome_produto ?>"
                                                         loading="lazy"
                                                         onerror="this.src='../assets/images/produtos/default.jpg'">
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <span class="d-inline-block mb-2 badge bg-light text-dark"><?= $categoria ?></span>
                                                <h5 class="card-title fw-bold"><?= $nome_produto ?></h5>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <span class="fw-bold fs-5 text-success"><?= $preco ?> Akz</span>
                                                    <?php if($stock > 0): ?>
                                                        <span class="badge bg-success-subtle text-success"><?= $stock ?> unidade</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                           <div class="card-footer bg-white border-top-0">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <!-- Datas organizadas verticalmente -->
                                                    <div class="d-flex flex-column">
                                                        <small class="text-muted mb-1">
                                                            <i class="far fa-calendar-plus me-1"></i><?= $data_criado ?>
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="far fa-clock me-1"></i><?= $data_atualizacao ?>
                                                        </small>
                                                    </div>
                                                    
                                                    <!-- Botões de ação -->
                                                    <div>
                                                        <button class="btn btn-sm btn-outline-info me-1" 
                                                                onclick="viewProduct('<?= $encrypted_id ?>')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="?a=editar_produtos&p=<?= $encrypted_id ?>" 
                                                        class="btn btn-sm btn-outline-primary me-1">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="?a=apagar_produtos&p=<?= $encrypted_id ?>" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Tem certeza que deseja apagar este produto?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                            </div>
                            
                            <!-- Mensagem de nenhum resultado -->
                            <div id="no-results-cards" class="text-center py-5" style="display: none;">
                                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum produto encontrado</h5>
                                <p class="text-muted">Tente ajustar os filtros ou termo de pesquisa.</p>
                            </div>
                            
                            <!-- Controles de paginação inferior -->
                            <div class="d-flex justify-content-between align-items-center mt-4" id="cards-controls-bottom">
                                <div id="cards-info-bottom" class="text-muted small">
                                    <!-- Info de paginação será inserida aqui -->
                                </div>
                                
                                <nav aria-label="Paginação dos cartões">
                                    <ul class="pagination pagination-sm mb-0" id="cards-pagination">
                                        <!-- Paginação será inserida aqui -->
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <!-- VISTA EM TABELA - AGORA OCULTA POR PADRÃO -->
                        <div id="vista-tabela" class="mb-4" style="display: none;">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border" id="tabela-produtos">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center column-img">Imagem</th>
                                            <th class="column-category">Categoria</th>
                                            <th>Nome produto</th>
                                            <th class="text-end">Preço</th>
                                            <th class="text-center column-stock">Stock</th>
                                            <th class="text-center column-visible">Visível</th>
                                            <th>Criado em</th>
                                            <th>Atualizado em</th>
                                            <th class="text-center column-actions">Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php 
                                        foreach($produtos as $index => $produto): 
                                            // Reutilizar variáveis já processadas
                                            $encrypted_id = $encrypted_ids[$produto->id_produto];
                                            $nome_produto = htmlspecialchars($produto->nome_produto ?? '', ENT_QUOTES, 'UTF-8');
                                            $categoria = htmlspecialchars($produto->categoria ?? '', ENT_QUOTES, 'UTF-8');
                                            $imagem = htmlspecialchars($produto->imagem ?? 'default.jpg', ENT_QUOTES, 'UTF-8');
                                            $preco = isset($produto->preco) ? number_format((float)$produto->preco, 2, ',', '.') : '0,00';
                                            $stock = (int)($produto->stock ?? 0);
                                            $visivel = ($produto->visivel ?? '0') === '1';
                                            
                                            // CORREÇÃO: Organização correta das datas na tabela
                                            $data_criado = isset($produto->criado_em) ? date('d/m/Y H:i', strtotime($produto->criado_em)) : 'N/A';
                                            $data_atualizacao = isset($produto->atualizado_em) ? date('d/m/Y H:i', strtotime($produto->atualizado_em)) : 'N/A';
                                        ?>
                                            <tr>
                                                <td class="text-center">
                                                    <div class="product-img-wrapper">
                                                        <img src="../assets/images/produtos/<?= $imagem ?>" 
                                                             class="admin_img" 
                                                             alt="<?= $nome_produto ?>"
                                                             loading="lazy"
                                                             onerror="this.src='../assets/images/produtos/default.jpg'">
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-light text-dark"><?= $categoria ?></span></td>
                                                <td class="fw-medium"><?= $nome_produto ?></td>
                                                <td class="text-end fw-bold"><?= $preco ?> Akz</td>
                                                <td class="text-center">
                                                    <?php if($stock > 0): ?>
                                                        <span class="badge bg-success-subtle text-success"><?= $stock ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-subtle text-danger">Esgotado</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($visivel): ?>
                                                        <span class="badge rounded-pill bg-success"><i class="fas fa-check me-1"></i>Sim</span>
                                                    <?php else: ?>
                                                        <span class="badge rounded-pill bg-secondary"><i class="fas fa-eye-slash me-1"></i>Não</span>
                                                    <?php endif; ?>
                                                </td>
                                                <!-- CORREÇÃO: Colunas organizadas corretamente -->
                                                <td>
                                                    <span class="small text-muted"><i class="far fa-calendar-plus me-1"></i><?= $data_criado ?></span>
                                                </td>
                                                <td>
                                                    <span class="small text-muted"><i class="far fa-clock me-1"></i><?= $data_atualizacao ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <button class="btn btn-sm btn-info text-white" 
                                                                onclick="viewProduct('<?= $encrypted_id ?>')" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Ver detalhes">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="?a=editar_produtos&p=<?= $encrypted_id ?>" 
                                                           class="btn btn-sm btn-primary" 
                                                           data-bs-toggle="tooltip" 
                                                           title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="?a=apagar_produtos&p=<?= $encrypted_id ?>" 
                                                           class="btn btn-sm btn-danger" 
                                                           data-bs-toggle="tooltip" 
                                                           title="Apagar" 
                                                           onclick="return confirm('Tem certeza que deseja apagar este produto?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Detalhes do Produto -->
<div class="modal fade" id="productDetailsModal" tabindex="-1" aria-labelledby="productDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header  text-white" style="background-color: #081d45;">
                <h5 class="modal-title" id="productDetailsModalLabel">Detalhes do Produto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="productDetailsLoader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-2">Carregando detalhes do produto...</p>
                </div>
                <div id="productDetailsContent"></div>
            </div>
            <div class="modal-footer">
                <a id="editProductBtn" href="#" class="btn " style="background-color: #081d45; color: #fff;">
                    <i class="fas fa-edit me-1"></i>Editar Produto
                </a>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<style>
    .admin_img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        border-radius: 4px;
        padding: 3px;
        border: 1px solid #eee;
        background-color: #fff;
    }

    .product-img-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-width: 70px;
    }

    .produto-card-img {
        height: 160px;
        object-fit: contain;
        padding: 10px;
        transition: transform 0.3s ease;
    }

    .produto-card-item {
        transition: box-shadow 0.3s ease, transform 0.2s ease;
        border: 2px solid #606068ff !important;
        border-radius: 8px !important;
    }

    .produto-card-item:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-3px);
        border-color: #bbc5d1ff !important;
    }

    .produto-card-item:hover .produto-card-img {
        transform: scale(1.05);
    }

    .table > thead {
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .table > tbody > tr:hover {
        background-color: #f8f9fa;
    }

    .card-badges span {
        display: inline-block;
        margin-bottom: 5px;
    }

    .alert {
        margin: 15px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
        
    #tabela-produtos_wrapper .dataTables_filter input {
        border-radius: 20px;
        padding-left: 30px;
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>');
        background-repeat: no-repeat;
        background-position: 10px center;
        background-size: 14px;
    }

    .btn-primary, .bg-primary {
        background-color: #3b7ddd !important;
        border-color: #3b7ddd !important;
    }

    .text-primary {
        color: #3b7ddd !important;
    }
    
    /* Estilos do detalhe do produto */
    #productDetailsContent img {
        max-height: 250px;
        object-fit: contain;
        border: 1px solid #eee;
        padding: 8px;
    }
    
    .modal-header.bg-primary .modal-title {
        font-weight: 600;
    }
    
    /* Estilos para controles dos cartões */
    #cards-controls-top, #cards-controls-bottom {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    
    #cards-search {
        border-radius: 20px;
        border: 1px solid #ced4da;
    }
    
    #cards-search:focus {
        border-color: #3b7ddd;
        box-shadow: 0 0 0 0.2rem rgba(59, 125, 221, 0.25);
    }
    
    .pagination-sm .page-link {
        padding: 0.4rem 0.8rem;
        font-size: 0.875rem;
    }
    
    .page-link {
        color: #3b7ddd;
        border: 1px solid #dee2e6;
    }
    
    .page-link:hover {
        color: #2c5aa0;
        background-color: #e9ecef;
        border-color: #adb5bd;
    }
    
    .page-item.active .page-link {
        background-color: #3b7ddd;
        border-color: #3b7ddd;
        color: white;
    }
    
    .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
    }
    
    @media (max-width: 768px) {
        .btn-group {
            display: flex;
            flex-direction: column;
        }
        
        .btn-group .btn {
            margin-bottom: 0.25rem;
            border-radius: 0.25rem !important;
        }
        
        #cards-controls-top, #cards-controls-bottom {
            flex-direction: column;
            gap: 10px;
        }
        
        #cards-controls-top > div, #cards-controls-bottom > div {
            justify-content: center;
        }
        
        #cards-search {
            width: 100% !important;
        }
    }
</style>

<script>
    // Classe para gerenciar a paginação dos cartões
    class CardsPagination {
        constructor() {
            this.currentPage = 1;
            this.pageSize = 12;
            this.filteredCards = [];
            this.allCards = [];
            this.searchTerm = '';
            
            this.init();
        }
        
        init() {
            this.allCards = [...document.querySelectorAll('.produto-card')];
            this.filteredCards = [...this.allCards];
            
            this.bindEvents();
            this.updateDisplay();
        }
        
        bindEvents() {
            // Mudança do tamanho da página
            document.getElementById('cards-page-size').addEventListener('change', (e) => {
                this.pageSize = parseInt(e.target.value);
                this.currentPage = 1;
                this.updateDisplay();
            });
            
            // Pesquisa
            let searchTimeout;
            document.getElementById('cards-search').addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.searchTerm = e.target.value.toLowerCase().trim();
                    this.currentPage = 1;
                    this.applyFilters();
                }, 300);
            });
        }
        
        applyFilters() {
            const categoria = document.getElementById('filtro-categoria').value;
            const visibilidade = document.getElementById('filtro-visibilidade').value;
            const stock = document.getElementById('filtro-stock').value;
            
            this.filteredCards = this.allCards.filter(card => {
                // Filtro de categoria
                if (categoria && card.dataset.categoria !== categoria) {
                    return false;
                }
                
                // Filtro de visibilidade
                if (visibilidade && card.dataset.visivel !== visibilidade) {
                    return false;
                }
                
                // Filtro de stock
                if (stock && card.dataset.stock !== stock) {
                    return false;
                }
                
                // Filtro de pesquisa
                if (this.searchTerm) {
                    const nome = card.dataset.nome;
                    const categoria = card.dataset.categoria.toLowerCase();
                    
                    if (!nome.includes(this.searchTerm) && !categoria.includes(this.searchTerm)) {
                        return false;
                    }
                }
                
                return true;
            });
            
            this.updateDisplay();
        }
        
        updateDisplay() {
            const totalItems = this.filteredCards.length;
            
            if (totalItems === 0) {
                document.getElementById('no-results-cards').style.display = 'block';
                document.getElementById('cards-container').style.display = 'none';
                document.getElementById('cards-controls-bottom').style.display = 'none';
                this.updateInfo(0, 0, 0);
                return;
            }
            
            document.getElementById('no-results-cards').style.display = 'none';
            document.getElementById('cards-container').style.display = 'flex';
            document.getElementById('cards-controls-bottom').style.display = 'flex';
            
            // Calcular paginação
            const totalPages = this.pageSize === -1 ? 1 : Math.ceil(totalItems / this.pageSize);
            
            if (this.currentPage > totalPages) {
                this.currentPage = Math.max(1, totalPages);
            }
            
            const startIndex = this.pageSize === -1 ? 0 : (this.currentPage - 1) * this.pageSize;
            const endIndex = this.pageSize === -1 ? totalItems : Math.min(startIndex + this.pageSize, totalItems);
            
            // Ocultar todos os cartões
            this.allCards.forEach(card => {
                card.style.display = 'none';
            });
            
            // Mostrar apenas os cartões da página atual
            this.filteredCards.slice(startIndex, endIndex).forEach(card => {
                card.style.display = 'block';
            });
            
            // Atualizar informações
            this.updateInfo(startIndex + 1, endIndex, totalItems);
            
            // Atualizar paginação
            this.updatePagination(totalPages);
        }
        
        updateInfo(start, end, total) {
            const info = total === 0 ? 'Nenhum produto encontrado' : 
                        `Mostrando ${start} a ${end} de ${total} produtos`;
            
            document.getElementById('cards-info').textContent = info;
            document.getElementById('cards-info-bottom').textContent = info;
        }
        
        updatePagination(totalPages) {
            const pagination = document.getElementById('cards-pagination');
            
            if (totalPages <= 1 || this.pageSize === -1) {
                pagination.innerHTML = '';
                return;
            }
            
            let html = '';
            
            // Botão anterior
            html += `<li class="page-item ${this.currentPage <= 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${this.currentPage - 1}">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                     </li>`;
            
            // Lógica para mostrar páginas
            const showPages = this.getPageNumbers(totalPages);
            
            showPages.forEach(page => {
                if (page === '...') {
                    html += `<li class="page-item disabled">
                                <span class="page-link">...</span>
                             </li>`;
                } else {
                    html += `<li class="page-item ${page === this.currentPage ? 'active' : ''}">
                                <a class="page-link" href="#" data-page="${page}">${page}</a>
                             </li>`;
                }
            });
            
            // Botão próximo
            html += `<li class="page-item ${this.currentPage >= totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${this.currentPage + 1}">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                     </li>`;
            
            pagination.innerHTML = html;
            
            // Adicionar eventos de clique
            pagination.querySelectorAll('a.page-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = parseInt(e.target.closest('a').dataset.page);
                    if (page && page !== this.currentPage) {
                        this.goToPage(page);
                    }
                });
            });
        }
        
        getPageNumbers(totalPages) {
            const current = this.currentPage;
            const pages = [];
            
            if (totalPages <= 7) {
                // Mostrar todas as páginas se forem poucas
                for (let i = 1; i <= totalPages; i++) {
                    pages.push(i);
                }
            } else {
                // Lógica para páginas com ellipsis
                if (current <= 4) {
                    for (let i = 1; i <= 5; i++) pages.push(i);
                    pages.push('...');
                    pages.push(totalPages);
                } else if (current >= totalPages - 3) {
                    pages.push(1);
                    pages.push('...');
                    for (let i = totalPages - 4; i <= totalPages; i++) pages.push(i);
                } else {
                    pages.push(1);
                    pages.push('...');
                    for (let i = current - 1; i <= current + 1; i++) pages.push(i);
                    pages.push('...');
                    pages.push(totalPages);
                }
            }
            
            return pages;
        }
        
        goToPage(page) {
            this.currentPage = page;
            this.updateDisplay();
            
            // Scroll suave para o topo dos cartões
            document.getElementById('cards-container').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }
        
        // Método público para aplicar filtros externos
        applyExternalFilters() {
            this.currentPage = 1;
            this.applyFilters();
        }
        
        // Método público para resetar pesquisa
        resetSearch() {
            document.getElementById('cards-search').value = '';
            this.searchTerm = '';
            this.applyFilters();
        }
    }

    $(document).ready(function() {
        // Inicializar tooltips de forma otimizada
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        
        // Inicializar paginação dos cartões IMEDIATAMENTE (já que agora é a vista padrão)
        const cardsPagination = new CardsPagination();
        
        // Configuração otimizada do DataTable (carregado sob demanda)
        let tableInitialized = false;
        let table = null;
        
        function initializeTable() {
            if (tableInitialized) return table;
            
            table = $('#tabela-produtos').DataTable({
                responsive: true,
                stateSave: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
                processing: true,
                deferRender: true,
                dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
                language: {
                    "decimal": "",
                    "emptyTable": "Não existem dados disponíveis na tabela",
                    "info": "Mostrando <strong>_START_</strong> a <strong>_END_</strong> de <strong>_TOTAL_</strong> registros",
                    "infoEmpty": "Não existe produto com esse nome",
                    "infoFiltered": "(Filtrado de um total de _MAX_ produtos)",
                    "infoPostFix": "",
                    "thousands": ".",
                    "lengthMenu": "Mostrar _MENU_ produtos",
                    "loadingRecords": "<div class='spinner-border text-primary' role='status'><span class='visually-hidden'>Carregando...</span></div>",
                    "processing": "<div class='spinner-border text-primary' role='status'><span class='visually-hidden'>Processando...</span></div>",
                    "search": "<i class='fas fa-search'></i>",
                    "zeroRecords": "Não foi encontrado nenhum produto",
                    "paginate": {
                        "first": "<i class='fas fa-angle-double-left'></i>",
                        "last": "<i class='fas fa-angle-double-right'></i>",
                        "next": "<i class='fas fa-angle-right'></i>",
                        "previous": "<i class='fas fa-angle-left'></i>"
                    },
                    "aria": {
                        "sortAscending": ": ativar para ordenar a coluna de forma ascendente",
                        "sortDescending": ": ativar para ordenar a coluna de forma descendente"
                    }
                },
                columnDefs: [
                    { orderable: false, targets: [0, 8] }, // Corrigido índice das ações
                    { width: '60px', targets: 0 },
                    { width: '100px', targets: 8 }
                ],
                scrollCollapse: true,
                scroller: {
                    loadingIndicator: true
                }
            });
            
            tableInitialized = true;
            return table;
        }
        
        // Otimizar alteração entre vistas
        let isChangingView = false;
        $('#toggle-view').click(function() {
            if (isChangingView) return;
            isChangingView = true;
            
            const $this = $(this);
            $this.prop('disabled', true);
            
            if ($('#vista-cards').is(':visible')) {
                // Mudando de cartões para tabela
                $('#vista-cards').fadeOut(200, function() {
                    $('#vista-tabela').fadeIn(200, function() {
                        $this.html('<i class="fas fa-th-large"></i> Ver cartões');
                        $this.prop('disabled', false);
                        isChangingView = false;
                        
                        // Inicializar tabela apenas quando necessário
                        if (!tableInitialized) {
                            initializeTable();
                        }
                    });
                });
            } else {
                // Mudando de tabela para cartões
                $('#vista-tabela').fadeOut(200, function() {
                    $('#vista-cards').fadeIn(200, function() {
                        $this.html('<i class="fas fa-table"></i> Ver tabela');
                        $this.prop('disabled', false);
                        isChangingView = false;
                    });
                });
            }
        });
        
        // Otimizar aplicação de filtros
        let filterTimeout;
        $('#aplicar-filtros').click(function() {
            clearTimeout(filterTimeout);
            const $btn = $(this);
            const originalText = $btn.html();
            
            $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Aplicando...').prop('disabled', true);
            
            filterTimeout = setTimeout(function() {
                const categoriaSelecionada = $('#filtro-categoria').val();
                const visibilidadeSelecionada = $('#filtro-visibilidade').val();
                const stockSelecionado = $('#filtro-stock').val();
                
                // Aplicar filtros nos cartões (sempre ativo)
                cardsPagination.applyExternalFilters();
                
                // Aplicar filtros na tabela (se inicializada)
                if (tableInitialized && table) {
                    table.search('').columns().search('').draw();
                    
                    if (categoriaSelecionada) {
                        table.column(1).search(categoriaSelecionada);
                    }
                    
                    if (visibilidadeSelecionada) {
                        table.column(5).search(visibilidadeSelecionada === 'sim' ? 'Sim' : 'Não');
                    }
                    
                    if (stockSelecionado === 'esgotado') {
                        table.column(4).search('Esgotado');
                    } else if (stockSelecionado === 'disponivel') {
                        table.column(4).search('^(?!.*Esgotado).*', true, false);
                    }
                    
                    table.draw();
                }
                
                $btn.html(originalText).prop('disabled', false);
            }, 100);
        });
    });
    
    // Cache para detalhes de produtos
    const productCache = new Map();
    
    // Função corrigida para visualizar detalhes do produto
    function viewProduct(productId) {
        const modal = new bootstrap.Modal(document.getElementById('productDetailsModal'));
        modal.show();
        
        $('#productDetailsLoader').show();
        $('#productDetailsContent').hide();
        $('#editProductBtn').attr('href', `?a=editar_produtos&p=${productId}`);
        
        // Verificar cache primeiro
        if (productCache.has(productId)) {
            displayProductDetails(productCache.get(productId));
            return;
        }
        
        // Buscar dados de forma otimizada
        setTimeout(function() {
            let productData = null;
            
            // Buscar primeiro nos cartões (vista ativa)
            const cards = document.querySelectorAll('.produto-card');
            for (let i = 0; i < cards.length; i++) {
                const card = cards[i];
                const actionButtons = card.querySelectorAll('button, a');
                
                for (let j = 0; j < actionButtons.length; j++) {
                    if (actionButtons[j].getAttribute('onclick')?.includes(productId) || 
                        actionButtons[j].getAttribute('href')?.includes(productId)) {
                        
                        const cardElement = card.querySelector('.produto-card-item');
                        const img = cardElement.querySelector('img');
                        const categoria = cardElement.querySelector('.badge.bg-light').textContent.trim();
                        const nome = cardElement.querySelector('.card-title').textContent.trim();
                        const preco = cardElement.querySelector('.fs-5.text-success').textContent.trim();
                        const stockBadge = cardElement.querySelector('.badge.bg-success-subtle, .badge.bg-danger-subtle');
                        const stock = stockBadge ? stockBadge.textContent.trim() : 'Esgotado';
                        const visibilidadeBadge = cardElement.querySelector('.badge.bg-secondary');
                        const visivel = visibilidadeBadge ? 'nao' : 'sim';
                        
                        // CORREÇÃO: Usar data attributes para extrair as datas corretamente
                        const data_criado = card.dataset.criadoEm || 'N/A';
                        const data_atualizacao = card.dataset.atualizadoEm || 'N/A';
                        
                        productData = {
                            imagem: img?.src || '',
                            categoria: categoria,
                            nome: nome,
                            preco: preco,
                            stock: stock,
                            visivel: visivel,
                            data_criado: data_criado,
                            data_atualizacao: data_atualizacao,
                            id: productId
                        };
                        break;
                    }
                }
                if (productData) break;
            }
            
            // Se não encontrou nos cartões, buscar na tabela (fallback)
            if (!productData) {
                const tableRows = document.querySelectorAll('#tabela-produtos tbody tr');
                for (let i = 0; i < tableRows.length; i++) {
                    const row = tableRows[i];
                    const actionsCell = row.querySelector('td:last-child');
                    
                    if (actionsCell && actionsCell.innerHTML.includes(productId)) {
                        const cells = row.querySelectorAll('td');
                        
                        // CORREÇÃO: Extrair datas das colunas corretas
                        let data_criado = 'N/A';
                        let data_atualizacao = 'N/A';
                        
                        // Coluna 6 = Criado em, Coluna 7 = Atualizado em
                        if (cells[6]) {
                            const dateElement = cells[6].querySelector('.text-muted');
                            if (dateElement) {
                                data_criado = dateElement.textContent.replace(/^\s*\S+\s/, '').trim();
                            } else {
                                data_criado = cells[6].textContent.trim();
                            }
                        }
                        
                        if (cells[7]) {
                            const dateElement = cells[7].querySelector('.text-muted');
                            if (dateElement) {
                                data_atualizacao = dateElement.textContent.replace(/^\s*\S+\s/, '').trim();
                            } else {
                                data_atualizacao = cells[7].textContent.trim();
                            }
                        }
                        
                        productData = {
                            imagem: cells[0].querySelector('img')?.src || '',
                            categoria: cells[1].textContent.trim(),
                            nome: cells[2].textContent.trim(),
                            preco: cells[3].textContent.trim(),
                            stock: cells[4].textContent.trim(),
                            visivel: cells[5].textContent.trim().includes('Sim') ? 'sim' : 'nao',
                            data_criado: data_criado,
                            data_atualizacao: data_atualizacao,
                            id: productId
                        };
                        break;
                    }
                }
            }
            
            if (productData) {
                // Armazenar no cache
                productCache.set(productId, productData);
                displayProductDetails(productData);
            } else {
                $('#productDetailsContent').html(`
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Não foi possível carregar os detalhes do produto.
                    </div>
                    <div class="text-center py-4">
                        <i class="fas fa-box fa-3x text-muted mb-3"></i>
                        <h5>Produto ID: ${productId}</h5>
                        <p class="text-muted">Tente recarregar a página ou contate o suporte.</p>
                    </div>
                `);
                $('#productDetailsLoader').hide();
                $('#productDetailsContent').fadeIn();
            }
        }, 300);
    }

    // Função corrigida para exibir detalhes do produto
    function displayProductDetails(productData) {
        // Verificar se os dados essenciais existem
        if (!productData || !productData.nome) {
            $('#productDetailsContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Dados do produto inválidos ou incompletos.
                </div>
            `);
            $('#productDetailsLoader').hide();
            $('#productDetailsContent').fadeIn();
            return;
        }
        
        const stockClass = productData.stock.includes('Esgotado') ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
        const stockText = productData.stock.includes('Esgotado') ? 'Esgotado' : productData.stock;
        const visivelClass = productData.visivel === 'sim' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary';
        const visivelText = productData.visivel === 'sim' ? 'Visível na loja' : 'Oculto da loja';
        
        const html = `
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="${productData.imagem}" 
                        class="img-fluid rounded shadow-sm" 
                        alt="${productData.nome}" 
                        loading="lazy"
                        style="max-height: 250px; object-fit: contain;">
                    <div class="mt-3">
                        <span class="badge ${stockClass} px-3 py-2 me-2">
                            <i class="fas fa-box me-1"></i>${stockText}
                        </span>  
                    </div>
                </div>
                <div class="col-md-8">
                    <h4 class="fw-bold mb-3">${productData.nome}</h4>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">CATEGORIA</label>
                                <p class="mb-0"><span class="badge bg-light text-dark px-2 py-1">${productData.categoria}</span></p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">PREÇO</label>
                                <p class="mb-0"><span class="fw-bold fs-5 text-success">${productData.preco}</span></p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">TAMANHO</label>
                                <p class="mb-0 text-primary">450 X 450</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">DATA DE CRIAÇÃO</label>
                                 <p class="mb-0"><i class="far fa-calendar-plus me-1"></i>${productData.data_criado}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">ÚLTIMA ATUALIZAÇÃO</label>
                                <p class="mb-0"><i class="far fa-clock me-1"></i>${productData.data_atualizacao}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">ID DO PRODUTO</label>
                                <p class="mb-0"><code>${productData.id}</code></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Informações do Produto</h6>
                        <div class="alert alert-light border">
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">ESTADO</small>
                                    <strong class="text-${productData.visivel === 'sim' ? 'success' : 'warning'}">${productData.visivel === 'sim' ? 'Ativo' : 'Inativo'}</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">FORMATO IMAGEM</small>
                                    <strong>PNG</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">PESO</small>
                                    <strong class="text-success">0,50 kg</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('#productDetailsContent').html(html);
        $('#productDetailsLoader').hide();
        $('#productDetailsContent').fadeIn();
    }
    

    // Aplicar filtro automático se existir parâmetro na URL
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const filtroEstoque = urlParams.get('filtro_estoque');
        
        if (filtroEstoque === 'esgotado') {
            requestAnimationFrame(() => {
                const filtroStock = document.getElementById('filtro-stock');
                if (filtroStock) {
                    filtroStock.value = 'esgotado';
                    
                    setTimeout(() => {
                        document.getElementById('aplicar-filtros')?.click();
                    }, 200);
                }
            });
        }
    });

    // Otimização para dispositivos móveis - lazy loading de imagens
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });

        // Aplicar lazy loading apenas em dispositivos móveis ou com muitos produtos
        if (window.innerWidth < 768 || document.querySelectorAll('.admin_img, .produto-card-img').length > 50) {
            document.querySelectorAll('.admin_img, .produto-card-img').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }
</script>