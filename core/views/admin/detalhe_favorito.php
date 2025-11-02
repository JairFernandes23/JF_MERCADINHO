<?php
    use core\classes\Store;
    use core\models\AdminModel;
?>
<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">
            
            <!-- BREADCRUMB -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="?a=inicio">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="?a=lista_favoritos">Favoritos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detalhes do favoritos</li>
                </ol>
            </nav>    

            <!-- CABEÇALHO -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="fas fa-heart me-2 text-danger"></i>Detalhes do Favorito</h5>
                              <div>
                                <a href="?a=lista_favoritos" class="btn btn-outline-secondary btn-sm me-2">
                                    <i class="fas fa-arrow-left me-1"></i> Voltar
                                </a>
                                <a href="?a=apagar_favorito&f=<?= Store::aesEncriptar($favorito->id_favorito) ?>" 
                                class="btn btn-outline-danger btn-sm" 
                                onclick="return confirm('Tem certeza que deseja remover este favorito?')">
                                    <i class="fas fa-trash me-1"></i> Remover do favorito
                                </a>
                                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-print me-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD PRINCIPAL COM INFORMAÇÕES DO FAVORITO -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <!-- INFORMAÇÕES DO CLIENTE -->
                    <div class="col-md-12">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-user me-2 text-success"></i>Dados do Cliente</h6>
                            <span class="badge bg-light text-dark">
                                <?php if($favorito->cliente_ativo): ?>
                                    <i class="fas fa-check text-success"></i> Ativo
                                <?php else: ?>
                                    <i class="fas fa-times text-danger"></i> Inativo
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="card-body p-4">
                            <!-- Primeira Linha: ID, Nome, Email -->
                            <div class="row g-4 mb-4">
                                <div class="col-md-1">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-id-card me-1"></i>ID
                                    </div>
                                    <div class="fw-semibold"><?= $favorito->id_cliente ?></div>
                                </div>

                                <div class="col-md-4">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-user me-1"></i>Nome Completo
                                    </div>
                                    <div class="fw-semibold"><?= $favorito->nome_completo ?></div>
                                </div>

                                <div class="col-md-7">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-envelope me-1"></i>Email
                                    </div>
                                    <div class="fw-semibold">
                                        <a href="mailto:<?= $favorito->email ?>" class="text-decoration-none text-dark">
                                            <?= $favorito->email ?>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Segunda Linha: Morada, Cidade, Telefone -->
                            <div class="row g-4 mb-4">
                                <div class="col-md-5">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>Morada
                                    </div>
                                    <div class="fw-semibold"><?= $favorito->morada ?? '<span class="text-muted">N/A</span>' ?></div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-city me-1"></i>Cidade
                                    </div>
                                    <div class="fw-semibold"><?= $favorito->cidade ?? '<span class="text-muted">N/A</span>' ?></div>
                                </div>

                                <div class="col-md-4">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-phone me-1"></i>Telefone
                                    </div>
                                    <div class="fw-semibold">
                                        <a href="tel:<?= $favorito->telefone ?>" class="text-decoration-none text-dark">
                                            <?= $favorito->telefone ?>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Terceira Linha: Botões de Ação -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex gap-2 pt-3 border-top">
                                        <a href="?a=lista_encomendas&c=<?= Store::aesEncriptar($favorito->id_cliente) ?>" 
                                            class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-shopping-cart me-1"></i>  Suas encomendas
                                        </a>
                                        <a href="?a=favoritos_por_cliente&c=<?= Store::aesEncriptar($favorito->id_cliente) ?>" 
                                            class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-heart me-1"></i> Seus favoritos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>

            <!-- GRID DE INFORMAÇÕES DETALHADAS -->
            <div class="row g-3 mb-4">

                <!-- DETALHES DO FAVORITO -->
                <div class="col-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h6 class="mb-0">
                                <i class="fas fa-info-circle me-2 text-info"></i>Informações do Favorito
                            </h6>
                        </div>
                        
                        <div class="card-body">
                            <!-- ESTATÍSTICAS E IDS - Linha Superior -->
                            <div class="row text-center mb-4 pb-3 border-bottom">
                                <!-- ID Favorito -->
                                <div class="col-md-2">
                                    <div class="d-flex flex-column align-items-center">
                                        <p class="mb-1 small text-muted">ID FAVORITO</p>
                                        <h6 class="mb-0 text-dark fw-bold"><?= $favorito->id_favorito ?></h6>
                                    </div>
                                </div>
                                
                                <!-- ID Produto -->
                                <div class="col-md-2">
                                    <div class="d-flex flex-column align-items-center">
                                        <p class="mb-1 small text-muted">ID PRODUTO</p>
                                        <h6 class="mb-0 text-dark fw-bold"><?= $favorito->id_produto ?></h6>
                                    </div>
                                </div>
                                
                                <!-- ID Cliente -->
                                <div class="col-md-2">
                                    <div class="d-flex flex-column align-items-center">
                                        <p class="mb-1 small text-muted">ID CLIENTE</p>
                                        <h6 class="mb-0 text-dark fw-bold"><?= $favorito->id_cliente ?></h6>
                                    </div>
                                </div>
                                
                                <!-- Total Favoritos do Cliente -->
                                <div class="col-md-3">
                                    <div class="d-flex flex-column align-items-center">
                                        <p class="mb-1 small text-muted">FAVORITOS CLIENTE</p>
                                        <h6 class="mb-0 text-danger fw-bold">
                                            <i class="fas fa-heart me-1"></i>
                                            <?php
                                                $admin = new AdminModel();
                                                echo $admin->total_favoritos_por_cliente($favorito->id_cliente);
                                            ?>
                                        </h6>
                                    </div>
                                </div>
                                
                                <!-- Total Favoritos do Produto -->
                                <div class="col-md-3">
                                    <div class="d-flex flex-column align-items-center">
                                        <p class="mb-1 small text-muted">FAVORITOS PRODUTO</p>
                                        <h6 class="mb-0 text-primary fw-bold">
                                            <i class="fas fa-star me-1"></i>
                                            <?php echo $admin->total_favoritos_por_produto($favorito->id_produto); ?>
                                        </h6>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!-- INFORMAÇÕES DETALHADAS - Linha Inferior -->
                            <div class="row align-items-center">
                                <!-- Data de Criação -->
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-plus fa-2x text-primary me-3"></i>
                                        <div>
                                            <p class="mb-0 small text-muted">Data de Criação</p>
                                            <p class="mb-0 fw-semibold">
                                                <?= date('d/m/Y', strtotime($favorito->criado_em)) ?>
                                                <span class="text-muted small">às <?= date('H:i', strtotime($favorito->criado_em)) ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Tempo Decorrido -->
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock fa-2x text-warning me-3"></i>
                                        <div>
                                            <p class="mb-0 small text-muted">Tempo Decorrido</p>
                                            <p class="mb-0 fw-semibold">
                                                <?php
                                                    $data_criacao = new DateTime($favorito->criado_em);
                                                    $data_atual = new DateTime();
                                                    $intervalo = $data_criacao->diff($data_atual);
                                                    
                                                    if ($intervalo->days == 0) {
                                                        echo "Hoje";
                                                    } elseif ($intervalo->days == 1) {
                                                        echo "1 dia";
                                                    } else {
                                                        echo $intervalo->days . " dias";
                                                    }
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Geral -->
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-toggle-on fa-2x text-success me-3"></i>
                                        <div>
                                            <p class="mb-0 small text-muted">Status Geral</p>
                                            <div>
                                                <?php if ($favorito->cliente_ativo && $favorito->produto_visivel == 'sim'): ?>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Ativo
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Inativo
                                                    </span>
                                                    <?php if (!$favorito->cliente_ativo): ?>
                                                        <span class="small text-muted ms-1">(Cliente inativo)</span>
                                                    <?php endif; ?>
                                                    <?php if ($favorito->produto_visivel != 'sim'): ?>
                                                        <span class="small text-muted ms-1">(Produto não visível)</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- INFORMAÇÕES DO PRODUTO -->
                <div class="col-12 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-box me-2 text-warning"></i>Dados do Produto</h6>
                            <div>
                                <?php if($favorito->produto_visivel == 'sim'): ?>
                                    <span class="badge bg-success me-1"><i class="fas fa-eye"></i> Visível</span>
                                <?php else: ?>
                                    <span class="badge bg-danger me-1"><i class="fas fa-eye-slash"></i> Oculto</span>
                                <?php endif; ?>
                                <?php if($favorito->stock > 0): ?>
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Em Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Esgotado</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <!-- IMAGEM DO PRODUTO -->
                                <div class="col-md-3 col-lg-2 text-center mb-3 mb-md-0">
                                    <img src="assets/images/produtos/<?= $favorito->imagem ?>" 
                                        alt="<?= $favorito->nome_produto ?>" 
                                        class="img-fluid rounded border p-2" 
                                        style="max-height: 150px; object-fit: contain;">
                                </div>
                                
                                <!-- INFORMAÇÕES PRINCIPAIS DO PRODUTO -->
                                <div class="col-md-9 col-lg-10">
                                    <div class="row g-3">
                                        <!-- Coluna 1: Identificação -->
                                        <div class="col-md-6 col-lg-5">
                                            <div class="mb-3">
                                                <small class="text-muted d-block"><i class="fas fa-hashtag me-1"></i>ID Produto</small>
                                                <span class="fw-semibold"><?= $favorito->id_produto ?></span>
                                            </div>
                                            <div class="mb-3">
                                                <small class="text-muted d-block"><i class="fas fa-tag me-1"></i>Nome</small>
                                                <span class="fw-semibold"><?= $favorito->nome_produto ?></span>
                                            </div>
                                        </div>
                                        
                                        <!-- Coluna 2: Categoria e Preço -->
                                        <div class="col-md-6 col-lg-4">
                                            <div class="mb-3">
                                                <small class="text-muted d-block"><i class="fas fa-list me-1"></i>Categoria</small>
                                                <span class="badge bg-secondary"><?= $favorito->categoria ?></span>
                                            </div>
                                            <div class="mb-3">
                                                <small class="text-muted d-block"><i class="fas fa-money-bill-wave me-1"></i>Preço</small>
                                                <span class="text-success fw-bold fs-5"><?= number_format($favorito->preco, 2, ',', '.') ?> Akz</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Coluna 3: Stock -->
                                        <div class="col-md-6 col-lg-3">
                                            <div class="mb-3">
                                                <small class="text-muted d-block"><i class="fas fa-boxes me-1"></i>Stock Disponível</small>
                                                <?php if($favorito->stock > 10): ?>
                                                    <span class="badge bg-success"><?= $favorito->stock ?> unidades</span>
                                                <?php elseif($favorito->stock > 0): ?>
                                                    <span class="badge bg-warning text-dark"><?= $favorito->stock ?> unidades</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Esgotado</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Coluna 4: Descrição -->
                                        <div class="col-md-6 col-lg-10">
                                            <div class="mb-3">
                                               <small class="text-muted d-block mb-1"><i class="fas fa-align-left me-1"></i>Descrição</small>
                                                <p class="mb-0 small text-secondary"><?= $favorito->descricao ?? '<span class="text-muted fst-italic">Sem descrição disponível</span>' ?></p>
                                            </div>
                                        </div>
                                        
                                        <!-- Coluna 5: Ação -->
                                        <div class="col-md-2 d-flex align-items-center">
                                            <a href="?a=editar_produtos&p=<?= Store::aesEncriptar($favorito->id_produto) ?>" 
                                            class="btn btn-sm btn-warning w-100">
                                                <i class="fas fa-edit me-1"></i> Editar Produto
                                            </a>
                                        </div>
                                    </div>         
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 12px 20px;
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }
    
    .table-sm td {
        padding: 8px 0;
    }
    
    .breadcrumb-custom {
        background-color: transparent;
        padding: 0;
        margin-bottom: 20px;
    }
    
    @media print {
        .btn, .breadcrumb {
            display: none !important;
        }
    }
</style>

<script>
    // Animação suave ao carregar
    $(document).ready(function() {
        $('.card').hide().fadeIn(600);
        
        // Tooltip
        $('[title]').tooltip();
    });
</script>