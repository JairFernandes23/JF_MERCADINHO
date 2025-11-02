<?php use core\classes\Store; ?>

<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">
            
            <!-- CARTÃO PRINCIPAL -->
            <div class="card shadow-sm mb-4">
                
                <!-- CABEÇALHO-->
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Compras Promocionais</h5>
                    <div class="btn-group btn-group-sm">
                        <a href="?a=exportar_compras_promocionais<?= isset($filtros_ativos) && !empty($filtros_ativos) ? '&' . http_build_query($filtros_ativos) : '' ?>" 
                           class="btn btn-success">
                            <i class="fas fa-file-excel me-1"></i>Exportar
                        </a>
                        <a href="?a=graficos_compras_promocionais" class="btn btn-primary">
                            <i class="fas fa-chart-line me-1"></i>Gráficos
                        </a>
                        <button class="btn btn-outline-secondary" id="refresh-table">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">

                    <!-- CARTÕES DE ESTATÍSTICAS (COMPACTOS) -->
                    <div class="row mb-3 g-2">
                        <div class="col-md-3 col-6">
                            <div class="card border-0 bg-primary bg-opacity-10 text-primary">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="d-block mb-1">Total Compras</small>
                                            <h4 class="mb-0"><?= number_format($estatisticas->total_compras ?? 0, 0, ',', '.') ?></h4>
                                        </div>
                                        <i class="fas fa-shopping-cart fa-lg opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 bg-success bg-opacity-10 text-success">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="d-block mb-1">Economia Total</small>
                                            <h4 class="mb-0"><?= number_format($estatisticas->economia_total_clientes ?? 0, 2, ',', '.') ?> Akz</h4>
                                        </div>
                                        <i class="fas fa-dollar-sign fa-lg opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 bg-info bg-opacity-10 text-info">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="d-block mb-1">Clientes Únicos</small>
                                            <h4 class="mb-0"><?= number_format($estatisticas->total_clientes ?? 0, 0, ',', '.') ?></h4>
                                        </div>
                                        <i class="fas fa-users fa-lg opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 bg-warning bg-opacity-10 text-warning">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="d-block mb-1">Desconto Médio</small>
                                            <h4 class="mb-0"><?= number_format($estatisticas->desconto_medio ?? 0, 1, ',', '.') ?>%</h4>
                                        </div>
                                        <i class="fas fa-percent fa-lg opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FILTROS DE PESQUISA (COMPACTOS) -->
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body p-3">
                            <form method="GET" action="">
                                <input type="hidden" name="a" value="compras_promocionais">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2">
                                        <label class="form-label small text-muted mb-1">Data Início</label>
                                        <input type="date" name="data_inicio" class="form-control form-control-sm" 
                                               value="<?= $_GET['data_inicio'] ?? '' ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small text-muted mb-1">Data Fim</label>
                                        <input type="date" name="data_fim" class="form-control form-control-sm" 
                                               value="<?= $_GET['data_fim'] ?? '' ?>">
                                    </div>
                                    <div class="col-md-5">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white">
                                                <i class="fas fa-search text-muted"></i>
                                            </span>
                                            <input type="text" id="custom-search" class="form-control" placeholder="Pesquisar...">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                                <i class="fas fa-search me-1"></i>Filtrar
                                            </button>
                                            <a href="?a=compras_promocionais" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-redo-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php if(empty($compras)): ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-inbox me-3 fa-2x"></i>
                            <div>
                                <strong>Sem compras promocionais</strong>
                                <p class="mb-0">Não existem compras promocionais registradas no sistema.</p>
                            </div>
                        </div>
                    <?php else: ?>

                        <!-- TABELA DE COMPRAS (COMPACTA) -->
                        <div class="table-responsive rounded">
                            <table class="table table-hover table-sm table-striped mb-0" id="tabela-compras">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-2">Cliente</th>
                                        <th>Produto</th>
                                        <th class="text-center">Qtd.</th>
                                        <th class="text-end">Preço</th>
                                        <th class="text-center">Desc.</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Economia</th>
                                        <th class="text-center">Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($compras as $compra): ?>
                                    <tr class="align-middle" style="font-size: 0.875rem;">
                                        <!-- COLUNA CLIENTE -->
                                        <td class="ps-2">
                                            <div class="fw-semibold"><?= $compra->nome_completo ?></div>
                                            <small class="text-muted d-block"><?= $compra->email ?></small>
                                        </td>
                                        
                                        <!-- COLUNA PRODUTO -->
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if(!empty($compra->imagem)): ?>
                                                <img src="<?= BASE_URL ?>public/assets/images/produtos/ <?= $compra->imagem ?>" 
                                                     alt="<?= $compra->nome_produto ?>"
                                                     class="rounded"
                                                     style="width: 32px; height: 32px; object-fit: cover;">
                                                <?php endif; ?>
                                                <div>
                                                    <div><?= $compra->nome_produto ?></div>
                                                    <small class="badge bg-secondary" style="font-size: 0.65rem;"><?= $compra->categoria ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- COLUNA QUANTIDADE -->
                                        <td class="text-center">
                                            <strong><?= $compra->quantidade ?></strong>
                                        </td>
                                        
                                        <!-- COLUNA PREÇO ORIGINAL -->
                                        <td class="text-end">
                                            <small class="text-muted text-decoration-line-through d-block">
                                                <?= number_format($compra->preco_original, 2, ',', '.') ?>
                                            </small>
                                        </td>
                                        
                                        <!-- COLUNA DESCONTO -->
                                        <td class="text-center">
                                            <span class="badge bg-danger" style="font-size: 0.7rem;">
                                                -<?= number_format($compra->desconto_percentual, 0) ?>%
                                            </span>
                                        </td>
                                        
                                        <!-- COLUNA PREÇO FINAL -->
                                        <td class="text-end">
                                            <div class="fw-bold text-success">
                                                <?= number_format($compra->preco_com_desconto * $compra->quantidade, 2, ',', '.') ?>
                                            </div>
                                        </td>
                                        
                                        <!-- COLUNA ECONOMIA -->
                                        <td class="text-end">
                                            <span class="badge bg-success" style="font-size: 0.7rem;">
                                                +<?= number_format($compra->valor_economizado, 2, ',', '.') ?>
                                            </span>
                                        </td>
                                        
                                        <!-- COLUNA DATA -->
                                        <td class="text-center">
                                            <small>
                                                <div><?= date('d/m/Y', strtotime($compra->data_compra)) ?></div>
                                                <div class="text-muted"><?= date('H:i', strtotime($compra->data_compra)) ?></div>
                                            </small>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TOP CLIENTES E PRODUTOS (COMPACTOS) -->
            <div class="row g-3">
                <!-- TOP 10 CLIENTES -->
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-2">
                            <h6 class="mb-0"><i class="fas fa-trophy me-2 text-warning"></i>Top 10 Clientes</h6>
                        </div>
                        <div class="card-body p-2">
                            <div class="list-group list-group-flush">
                                <?php foreach($top_clientes as $index => $cliente): ?>
                                <div class="list-group-item border-0 px-2 py-2">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-<?= $index < 3 ? 'warning' : 'secondary' ?> rounded-circle me-2" 
                                              style="width: 24px; height: 24px; line-height: 16px; font-size: 0.75rem;">
                                            <?= $index + 1 ?>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold" style="font-size: 0.875rem;"><?= $cliente->nome_completo ?></div>
                                            <small class="text-muted"><?= $cliente->total_compras_promocionais ?> compras</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-success fw-bold" style="font-size: 0.875rem;">
                                                <?= number_format($cliente->economia_total, 2, ',', '.') ?> Akz
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOP 10 PRODUTOS -->
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-2">
                            <h6 class="mb-0"><i class="fas fa-box me-2 text-primary"></i>Top 10 Produtos</h6>
                        </div>
                        <div class="card-body p-2">
                            <div class="list-group list-group-flush">
                                <?php foreach($top_produtos as $index => $produto): ?>
                                <div class="list-group-item border-0 px-2 py-2">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-<?= $index < 3 ? 'primary' : 'secondary' ?> rounded-circle me-2" 
                                              style="width: 24px; height: 24px; line-height: 16px; font-size: 0.75rem;">
                                            <?= $index + 1 ?>
                                        </span>
                                        <?php if(!empty($produto->imagem)): ?>
                                        <img src="<?= BASE_URL ?>assets/images/produtos/<?= $produto->imagem ?>" 
                                             alt="<?= $produto->nome_produto ?>"
                                             class="rounded me-2"
                                             style="width: 32px; height: 32px; object-fit: cover;">
                                        <?php endif; ?>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold" style="font-size: 0.875rem;"><?= $produto->nome_produto ?></div>
                                            <small class="text-muted"><?= $produto->total_vendido ?> unidades</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-primary fw-bold" style="font-size: 0.875rem;">
                                                <?= number_format($produto->receita_gerada, 2, ',', '.') ?> Akz
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS OTIMIZADO E COMPACTO -->
<style>
    /* Card styling compacto */
    .card {
        border-radius: 0.375rem;
        border: 1px solid rgba(0,0,0,0.08);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    
    /* Table styling compacto */
    #tabela-compras {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tabela-compras thead th {
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.5rem 0.5rem;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
    }
    
    #tabela-compras tbody td {
        padding: 0.5rem 0.5rem;
        vertical-align: middle;
    }
    
    #tabela-compras tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    /* Badge styling compacto */
    .badge {
        padding: 0.25em 0.5em;
        font-weight: 500;
    }
    
    /* Focus styling */
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }
    
    /* DataTables custom styling */
    .dataTables_wrapper .dataTables_length, 
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 0.75rem;
        font-size: 0.875rem;
    }
    
    .dataTables_wrapper .dataTables_info {
        padding-top: 0.75rem;
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 0.75rem;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    /* List group items compactos */
    .list-group-item {
        transition: background-color 0.15s ease;
    }
    
    .list-group-item:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table {
            font-size: 0.75rem;
        }
        
        #tabela-compras thead th {
            font-size: 0.7rem;
            padding: 0.4rem 0.3rem;
        }
        
        #tabela-compras tbody td {
            padding: 0.4rem 0.3rem;
        }
        
        .card-body {
            padding: 0.75rem;
        }
    }
    
    /* Otimização de espaçamento */
    .gap-2 {
        gap: 0.5rem !important;
    }
    
    /* Reduzir padding geral */
    .p-3 {
        padding: 0.75rem !important;
    }
    
    /* Texto menor em mobile */
    @media (max-width: 576px) {
        h4 {
            font-size: 1.25rem;
        }
        
        h5 {
            font-size: 1rem;
        }
        
        h6 {
            font-size: 0.875rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Inicializar DataTable com configurações compactas
        const dataTable = $('#tabela-compras').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Nenhum dado disponível",
                "info": "_START_ a _END_ de _TOTAL_",
                "infoEmpty": "Sem compras",
                "infoFiltered": "(filtrado de _MAX_)",
                "lengthMenu": "_MENU_ por página",
                "loadingRecords": "Carregando...",
                "processing": "Processando...",
                "search": "Procurar:",
                "zeroRecords": "Nenhuma compra encontrada",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"top"l>rt<"bottom"ip>',
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            ordering: true,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [4] }, // Desabilitar ordenação no desconto
            ],
            order: [[7, 'desc']], // Ordenar por data (decrescente)
            drawCallback: function() {
                // Manter tabela compacta após redraw
                $(this).addClass('table-sm');
            }
        });
        
        // Função de pesquisa customizada
        $('#custom-search').on('keyup', function() {
            dataTable.search(this.value).draw();
        });
        
        // Atualizar tabela
        $('#refresh-table').click(function() {
            location.reload();
        });
        
        // Inicializar tooltips
        $('[title]').tooltip();
    });
</script>