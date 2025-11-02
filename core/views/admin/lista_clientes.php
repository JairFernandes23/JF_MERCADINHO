<?php use core\classes\Store; ?>

<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">
            
            <!-- CARTÃO DE LISTA DE CLIENTES -->
            <div class="card shadow-sm mb-4">

                <!-- CABEÇALHO -->
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Gerenciar Clientes</h5>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" id="refresh-table">
                            <i class="fas fa-sync-alt me-1"></i> Atualizar
                        </button>
                    </div>
                </div>
                
                <div class="card-body">

                    <!-- CARTÕES DE RESUMO DE ESTATÍSTICAS -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-0 bg-primary bg-opacity-10 text-primary">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Clientes Ativos</h6>
                                        <h3 class="mb-0"><?= $stats->clientes_ativos ?? 0 ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-user-check fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 bg-warning bg-opacity-10 text-warning">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Clientes Inativos</h6>
                                        <h3 class="mb-0"><?= $stats->clientes_inativos ?? 0 ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-user-clock fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 bg-danger bg-opacity-10 text-danger">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Clientes Eliminados</h6>
                                        <h3 class="mb-0"><?= $stats->clientes_eliminados ?? 0 ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-user-slash fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 bg-success bg-opacity-10 text-success">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total de Encomendas</h6>
                                        <h3 class="mb-0"><?= $stats->total_encomendas ?? 0 ?></h3>
                                    </div>
                                    <div class="stats-icon">
                                        <i class="fas fa-shopping-bag fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if(count($clientes) == 0): ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <strong>Sem dados disponíveis</strong>
                                <p class="mb-0">Não existem clientes registados no sistema.</p>
                            </div>
                        </div>
                    <?php else: ?>

                        <!-- PESQUISA E FILTRO DE CONTROLE -->
                        <div class="row mb-4 align-items-end">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="custom-search" class="form-control" placeholder="Pesquisar cliente...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="filter-status" class="form-label small text-muted mb-1">Filtrar por estado</label>
                                <select class="form-select" id="filter-status">
                                    <option value="">Todos os estados</option>
                                    <option value="active">Ativos</option>
                                    <option value="inactive">Inativos</option>
                                    <option value="deleted">Eliminados</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter-orders" class="form-label small text-muted mb-1">Filtrar por encomendas</label>
                                <select class="form-select" id="filter-orders">
                                    <option value="">Todas as encomendas</option>
                                    <option value="with-orders">Com encomendas</option>
                                    <option value="no-orders">Sem encomendas</option>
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
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?= $_SESSION['erro'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                <?php unset($_SESSION['erro']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['sucesso'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= $_SESSION['sucesso'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                <?php unset($_SESSION['sucesso']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- TABELA DE CLIENTES -->
                        <div class="table-responsive rounded">
                            <table class="table table-hover table-striped" id="tabela-clientes">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Cliente</th>
                                        <th>Contacto</th>
                                        <th class="text-center">Encomendas</th>
                                        <th class="text-center">Favoritos</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach($clientes as $cliente): ?>
                                        <tr class="align-middle">
                                            <td>
                                                <div class="d-flex align-items-center ps-2">
                                                    <div class="avatar-circle <?= $cliente->apagado_em ? 'bg-light text-secondary' : 'bg-primary text-white' ?> me-3">
                                                        <?= substr($cliente->nome_completo, 0, 1) ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">
                                                            <a href="?a=detalhe_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" class="text-decoration-none text-dark">
                                                                <?= $cliente->nome_completo ?>
                                                            </a>
                                                        </div>
                                                        <div class="small text-muted"><?= $cliente->id_cliente ? 'ID: ' . $cliente->id_cliente : '' ?></div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div><i class="fas fa-envelope text-muted me-1"></i> <?= $cliente->email ?></div>
                                                <div class="small text-muted"><i class="fas fa-phone me-1"></i> <?= $cliente->telefone ?></div>
                                            </td>

                                            <td class="text-center">
                                                <?php if($cliente->total_encomendas == 0):?>
                                                    <span class="badge bg-light text-dark rounded-pill">Sem encomendas</span>
                                                <?php else: ?>
                                                   <a href="?a=lista_encomendas&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" class="badge bg-primary text-white rounded-pill text-decoration-none">
                                                       <i class="fas fa-shopping-cart me-1"></i> <?= $cliente->total_encomendas ?>
                                                   </a>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Coluna de Favoritos -->
                                            <td class="text-center">
                                                <?php 
                                                $total_favoritos = $cliente->total_favoritos ?? 0;
                                                if($total_favoritos == 0):
                                                ?>
                                                    <span class="badge bg-light text-dark rounded-pill">
                                                        <i class="far fa-heart me-1"></i> 0
                                                    </span>
                                                <?php else: ?>
                                                   <a href="?a=favoritos_por_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" 
                                                      class="badge bg-danger text-white rounded-pill text-decoration-none"
                                                      title="Ver favoritos do cliente">
                                                       <i class="fas fa-heart me-1"></i> <?= $total_favoritos ?>
                                                   </a>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Estado (combina ativo e eliminado) -->
                                            <td class="text-center">
                                                <?php if($cliente->apagado_em != null):?>
                                                    <span class="badge bg-danger rounded-pill">Eliminado</span>
                                                <?php elseif($cliente->activo == 1):?>
                                                    <span class="badge bg-success rounded-pill">Ativo</span>
                                                <?php else:?>
                                                    <span class="badge bg-warning text-dark rounded-pill">Desativado</span>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <!-- Ações -->
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="?a=editar_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="Editar cliente">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?a=cliente_historico_encomendas&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" 
                                                       class="btn btn-sm btn-info text-white" 
                                                       title="Histórico do cliente">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if($cliente->activo == 1): ?>
                                                        <a href="?a=desativar_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente) ?>" 
                                                            class="btn btn-warning btn-sm" 
                                                            title="Desativar cliente"
                                                            onclick="return confirm('Tem certeza que deseja desativar este cliente?')">
                                                                <i class="fas fa-user-slash"></i> 
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="?a=ativar_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente) ?>" 
                                                            class="btn btn-success btn-sm" 
                                                            title="Ativar cliente">
                                                                <i class="fas fa-user-check"></i>
                                                        </a>
                                                    <?php endif; ?>

                                                    <a href="?a=apagar_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente)?>" 
                                                       class="btn btn-sm btn-danger text-white" 
                                                       title="Eliminar cliente"
                                                       onclick="return confirm('Tem certeza que deseja eliminar este cliente?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach;?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS for improved styling -->
<style>
    /* Avatar styling */
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Table styling */
    #tabela-clientes {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tabela-clientes thead th {
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    
    #tabela-clientes tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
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
    
    /* Pagination styling */
    .pagination .page-link {
        border-radius: 0.25rem;
        margin: 0 2px;
    }
    
    /* Badge styling */
    .badge.rounded-pill {
        padding: 0.4em 0.8em;
    }
    
    /* Hover effect on badge links */
    .badge.text-decoration-none:hover {
        transform: scale(1.05);
        transition: transform 0.2s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    
    /* Focus styling */
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    
    /* Modal styling */
    .modal-content {
        border-radius: 0.5rem;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
</style>

<script>
    $(document).ready(function() {
        // Initialize DataTable with enhanced options
        const dataTable = $('#tabela-clientes').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Nenhum dado disponível na tabela",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ clientes",
                "infoEmpty": "Não existem clientes para mostrar",
                "infoFiltered": "(Filtrado de um total de _MAX_ clientes)",
                "infoPostFix": "",
                "thousands": ".",
                "lengthMenu": "Mostrar _MENU_ clientes por página",
                "loadingRecords": "A carregar...",
                "processing": "A processar...",
                "search": "Procurar:",
                "zeroRecords": "Não foi encontrado nenhum cliente",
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
                { orderable: false, targets: [5] } // Disable ordering on actions column
            ],
            order: [[0, 'asc']] // Order by client name by default
        });
        
        // Custom search function
        $('#custom-search').on('keyup', function() {
            dataTable.search(this.value).draw();
        });
        
        // Filter functionalities
        $('#filter-status').change(function() {
            const value = $(this).val();
            dataTable.column(4).search('').draw();
            
            if (value === 'active') {
                dataTable.column(4).search('Ativo').draw();
            } else if (value === 'inactive') {
                dataTable.column(4).search('Desativado').draw();
            } else if (value === 'deleted') {
                dataTable.column(4).search('Eliminado').draw();
            }
        });
        
        $('#filter-orders').change(function() {
            const value = $(this).val();
            dataTable.column(2).search('').draw();
            
            if (value === 'with-orders') {
                dataTable.column(2).search('[1-9]', true, false).draw();
            } else if (value === 'no-orders') {
                dataTable.column(2).search('Sem encomendas').draw();
            }
        });
        
        // Reset filters
        $('#reset-filters').click(function() {
            $('#custom-search').val('');
            $('#filter-status').val('');
            $('#filter-orders').val('');
            dataTable.search('').columns().search('').draw();
        });
        
        // Update shown items count
        dataTable.on('draw', function() {
            const info = dataTable.page.info();
            $('#showing-count').text(`${info.start + 1}-${info.end}`);
            $('#total-count').text(info.recordsDisplay);
        });
    });
</script>