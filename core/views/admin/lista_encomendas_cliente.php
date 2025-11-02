<?php use core\classes\Store; ?>

<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">

            <!-- FARINHA DE ROSCA - BREADCRUMB -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="?a=admin_dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="?a=lista_clientes">Clientes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Histórico do Cliente</li>
                </ol>
            </nav>

            <!-- INFORMAÇÕES DO CLIENTE -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-circle bg-primary text-white me-3">
                            <?= substr($cliente->nome_completo, 0, 1) ?>
                        </div>
                        <div>
                            <h5 class="mb-0"><?= $cliente->nome_completo ?></h5>
                            <p class="text-muted mb-0 small">Cliente desde <?= $cliente->criado_em? date('d/m/Y', strtotime($cliente->criado_em)) : '-' ?></p>
                        </div>
                    </div>
                    
                    <div class="row g-3 client-details">
                        <div class="col-md-3">
                            <div class="detail-item">
                                <div class="detail-label text-muted small">Email</div>
                                <div class="detail-value"><i class="fas fa-envelope text-muted me-2"></i><?= $cliente->email ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="detail-item">
                                <div class="detail-label text-muted small">Telefone</div>
                                <div class="detail-value"><i class="fas fa-phone text-muted me-2"></i><?= $cliente->telefone ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="detail-item">
                                <div class="detail-label text-muted small">Morada</div>
                                <div class="detail-value"><i class="fas fa-map-marker-alt text-muted me-2"></i><?= $cliente->morada ?? 'Não definido' ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="detail-item">
                                <div class="detail-label text-muted small">Estado</div>
                                <div class="detail-value">
                                    <?php if($cliente->apagado_em != null):?>
                                        <span class="badge bg-danger rounded-pill">Eliminado</span>
                                    <?php elseif($cliente->activo == 1):?>
                                        <span class="badge bg-success rounded-pill">Ativo</span>
                                    <?php else:?>
                                        <span class="badge bg-warning text-dark rounded-pill">Desativado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CARTÕES DE RESUMO DE ENCOMENDAS -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 bg-primary bg-opacity-10 text-primary">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total de Encomendas</h6>
                                <h3 class="mb-0"><?= count($lista_encomendas) ?></h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-success bg-opacity-10 text-success">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Completadas</h6>
                                <h3 class="mb-0"><?= $stats->encomendas_concluidas ?? 0 ?></h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-warning bg-opacity-10 text-warning">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Em Processamento</h6>
                                <h3 class="mb-0"><?= $stats->encomendas_processamento ?? 0 ?></h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-danger bg-opacity-10 text-danger">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Canceladas</h6>
                                <h3 class="mb-0"><?= $stats->encomendas_canceladas ?? 0 ?></h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-ban fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LISTA DE ENCOMENDAS -->
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Lista de encomendas</h5>
                    <div>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-filter me-1"></i> Filtrar por
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('todos')">Todas as encomendas</a></li>
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('pendente')">Pendentes</a></li>
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('em_processamento')">Em processamento</a></li>
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('enviada')">Enviadas</a></li>
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('concluida')">Concluídas</a></li>
                                <li><a class="dropdown-item" href="#" onclick="aplicarFiltro('cancelada')">Canceladas</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (count($lista_encomendas) == 0) : ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <strong>Sem encomendas</strong>
                                <p class="mb-0">Este cliente não tem encomendas registadas no sistema.</p>
                            </div>
                        </div>
                    <?php else : ?>
                        <!-- Orders table -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabela-encomendas">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Data</th>
                                        <th>Detalhes de Entrega</th>
                                        <th class="text-center">Estado</th>
                                        <th>Última Atualização</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($lista_encomendas as $encomenda) : ?>
                                        <tr class="align-middle">
                                            <td>
                                                <strong><a href="?a=detalhe_encomenda&e=<?= Store::aesEncriptar($encomenda->id_encomenda)?>" class="text-decoration-none">
                                                    <?= $encomenda->codigo_encomenda ?>
                                                </a></strong>
                                            </td>
                                            <td>
                                                <div><?= date('d/m/Y', strtotime($encomenda->data_encomenda)) ?></div>
                                                <div class="small text-muted"><?= date('H:i', strtotime($encomenda->data_encomenda)) ?></div>
                                            </td>
                                            <td>
                                                <div><?= $encomenda->morada ?></div>
                                                <div><?= $encomenda->cidade ?>, <?= $encomenda->pais ?? 'Angola' ?></div>
                                                <div class="small text-muted mt-1">
                                                    <i class="fas fa-phone text-muted me-1"></i> <?= $encomenda->telefone ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php 
                                                $badge_class = 'bg-secondary';
                                                $icon_class = 'fa-clock';
                                                
                                                switch(strtolower($encomenda->estado)) {
                                                    case 'pendente':
                                                        $badge_class = 'bg-info';
                                                        $icon_class = 'fa-clock';
                                                        break;
                                                    case 'em processamento':
                                                        $badge_class = 'bg-primary';
                                                        $icon_class = 'fa-cogs';
                                                        break;
                                                    case 'enviada':
                                                        $badge_class = 'bg-warning text-dark';
                                                        $icon_class = 'fa-shipping-fast';
                                                        break;
                                                    case 'concluída':
                                                        $badge_class = 'bg-success';
                                                        $icon_class = 'fa-check';
                                                        break;
                                                    case 'cancelada':
                                                        $badge_class = 'bg-danger';
                                                        $icon_class = 'fa-times';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?= $badge_class ?> rounded-pill">
                                                    <i class="fas <?= $icon_class ?> me-1"></i> <?= $encomenda->estado ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div><?= date('d/m/Y', strtotime($encomenda->atualizado_em)) ?></div>
                                                <div class="small text-muted"><?= date('H:i', strtotime($encomenda->atualizado_em)) ?></div>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="?a=detalhe_encomenda&e=<?= Store::aesEncriptar($encomenda->id_encomenda)?>" class="btn btn-sm btn-info text-white">
                                                        <i class="fas fa-eye"></i>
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


<!-- CSS for improved styling -->
<style>
    /* Avatar styling */
    .avatar-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Table styling */
    #tabela-encomendas {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tabela-encomendas thead th {
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    
    #tabela-encomendas tbody tr:hover {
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
    
    /* Badge styling */
    .badge.rounded-pill {
        padding: 0.4em 0.8em;
    }

    
    
    /* Client details */
    .client-details {
        background-color: rgba(0,0,0,0.02);
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .detail-label {
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    /* Modal styling */
    .modal-content {
        border-radius: 0.5rem;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    /* Focus styling */
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }

    /** SCROLLS */
    .back-to-top-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #0d6efd;
        color: white;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 1000;
        font-size: 1.2rem;
        outline: none;
    }

    .back-to-top-btn:hover {
        background-color: #0b5ed7;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    /* Optional animation for the icon */
    .back-to-top-btn i {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .back-to-top-btn:hover i {
        transform: translateY(-3px);
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
        .back-to-top-btn {
            width: 40px;
            height: 40px;
            bottom: 15px;
            right: 15px;
            font-size: 1rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Initialize DataTable with enhanced options
        $('#tabela-encomendas').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Nenhuma encomenda disponível",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ encomendas",
                "infoEmpty": "Não existem encomendas disponíveis",
                "infoFiltered": "(Filtrado de um total de _MAX_ encomendas)",
                "infoPostFix": "",
                "thousands": ".",
                "lengthMenu": "Mostrar _MENU_ encomendas por página",
                "loadingRecords": "A carregar...",
                "processing": "A processar...",
                "search": "Procurar:",
                "zeroRecords": "Não foram encontradas encomendas",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"top"l>rt<"bottom"ip>',
            pageLength: 10,
            pageLength: 5, // Reduzido de 10 para 8
            lengthMenu: [[5, 8, 15, 25, -1], [5, 8, 15, 25, "Todos"]],
            ordering: true,
            responsive: true,
            order: [[1, 'desc']], // Order by date desc
            columnDefs: [
                { orderable: false, targets: [5] } // Disable ordering on actions column
            ]
        });
        
        // Button actions
        $('#saveStatusBtn').click(function() {
            // Handle status change form submission
            // This would be AJAX in a real application
            alert('Estado alterado com sucesso!');
            $('#statusModal').modal('hide');
        });
        
        $('#saveNotaBtn').click(function() {
            // Handle note addition form submission
            // This would be AJAX in a real application
            alert('Nota adicionada com sucesso!');
            $('#notasModal').modal('hide');
        });
        
        $('#confirmCancelBtn').click(function() {
            // Handle order cancellation
            // This would be AJAX in a real application
            alert('Encomenda cancelada com sucesso!');
            $('#confirmCancelModal').modal('hide');
            // Refresh page or update UI
        });
    });
    
    // Functions for opening modals with correct data
    function alterarEstado(idEncomenda) {
        $('#id_encomenda_status').val(idEncomenda);
        var myModal = new bootstrap.Modal(document.getElementById('statusModal'));
        myModal.show();
    }
    
    function mostrarNotasModal(idEncomenda) {
        $('#id_encomenda_nota').val(idEncomenda);
        var myModal = new bootstrap.Modal(document.getElementById('notasModal'));
        myModal.show();
    }
    
    function confirmarCancel(idEncomenda) {
        var myModal = new bootstrap.Modal(document.getElementById('confirmCancelModal'));
        myModal.show();
    }
    
    function aplicarFiltro(filtro) {
        const table = $('#tabela-encomendas').DataTable();
        table.search('').columns().search('').draw();
        
        if (filtro !== 'todos') {
            // Search in the status column (3)
            let searchTerm = '';
            
            switch(filtro) {
                case 'pendente': searchTerm = 'Pendente'; break;
                case 'em_processamento': searchTerm = 'Em processamento'; break;
                case 'enviada': searchTerm = 'Enviada'; break;
                case 'concluida': searchTerm = 'Concluída'; break;
                case 'cancelada': searchTerm = 'Cancelada'; break;
            }
            
            table.column(3).search(searchTerm).draw();
        }
    }


    // Add this to your existing <script> section
    $(document).ready(function() {
        // Create the back button element
        const backButton = $('<button>', {
            id: 'backToTopBtn',
            class: 'back-to-top-btn',
            html: '<i class="fa-solid fa-left-long"></i>',
            click: function() {
                // Check if there's a previous page in the browser history
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    // If no history, scroll to top
                    $('html, body').animate({scrollTop: 0}, 'smooth');
                }
            }
        });
        
        // Append the button to the body
        $('body').append(backButton);
        
        // Show/hide the button based on scroll position
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('.back-to-top-btn').fadeIn();
            } else {
                $('.back-to-top-btn').fadeOut();
            }
        });
    });

</script>