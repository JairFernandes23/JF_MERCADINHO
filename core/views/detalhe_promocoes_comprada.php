<?php
use core\classes\Store;

// Verificar se o cliente está logado
if (!Store::clienteLogado()) {
    Store::redirect('login');
    return;
}

// Dados da compra promocional (passados pelo controller)
$compra = $compra_promocional;
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="?a=inicio">Início</a></li>
            <li class="breadcrumb-item"><a href="?a=minhas_promocoes">Minhas Promoções</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detalhes da Compra</li>
        </ol>
    </nav>

    <!-- Cabeçalho -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="mb-2">
                        <i class="fas fa-tag me-2 text-danger"></i>
                        Detalhes da Compra Promocional
                    </h2>
                    <p class="text-muted mb-0">
                        Informações completas sobre sua compra com desconto
                    </p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="?a=minhas_promocoes" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Badge de Desconto Destacado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-danger text-white border-0 shadow">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2">
                                <i class="fas fa-fire me-2"></i>
                                Você economizou <?= number_format($compra->desconto_percentual, 0) ?>% nesta compra!
                            </h3>
                            <p class="mb-0 opacity-75">
                                Esta compra foi feita durante uma promoção especial
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="display-4 fw-bold">
                                <?= number_format($compra->valor_economizado, 2, ',', '.') ?> Akz
                            </div>
                            <small class="opacity-75">economizados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informações do Produto -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-box me-2"></i>
                        Informações do Produto
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <?php if($compra->imagem): ?>
                                <img src="assets/images/produtos/<?= $compra->imagem ?>" 
                                     class="img-fluid rounded shadow-sm" 
                                     alt="<?= $compra->nome_produto ?>"
                                     style="max-height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="placeholder-image">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <h4 class="mb-3"><?= $compra->nome_produto ?></h4>
                            
                            <div class="product-details">
                                <div class="detail-row">
                                    <span class="detail-label">
                                        <i class="fas fa-tag me-2 text-muted"></i>Categoria:
                                    </span>
                                    <span class="detail-value">
                                        <span class="badge bg-secondary"><?= $compra->categoria ?></span>
                                    </span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">
                                        <i class="fas fa-boxes me-2 text-muted"></i>Quantidade:
                                    </span>
                                    <span class="detail-value">
                                        <strong><?= $compra->quantidade ?> unidade<?= $compra->quantidade > 1 ? 's' : '' ?></strong>
                                    </span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">
                                        <i class="fas fa-calendar me-2 text-muted"></i>Data da compra:
                                    </span>
                                    <span class="detail-value">
                                        <?= date('d/m/Y', strtotime($compra->data_compra)) ?> às <?= date('H:i', strtotime($compra->data_compra)) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalhes da Promoção -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-percentage me-2"></i>
                        Detalhes da Promoção
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-icon bg-danger">
                                    <i class="fas fa-percent"></i>
                                </div>
                                <div class="info-content">
                                    <small class="text-muted d-block">Desconto Aplicado</small>
                                    <h4 class="mb-0 text-danger"><?= number_format($compra->desconto_percentual, 0) ?>%</h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-icon bg-success">
                                    <i class="fas fa-piggy-bank"></i>
                                </div>
                                <div class="info-content">
                                    <small class="text-muted d-block">Total Economizado</small>
                                    <h4 class="mb-0 text-success"><?= number_format($compra->valor_economizado, 2, ',', '.') ?> Akz</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if(isset($compra->data_inicio) && isset($compra->data_fim)): ?>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Período da promoção:</strong> 
                        <?= date('d/m/Y', strtotime($compra->data_inicio)) ?> até <?= date('d/m/Y', strtotime($compra->data_fim)) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Informações da Encomenda -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Informações da Encomenda
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Código da Encomenda</label>
                            <div>
                                <span class="badge bg-primary fs-6"><?= $compra->codigo_encomenda ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Estado</label>
                            <div>
                                <?php
                                $badge_class = 'secondary';
                                switch($compra->estado_encomenda) {
                                    case 'PENDENTE': $badge_class = 'warning'; break;
                                    case 'EM PROCESSAMENTO': $badge_class = 'info'; break;
                                    case 'ENVIADA': $badge_class = 'primary'; break;
                                    case 'CONCLUIDA': $badge_class = 'success'; break;
                                    case 'CANCELADA': $badge_class = 'danger'; break;
                                }
                                ?>
                                <span class="badge bg-<?= $badge_class ?> fs-6"><?= $compra->estado_encomenda ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="?a=detalhe_encomenda&id=<?= Store::aesEncriptar($compra->id_encomenda) ?>" 
                           class="btn btn-outline-primary w-100">
                            <i class="fas fa-eye me-2"></i>Ver Detalhes Completos da Encomenda
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumo Financeiro -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        Resumo Financeiro
                    </h5>
                </div>
                <div class="card-body">
                    <div class="price-breakdown">
                        <!-- Preço Original -->
                        <div class="price-item">
                            <span class="price-label">Preço Original</span>
                            <span class="price-value text-muted">
                                <?= number_format($compra->preco_original * $compra->quantidade, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                        
                        <!-- Desconto -->
                        <div class="price-item discount">
                            <span class="price-label text-danger">
                                <i class="fas fa-tag me-1"></i>Desconto (<?= number_format($compra->desconto_percentual, 0) ?>%)
                            </span>
                            <span class="price-value text-danger">
                                -<?= number_format($compra->valor_economizado, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                        
                        <hr class="my-3">
                        
                        <!-- Total Pago -->
                        <div class="price-item total">
                            <span class="price-label">Você Pagou</span>
                            <span class="price-value text-primary">
                                <?= number_format($compra->preco_com_desconto * $compra->quantidade, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                    </div>
                    
                    <!-- Card de Economia -->
                    <div class="savings-card">
                        <div class="savings-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <div class="savings-content">
                            <small class="d-block mb-1">Você Economizou</small>
                            <h3 class="mb-0 text-success">
                                <?= number_format($compra->valor_economizado, 2, ',', '.') ?> Akz
                            </h3>
                        </div>
                    </div>
                    
                    <!-- Detalhamento por Unidade -->
                    <?php if($compra->quantidade > 1): ?>
                    <div class="unit-details mt-3">
                        <small class="text-muted d-block mb-2">Detalhamento por unidade:</small>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">Preço original:</span>
                            <span class="small text-muted text-decoration-line-through">
                                <?= number_format($compra->preco_original, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">Preço promocional:</span>
                            <span class="small text-primary fw-bold">
                                <?= number_format($compra->preco_com_desconto, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="small">Economia/unidade:</span>
                            <span class="small text-success fw-bold">
                                <?= number_format($compra->preco_original - $compra->preco_com_desconto, 2, ',', '.') ?> Akz
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Ações -->
            <div class="d-grid gap-2 mt-3">
                <a href="?a=minhas_promocoes" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Histórico
                </a>
                <a href="?a=loja" class="btn btn-primary">
                    <i class="fas fa-store me-2"></i>Ver Mais Promoções
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Estilos -->
<style>
    .placeholder-image {
        width: 200px;
        height: 200px;
        background: #f8f9fa;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dee2e6;
        font-size: 4rem;
        margin: 0 auto;
    }
    
    .product-details {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .detail-label {
        font-weight: 500;
        color: #6c757d;
    }
    
    .detail-value {
        font-weight: 600;
    }
    
    .info-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 8px;
        height: 100%;
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }
    
    .info-content {
        flex: 1;
    }
    
    .price-breakdown {
        font-size: 1rem;
    }
    
    .price-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
    }
    
    .price-item.discount {
        background: #fff3cd;
        margin: 0 -1rem;
        padding: 0.75rem 1rem;
        border-radius: 6px;
    }
    
    .price-item.total {
        font-size: 1.25rem;
        font-weight: bold;
    }
    
    .savings-card {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .savings-icon {
        width: 60px;
        height: 60px;
        background: rgba(40, 167, 69, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #28a745;
    }
    
    .unit-details {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 6px;
    }
    
    @media (max-width: 991px) {
        .sticky-top {
            position: relative !important;
            top: 0 !important;
        }
    }
</style>