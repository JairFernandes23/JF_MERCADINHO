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

            <!-- CABEÇALHO -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="fas fa-heart me-2"></i>Gerenciar Favoritos</h5>
                             <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-secondary" id="refresh-table">
                                    <i class="fas fa-sync-alt me-1"></i> Atualizar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARTÕES DE ESTATÍSTICAS -->
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="card border-0 bg-danger bg-opacity-10 text-danger">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total de Favoritos</h6>
                                <h3 class="mb-0"><?= $total_favoritos ?></h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-heart fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-success bg-opacity-10 text-success">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Favoritos Ativos</h6>
                                <h3 class="mb-0" id="count-ativos">0</h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-warning bg-opacity-10 text-warning">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Favoritos Inativos</h6>
                                <h3 class="mb-0" id="count-inativos">0</h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRODUTOS MAIS FAVORITADOS -->
            <?php if(!empty($produtos_mais_favoritados)): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-danger bg-opacity-10 text-danger">
                    <h5 class="mb-0 text-center"></i>Top 5 Produtos Mais Favoritados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Preço</th>
                                    <th class="text-center">Total de Favoritos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($produtos_mais_favoritados as $prod): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="assets/images/produtos/<?= $prod->imagem ?>" 
                                                 alt="<?= $prod->nome_produto ?>" 
                                                 style="width: 40px; height: 40px; object-fit: cover;" 
                                                 class="me-2 rounded">
                                            <?= $prod->nome_produto ?>
                                        </div>
                                    </td>
                                    <td><?= $prod->categoria ?></td>
                                    <td><?= number_format($prod->preco, 2, ',', '.') ?> Akz</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">
                                            <i class="fas fa-heart"></i> <?= $prod->total_favoritos ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- OPÇÕES DE FILTRO E PESQUISA -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-filter me-1"></i> Categoria:</span>
                                <select id="combo-categoria" class="form-select" onchange="filtrarPorCategoria()">
                                    <option value="">Todas</option>
                                    <!-- Adicionar categorias dinamicamente -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-filter me-1"></i> Status:</span>
                                <select id="combo-status" class="form-select" onchange="filtrarPorStatus()">
                                    <option value="">Todos</option>
                                    <option value="ativo">Ativos</option>
                                    <option value="inativo">Inativos</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search me-1"></i> Procurar:</span>
                                <input type="text" id="custom-search" class="form-control" placeholder="Cliente ou produto">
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

            <!-- LISTA DE FAVORITOS -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if(empty($favoritos)): ?>
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <strong>Sem favoritos</strong>
                                <p class="mb-0">Não existem favoritos registados no sistema.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabela-favoritos">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="fas fa-user me-1"></i> Cliente</th>
                                        <th><i class="fas fa-box me-1"></i> Produto</th>
                                        <th><i class="fas fa-tag me-1"></i> Categoria</th>
                                        <th class="text-center"><i class="fas fa-boxes me-1"></i> Stock</th>
                                        <th><i class="fas fa-calendar-alt me-1"></i> Data</th>
                                        <th class="text-center"><i class="fas fa-cogs me-1"></i> Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($favoritos as $fav): ?>
                                    <tr class="align-middle">
                                        <td>
                                            <a><?= $fav->nome_completo ?></a>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="assets/images/produtos/<?= $fav->imagem ?>" 
                                                     alt="<?= $fav->nome_produto ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover;" 
                                                     class="me-2 rounded">
                                                <a class="text-muted"><?= $fav->nome_produto ?></a>
                                            </div>
                                        </td>
                                        <td><?= $fav->categoria ?></td>
                                        <td class="text-center">
                                            <?php if($fav->stock > 0): ?>
                                                <span class="badge bg-success"><?= $fav->stock ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Esgotado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div><?= date('d/m/Y', strtotime($fav->criado_em)) ?></div>
                                            <div class="small text-muted"><?= date('H:i', strtotime($fav->criado_em)) ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="?a=detalhe_favorito&f=<?= Store::aesEncriptar($fav->id_favorito) ?>" 
                                                   class="btn btn-info text-white btn-sm me-2">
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
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Total de favoritos: <span id="total-favoritos-count"><?= count($favoritos) ?></span></small>      
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS STYLING -->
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
    #tabela-favoritos {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    #tabela-favoritos thead th {
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    
    #tabela-favoritos tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    /* Badge styling */
    .badge.rounded-pill {
        padding: 0.4em 0.8em;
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
        background-color: #081d45;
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
        background-color: #081d45;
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

<!-- JAVASCRIPT -->
<script>
    $(document).ready(function() {
        // Inicialização do DataTables
        var table = $('#tabela-favoritos').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Não existem dados disponíveis",
                "info": "Mostrando página _PAGE_ de um total de _PAGES_",
                "infoEmpty": "Não existem favoritos disponíveis",
                "infoFiltered": "(Filtrado de um total de _MAX_ favoritos)",
                "infoPostFix": "",
                "thousands": ".",
                "lengthMenu": "Mostrar _MENU_ favoritos por página",
                "loadingRecords": "A carregar...",
                "processing": "A processar...",
                "search": "Procurar:",
                "zeroRecords": "Não foram encontrados favoritos",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"top"l>rt<"bottom"ip>',
            responsive: true,
            order: [[4, 'desc']], // Ordena por data decrescente (agora é coluna 4)
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
            stateSave: true,
            columnDefs: [
                { className: "align-middle", targets: "_all" },
                { orderable: false, targets: [5] } // Coluna de ações não ordenável (agora é coluna 5)
            ],
            initComplete: function() {
                // Contagem de status para cards (baseado nos dados do PHP)
                var ativos = 0;
                var inativos = 0;
                
                // Como removemos a coluna de status da tabela, 
                // a contagem deve vir do backend PHP
                <?php 
                $ativos = 0;
                $inativos = 0;
                foreach($favoritos as $fav) {
                    if($fav->cliente_ativo && $fav->produto_visivel == 'sim') {
                        $ativos++;
                    } else {
                        $inativos++;
                    }
                }
                ?>
                
                // Atualizar contadores
                $('#count-ativos').text(<?= $ativos ?>);
                $('#count-inativos').text(<?= $inativos ?>);
                
                // Popular dropdown de categorias
                var categorias = [];
                this.api().column(2).data().unique().sort().each(function(d) {
                    if(d && !categorias.includes(d)) {
                        categorias.push(d);
                        $('#combo-categoria').append('<option value="'+d+'">'+d+'</option>');
                    }
                });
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
    
    // Função para filtrar por categoria
    function filtrarPorCategoria() {
        var categoria = $('#combo-categoria').val();
        var table = $('#tabela-favoritos').DataTable();
        table.column(2).search(categoria).draw();
    }
</script>