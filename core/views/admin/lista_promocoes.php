<?php use core\classes\Store; ?>

<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">
            
            <!-- CARTÃO DE LISTA DE PROMOÇÕES -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Gerenciar Promoções</h5>
                    <div class="btn-group btn-group-sm">
                        <a href="?a=adicionar_promocao" class="btn btn-danger">
                            <i class="fas fa-plus me-2"></i>Nova Promoção
                        </a>
                        <button class="btn btn-outline-secondary" id="refresh-table">
                            <i class="fas fa-sync-alt me-1"></i> Atualizar
                        </button>
                    </div>
                </div>
                
                <div class="card-body">

                    <!-- CARTÕES DE RESUMO DE ESTATÍSTICAS -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-success bg-opacity-10 text-success">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Promoções Ativas</h6>
                                        <h3 class="mb-0"><?= $total_promocoes_ativas ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-chart-line fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-primary bg-opacity-10 text-primary">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total de Promoções</h6>
                                        <h3 class="mb-0"><?= count($promocoes) ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-tags fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <?php if(empty($promocoes)): ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-tags me-3 fa-2x"></i>
                            <div>
                                <strong>Sem promoções disponíveis</strong>
                                <p class="mb-0">Não existem promoções cadastradas no sistema.</p>
                            </div>
                        </div>
                        <div class="text-center py-3">
                            <a href="?a=adicionar_promocao" class="btn btn-danger">
                                <i class="fas fa-plus me-2"></i>Criar Primeira Promoção
                            </a>
                        </div>
                    <?php else: ?>

                        <!-- PESQUISA E FILTRO DE CONTROLE -->
                        <div class="row mb-4 align-items-end">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="custom-search" class="form-control" placeholder="Pesquisar promoção...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="filter-status" class="form-label small text-muted mb-1">Filtrar por estado</label>
                                <select class="form-select" id="filter-status">
                                    <option value="">Todos os estados</option>
                                    <option value="Ativa">Ativas</option>
                                    <option value="Agendada">Agendadas</option>
                                    <option value="Expirada">Expiradas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter-desconto" class="form-label small text-muted mb-1">Filtrar por desconto</label>
                                <select class="form-select" id="filter-desconto">
                                    <option value="">Todos os descontos</option>
                                    <option value="0-25">0% - 25%</option>
                                    <option value="25-50">25% - 50%</option>
                                    <option value="50-100">50% - 100%</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-end">
                                <button class="btn btn-outline-secondary" id="reset-filters">
                                    <i class="fas fa-redo-alt me-1"></i> Limpar
                                </button>
                            </div>
                        </div>

                        <!-- MENSAGENS DE ALERTAS -->
                        <?php if(isset($_SESSION['erro'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?= $_SESSION['erro'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                <?php unset($_SESSION['erro']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['sucesso'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= $_SESSION['sucesso'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                <?php unset($_SESSION['sucesso']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- TABELA DE PROMOÇÕES -->
                        <div class="table-responsive rounded">
                            <table class="table table-hover table-striped" id="tabela-promocoes">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Produto</th>
                                        <th class="text-center">Desconto</th>
                                        <th class="text-end">Preço Original</th>
                                        <th class="text-end">Preço Promocional</th>
                                        <th class="text-center">Período</th>
                                        <th class="text-center">Dias Restantes</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($promocoes as $promocao): ?>
                                        <?php
                                        // Calcular dias restantes
                                        $dias_restantes = ceil((strtotime($promocao->data_fim) - time()) / 86400);
                                        ?>
                                        <tr class="align-middle">
                                            <!-- COLUNA DE PRODUTO -->
                                            <td>
                                                <div class="ps-2">
                                                    <div class="fw-bold"><?= $promocao->nome_produto ?></div>
                                                    <?php if(!empty($promocao->categoria)): ?>
                                                        <div class="small text-muted">
                                                            <i class="fas fa-folder me-1"></i><?= $promocao->categoria ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            
                                            <!-- COLUNA DE DESCONTO -->
                                            <td class="text-center">
                                                <span class="badge bg-danger rounded-pill">
                                                    -<?= number_format($promocao->desconto_percentual, 0) ?>%
                                                </span>
                                            </td>
                                            
                                            <!-- COLUNA DE PREÇO ORIGINAL -->
                                            <td class="text-end">
                                                <span class="text-muted text-decoration-line-through">
                                                    <?= number_format($promocao->preco, 2, ',', '.') ?> Akz
                                                </span>
                                            </td>
                                            
                                            <!-- COLUNA DE PREÇO PROMOCIONAL -->
                                            <td class="text-end">
                                                <div class="fw-bold text-danger">
                                                    <?= number_format($promocao->preco_com_desconto, 2, ',', '.') ?> Akz
                                                </div>
                                                <small class="text-success">
                                                    Economiza: <?= number_format($promocao->preco - $promocao->preco_com_desconto, 2, ',', '.') ?> Akz
                                                </small>
                                            </td>
                                            
                                            <!-- COLUNA DE PERÍODO -->
                                            <td class="text-center">
                                                <div class="small">
                                                    <div><i class="fas fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($promocao->data_inicio)) ?></div>
                                                    <div class="text-muted">até</div>
                                                    <div><i class="fas fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($promocao->data_fim)) ?></div>
                                                </div>
                                            </td>
                                            
                                            <!-- NOVA COLUNA DE DIAS RESTANTES -->
                                            <td class="text-center">
                                                <?php if($promocao->status_promocao == 'Expirada' || $dias_restantes < 0): ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-ban me-1"></i>Expirada
                                                    </span>
                                                <?php elseif($promocao->status_promocao == 'Agendada'): ?>
                                                    <?php 
                                                    $dias_ate_inicio = ceil((strtotime($promocao->data_inicio) - time()) / 86400);
                                                    ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-clock me-1"></i>Em <?= $dias_ate_inicio ?> dia(s)
                                                    </span>
                                                <?php else: ?>
                                                    <?php if($dias_restantes == 0): ?>
                                                        <span class="badge bg-danger pulse-animation">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>Último dia!
                                                        </span>
                                                    <?php elseif($dias_restantes <= 3): ?>
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-hourglass-end me-1"></i><?= $dias_restantes ?> dia(s)
                                                        </span>
                                                    <?php elseif($dias_restantes <= 7): ?>
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-hourglass-half me-1"></i><?= $dias_restantes ?> dia(s)
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-hourglass-start me-1"></i><?= $dias_restantes ?> dia(s)
                                                        </span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <!-- COLUNA DE ESTADO -->
                                            <td class="text-center">
                                                <?php
                                                $status_class = '';
                                                $status_icon = '';
                                                
                                                switch($promocao->status_promocao) {
                                                    case 'Ativa':
                                                        $status_class = 'bg-success';
                                                        $status_icon = 'fa-check-circle';
                                                        break;
                                                    case 'Agendada':
                                                        $status_class = 'bg-info';
                                                        $status_icon = 'fa-clock';
                                                        break;
                                                    case 'Expirada':
                                                        $status_class = 'bg-secondary';
                                                        $status_icon = 'fa-times-circle';
                                                        break;
                                                    default:
                                                        $status_class = 'bg-warning';
                                                        $status_icon = 'fa-pause-circle';
                                                }
                                                ?>
                                                <span class="badge <?= $status_class ?> rounded-pill">
                                                    <i class="fas <?= $status_icon ?> me-1"></i>
                                                    <?= $promocao->status_promocao ?>
                                                </span>
                                            </td>
                                            
                                            <!-- COLUNA DE AÇÕES -->
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="?a=editar_promocao&id=<?= Store::aesEncriptar($promocao->id_promocao) ?>" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <?php if($promocao->ativo == 1): ?>
                                                        <a href="?a=desativar_promocao&id=<?= Store::aesEncriptar($promocao->id_promocao) ?>" 
                                                           class="btn btn-sm btn-warning" 
                                                           title="Desativar"
                                                           onclick="return confirm('Deseja desativar esta promoção?')">
                                                            <i class="fas fa-pause"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="?a=ativar_promocao&id=<?= Store::aesEncriptar($promocao->id_promocao) ?>" 
                                                           class="btn btn-sm btn-success" 
                                                           title="Ativar"
                                                           onclick="return confirm('Deseja ativar esta promoção?')">
                                                            <i class="fas fa-play"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <a href="?a=apagar_promocao&id=<?= Store::aesEncriptar($promocao->id_promocao) ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       title="Apagar"
                                                       onclick="return confirm('Tem certeza que deseja apagar esta promoção?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS MELHORADO -->
<style>
    /* Card styling */
    .card {
        border-radius: 0.5rem;
        border: 1px solid rgba(0,0,0,0.08);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    
    /* Stats cards */
    .stats-icon {
        opacity: 0.7;
    }
    
    /* Table styling */
    #tabela-promocoes {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tabela-promocoes thead th {
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    
    #tabela-promocoes tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    /* Badge styling */
    .badge.rounded-pill {
        padding: 0.4em 0.8em;
        font-weight: 500;
    }
    
    /* Animação para último dia */
    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.05);
            opacity: 0.8;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    /* Focus styling */
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    
    /* DataTables custom styling */
    .dataTables_wrapper .dataTables_length, 
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 1rem;
    }
    
    .dataTables_wrapper .dataTables_info {
        padding-top: 1rem;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table {
            font-size: 0.875rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Inicializar DataTable com opções aprimoradas
        const dataTable = $('#tabela-promocoes').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Nenhum dado disponível na tabela",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ promoções",
                "infoEmpty": "Não existem promoções para mostrar",
                "infoFiltered": "(Filtrado de um total de _MAX_ promoções)",
                "infoPostFix": "",
                "thousands": ".",
                "lengthMenu": "Mostrar _MENU_ promoções por página",
                "loadingRecords": "A carregar...",
                "processing": "A processar...",
                "search": "Procurar:",
                "zeroRecords": "Não foi encontrada nenhuma promoção",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"top"l>rt<"bottom"ip>',
            pageLength: 5,
            lengthMenu: [[5, 8, 15, 25, -1], [5, 8, 15, 25, "Todos"]],
            ordering: true,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [7] }, // Desabilitar ordenação na coluna de ações
                { 
                    targets: 5, // Coluna de dias restantes
                    type: 'num',
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            // Extrair número de dias para ordenação
                            const match = data.match(/(\d+)\s*dia/);
                            return match ? parseInt(match[1]) : -1;
                        }
                        return data;
                    }
                }
            ],
            order: [[5, 'asc']] // Ordenar por dias restantes (crescente)
        });
        
        // Função de pesquisa customizada
        $('#custom-search').on('keyup', function() {
            dataTable.search(this.value).draw();
        });
        
        // Filtro por status
        $('#filter-status').change(function() {
            const value = $(this).val();
            dataTable.column(6).search(value).draw();
        });
        
        // Filtro por desconto
        $('#filter-desconto').change(function() {
            const value = $(this).val();
            
            if (value === '') {
                dataTable.column(1).search('').draw();
            } else {
                const [min, max] = value.split('-');
                $.fn.dataTable.ext.search.push(
                    function(settings, data, dataIndex) {
                        const desconto = parseFloat(data[1].match(/\d+/)[0]);
                        return desconto >= parseInt(min) && desconto < parseInt(max);
                    }
                );
                dataTable.draw();
                $.fn.dataTable.ext.search.pop();
            }
        });
        
        // Resetar filtros
        $('#reset-filters').click(function() {
            $('#custom-search').val('');
            $('#filter-status').val('');
            $('#filter-desconto').val('');
            dataTable.search('').columns().search('').draw();
        });
        
        // Atualizar tabela
        $('#refresh-table').click(function() {
            location.reload();
        });
        
        // Inicializar tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>