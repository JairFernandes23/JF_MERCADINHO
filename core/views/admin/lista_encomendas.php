<?php
    use core\classes\Store;
?>
<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">

            <!-- CARTÕES DE ESTATÍSTICAS  -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Gerenciar Encomendas <?= $filtro != '' ? $filtro : '' ?></h5>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="exportOptions" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-download me-1"></i> Exportar
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportOptions">
                                    <li><a class="dropdown-item" href="#" id="export-excel">Excel</a></li>
                                    <li><a class="dropdown-item" href="#" id="export-pdf">PDF</a></li>
                                    <li><a class="dropdown-item" href="#" id="export-csv">CSV</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARTÕES DE ESTATÍSTICAS DE ENCOMENDAS -->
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
                                <h6 class="mb-0">Concluídas</h6>
                                <h3 class="mb-0" id="count-concluidas">0</h3>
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
                                <h3 class="mb-0" id="count-processamento">0</h3>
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
                                <h3 class="mb-0" id="count-canceladas">0</h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-ban fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OPÇÕES DE FILTRO -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="?a=lista_encomendas" class="btn btn-primary btn-sm">
                                <i class="fas fa-list me-1"></i> Ver todas as encomendas
                            </a>
                        </div>
                        <div class="col-md-4">
                            <?php
                            $f = '';
                            if (isset($_GET['f'])) {
                                $f = $_GET['f'];
                            }
                            ?>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-filter me-1"></i> Estado:</span>
                                <select id="combo-estado" class="form-select" onchange="definir_filtro()">
                                    <option value="" <?= $f == '' ? 'selected' : '' ?>>Todos</option>
                                    <option value="pendente" <?= $f == 'pendente' ? 'selected' : '' ?>>Pendentes</option>
                                    <option value="em_processamento" <?= $f == 'em_processamento' ? 'selected' : '' ?>>Em processamento</option>
                                    <option value="enviada" <?= $f == 'enviada' ? 'selected' : '' ?>>Enviadas</option>
                                    <option value="cancelada" <?= $f == 'cancelada' ? 'selected' : '' ?>>Canceladas</option>
                                    <option value="concluida" <?= $f == 'concluida' ? 'selected' : '' ?>>Concluídas</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search me-1"></i> Procurar:</span>
                                <input type="text" id="custom-search" class="form-control" placeholder="Nome ou código">
                            </div>
                        </div>
                    </div>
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

            <!-- LISTA DE ENCOMENDAS -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if (count($lista_encomendas) == 0) : ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <strong>Sem encomendas</strong>
                                <p class="mb-0">Não existem encomendas registadas no sistema.</p>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabela-encomendas">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="fas fa-calendar-alt me-1"></i> Data</th>
                                        <th><i class="fas fa-hashtag me-1"></i> Código</th>
                                        <th><i class="fas fa-user me-1"></i> Nome Cliente</th>
                                        <th><i class="fas fa-envelope me-1"></i> Email</th>
                                        <th><i class="fas fa-phone me-1"></i> Telefone</th>
                                        <th class="text-center"><i class="fas fa-tag me-1"></i> Estado</th>
                                        <th><i class="fas fa-clock me-1"></i> Atualizado em</th>
                                        <th class="text-center"><i class="fas fa-cogs me-3"></i> Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                <?php foreach ($lista_encomendas as $encomenda) : ?>
                                    <tr class="align-middle">
                                        <td>
                                            <div><?= date('d/m/Y', strtotime($encomenda->data_encomenda)) ?></div>
                                            <div class="small text-muted"><?= date('H:i', strtotime($encomenda->data_encomenda)) ?></div>
                                        </td>

                                        <td>
                                            <span class="badge bg-secondary"><?= $encomenda->codigo_encomenda ?></span>
                                        </td>

                                        <td><?= $encomenda->nome_completo ?></td>

                                        <td>
                                            <a href="mailto:<?= $encomenda->email ?>" class="text-decoration-none">
                                                <?= $encomenda->email ?>
                                            </a>
                                        </td>

                                        <td><?= $encomenda->telefone ?></td>

                                        <td class="text-center">
                                            <?php
                                            $badge_class = 'bg-primary';
                                            $icon_class = 'fa-question-circle';
                                            
                                            switch(strtolower($encomenda->estado)) {
                                                case 'pendente':
                                                    $badge_class = 'bg-warning text-dark';
                                                    $icon_class = 'fa-clock';
                                                    break;
                                                case 'em_processamento':
                                                    $badge_class = 'bg-primary text-dark';
                                                    $icon_class = 'fa-cogs';
                                                    break;
                                                case 'enviada':
                                                    $badge_class = 'bg-success';
                                                    $icon_class = 'fa-shipping-fast';
                                                    break;
                                                case 'concluida':
                                                    $badge_class = 'bg-completed';
                                                    $icon_class = 'fa-check-circle';
                                                    break;
                                                case 'cancelada':
                                                    $badge_class = 'bg-danger';
                                                    $icon_class = 'fa-times-circle';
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

                                        <td>
                                            <div class="d-flex">
                                                <!-- Link para os detalhes da encomenda (já existente) -->
                                                <a href="?a=detalhe_encomenda&e=<?= Store::aesEncriptar($encomenda->id_encomenda) ?>" class="btn btn-info text-white btn-sm me-2">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <!-- Botão de excluir - visível apenas para encomendas CANCELADAS -->
                                                <?php if($encomenda->estado == 'CANCELADA'): ?>
                                                    <a href="?a=apagar_encomendas&e=<?= Store::aesEncriptar($encomenda->id_encomenda) ?>" 
                                                    class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Tem certeza que deseja apagar permanentemente esta encomenda e seus produtos? Esta ação não pode ser desfeita.')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Total de encomendas: <span id="total-encomendas"><?= count($lista_encomendas) ?></span></small>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-secondary" id="refresh-table">
                                <i class="fas fa-sync-alt me-1"></i> Atualizar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- CSS styling -->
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
    
    .bg-completed{
        background-color: #d1e7dd;
        color: #198754;
        border: 1px solid #198754;
    }


    /* Badge styling */
    .badge.rounded-pill {
        padding: 0.4em 0.8em;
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
    
    /* Back to top button */
    .back-to-top-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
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

    .back-to-top-btn i {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .back-to-top-btn:hover i {
        transform: translateY(-3px);
    }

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
        // Inicialização do DataTables com opções avançadas
        var table = $('#tabela-encomendas').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Não existem dados disponíveis",
                "info": "Mostrando página _PAGE_ de um total de _PAGES_",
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
            responsive: true,
            order: [[0, 'desc']], // Ordena por data decrescente por padrão
            pageLength: 5,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Todos"]],
            stateSave: true,
            columnDefs: [
                { className: "align-middle", targets: "_all" },
                { orderable: false, targets: [7] } // Coluna de ações não ordenável
            ],
            initComplete: function() {
                // Contagem de status para cards
                var concluidas = 0;
                var processamento = 0;
                var canceladas = 0;
                
                this.api().rows().every(function() {
                    var data = this.data();
                    var estado = data[5].toLowerCase();
                    
                    if(estado.includes('concluida') || estado.includes('concluída')) {
                        concluidas++;
                    } else if(estado.includes('processamento')) {
                        processamento++;
                    } else if(estado.includes('cancelada')) {
                        canceladas++;
                    }
                });
                
                // Atualizar contadores
                $('#count-concluidas').text(concluidas);
                $('#count-processamento').text(processamento);
                $('#count-canceladas').text(canceladas);
            }
        });
        
        // Pesquisa personalizada
        $('#custom-search').keyup(function() {
            table.search($(this).val()).draw();
        });
        
        // Botão de atualizar
        $('#refresh-table').click(function() {
            location.reload();
        });
        
        // Botões de exportação
        $('#export-excel').click(function(e) {
            e.preventDefault();
            alert('Funcionalidade de exportação para Excel será implementada');
        });
        
        $('#export-pdf').click(function(e) {
            e.preventDefault();
            alert('Funcionalidade de exportação para PDF será implementada');
        });
        
        $('#export-csv').click(function(e) {
            e.preventDefault();
            alert('Funcionalidade de exportação para CSV será implementada');
        });
        
        // Eventos para botões do modal
        $('#confirmarAtualizacao').click(function() {
            var id_encomenda = $('#id_encomenda_atual').val();
            var novo_estado = $('#novo_estado').val();
            var observacao = $('#observacao').val();
            
            // Aqui você implementaria o AJAX para atualizar o estado
            // Este é apenas um exemplo que recarrega a página
            alert('Estado atualizado com sucesso!');
            $('#atualizarEstadoModal').modal('hide');
            // Recarregar a página ou fazer uma atualização via AJAX
            // location.reload();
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
            // location.reload();
        });
        
        // Adicionar botão de voltar ao topo
        const backButton = $('<button>', {
            id: 'backToTopBtn',
            class: 'back-to-top-btn',
            html: '<i class="fas fa-arrow-up"></i>',
            click: function() {
                $('html, body').animate({scrollTop: 0}, 'smooth');
            }
        });
        
        $('body').append(backButton);
        
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('.back-to-top-btn').fadeIn();
            } else {
                $('.back-to-top-btn').fadeOut();
            }
        });
    });
    
    // Função para filtrar por estado
    function definir_filtro() {
        var filtro = document.getElementById("combo-estado").value;
        // reload da página com determinado filtro
        window.location.href = window.location.pathname + "?" + $.param({
            'a': 'lista_encomendas',
            'f': filtro
        });
    }
    
    // Função para abrir modal de atualização de estado
    function atualizarEstado(id_encomenda) {
        $('#id_encomenda_atual').val(id_encomenda);
        var myModal = new bootstrap.Modal(document.getElementById('atualizarEstadoModal'));
        myModal.show();
    }
    
    // Função para abrir modal de notas
    function mostrarNotasModal(id_encomenda) {
        $('#id_encomenda_nota').val(id_encomenda);
        var myModal = new bootstrap.Modal(document.getElementById('notasModal'));
        myModal.show();
    }
    
    // Função para abrir modal de confirmação de cancelamento
    function confirmarCancel(id_encomenda) {
        var myModal = new bootstrap.Modal(document.getElementById('confirmCancelModal'));
        myModal.show();
    }
    
</script>