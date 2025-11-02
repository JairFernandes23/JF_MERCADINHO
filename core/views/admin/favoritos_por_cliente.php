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

            <!-- BREADCRUMB -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="?a=inicio">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="?a=lista_favoritos">Favoritos</a></li>
                    <li class="breadcrumb-item"><a href="?a=detalhe_favorito">Detalhes do favoritos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Favoritos do Cliente</li>
                </ol>
            </nav> 

            <!-- CABEÇALHO -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <div>                             
                                <h5 class="d-inline mb-0">
                                    <i class="fas fa-heart text-danger me-2"></i>Favoritos do Cliente
                                </h5>                                
                            </div>
                            
                            <a href="?a=detalhe_favorito" class="btn btn-outline-secondary btn-sm me-2">
                                <i class="fas fa-arrow-left me-1"></i> Voltar
                            </a>     
                        </div>
                    </div>
                </div>
            </div>

            <!-- ESTATÍSTICAS -->
            <div class="row mb-4">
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
                                <h6 class="mb-0">Produtos Disponíveis</h6>
                                <h3 class="mb-0" id="count-disponiveis">0</h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-warning bg-opacity-10 text-warning">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Produtos Esgotados</h6>
                                <h3 class="mb-0" id="count-esgotados">0</h3>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMAÇÕES DO CLIENTE -->
            <?php if($cliente): ?>
                <div class="col-md-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-user me-2 text-success"></i>Dados do Cliente</h6>
                            <span class="badge bg-light text-dark">
                                <?php if($cliente->activo): ?>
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
                                    <div class="fw-semibold"><?= $cliente->id_cliente ?? 'N/A' ?></div>
                                </div>

                                <div class="col-md-4">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-user me-1"></i>Nome Completo
                                    </div>
                                    <div class="fw-semibold"><?= $cliente->nome_completo ?></div>
                                </div>

                                <div class="col-md-7">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-envelope me-1"></i>Email
                                    </div>
                                    <div class="fw-semibold">
                                        <a href="mailto:<?= $cliente->email ?>" class="text-decoration-none text-dark">
                                            <?= $cliente->email ?>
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
                                    <div class="fw-semibold"><?= $cliente->morada ?? '<span class="text-muted">N/A</span>' ?></div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-city me-1"></i>Cidade
                                    </div>
                                    <div class="fw-semibold"><?= $cliente->cidade ?? '<span class="text-muted">N/A</span>' ?></div>
                                </div>

                                <div class="col-md-4">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-phone me-1"></i>Telefone
                                    </div>
                                    <div class="fw-semibold">
                                        <a href="tel:<?= $cliente->telefone ?>" class="text-decoration-none text-dark">
                                            <?= $cliente->telefone ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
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
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-filter me-1"></i> Stock:</span>
                                <select id="combo-stock" class="form-select" onchange="filtrarPorStock()">
                                    <option value="">Todos</option>
                                    <option value="disponivel">Disponível</option>
                                    <option value="esgotado">Esgotado</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search me-1"></i> Procurar:</span>
                                <input type="text" id="custom-search" class="form-control" placeholder="Nome do produto">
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
                    <div class="card-header bg-success bg-opacity-10 text-success">
                        <h5 class="mb-0 text-center">
                            Lista de Produtos Favoritos
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($favoritos)): ?>
                            <div class="alert alert-info d-flex align-items-center">
                                <i class="fas fa-info-circle me-3 fa-2x"></i>
                                <div>
                                    <strong>Sem favoritos</strong>
                                    <p class="mb-0">Este cliente ainda não tem produtos favoritos.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover" id="tabela-favoritos">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-box me-1"></i> Produto</th>
                                            <th><i class="fas fa-tag me-1"></i> Categoria</th>
                                            <th><i class="fas fa-money-bill me-1"></i> Preço</th>
                                            <th class="text-center"><i class="fas fa-boxes me-1"></i> Stock</th>
                                            <th><i class="fas fa-calendar-alt me-1"></i> Adicionado em</th>
                                            <th class="text-center"><i class="fas fa-cogs me-1"></i> Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($favoritos as $fav): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="assets/images/produtos/<?= $fav->imagem ?>" 
                                                        alt="<?= $fav->nome_produto ?>" 
                                                        style="width: 40px; height: 40px; object-fit: cover;" 
                                                        class="me-2 rounded">
                                                    <span><?= $fav->nome_produto ?></span>
                                                </div>
                                            </td>
                                            <td><?= $fav->categoria ?></td>
                                            <td><strong><?= number_format($fav->preco, 2, ',', '.') ?> Akz</strong></td>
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
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="?a=editar_produtos&p=<?= Store::aesEncriptar($fav->id_produto) ?>" 
                                                    class="btn btn-info text-white btn-sm" 
                                                    title="Ver produto">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="?a=apagar_favorito&f=<?= Store::aesEncriptar($fav->id_favorito) ?>" 
                                                    class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Tem certeza que deseja remover este favorito?')"
                                                    title="Remover favorito">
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
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Total de favoritos: <span class="fw-bold" id="total-favoritos-count"><?= count($favoritos) ?></span>
                            </small>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-secondary" id="refresh-table">
                                    <i class="fas fa-sync-alt me-1"></i> Atualizar
                                </button>
                                <a href="?a=detalhe_cliente&c=<?= Store::aesEncriptar($cliente->id_cliente) ?>" 
                                class="btn btn-outline-primary">
                                    <i class="fas fa-user me-1"></i> Ver Perfil Completo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>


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
            "search": "",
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
        order: [[4, 'desc']], // Ordena por data decrescente
        pageLength: 5,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Todos"]],
        stateSave: false,
        columnDefs: [
            { className: "align-middle", targets: "_all" },
            { orderable: false, targets: [5] } // Coluna de ações não ordenável
        ],
        initComplete: function() {
            // Contagem de produtos para cards
            var disponiveis = 0;
            var esgotados = 0;
            
            this.api().rows().every(function() {
                var data = this.data();
                var stockCell = $(data[3]);
                
                if(stockCell.find('.badge.bg-danger').length > 0 || stockCell.text().includes('Esgotado')) {
                    esgotados++;
                } else {
                    disponiveis++;
                }
            });
            
            // Atualizar contadores
            $('#count-disponiveis').text(disponiveis);
            $('#count-esgotados').text(esgotados);
            
            // Popular dropdown de categorias
            var categorias = new Set();
            this.api().column(1).data().each(function(d) {
                var categoria = $(d).text().trim();
                if(categoria && categoria !== '') {
                    categorias.add(categoria);
                }
            });
            
            // Adicionar categorias ao select em ordem alfabética
            Array.from(categorias).sort().forEach(function(categoria) {
                $('#combo-categoria').append('<option value="'+categoria+'">'+categoria+'</option>');
            });
        }
    });
    
    // Pesquisa personalizada por nome do produto (coluna 0)
    $('#custom-search').on('keyup', function() {
        table.column(0).search(this.value).draw();
    });
    
    // Filtro por categoria
    $('#combo-categoria').on('change', function() {
        var categoria = this.value;
        table.column(1).search(categoria).draw();
        atualizarContadores();
    });
    
    // Filtro por stock
    $('#combo-stock').on('change', function() {
        var stock = this.value;
        
        if(stock === 'disponivel') {
            // Pesquisa por linhas que NÃO contêm "Esgotado" na coluna de stock
            table.column(3).search('^(?!.*Esgotado).*$', true, false).draw();
        } else if(stock === 'esgotado') {
            // Pesquisa por linhas que contêm "Esgotado"
            table.column(3).search('Esgotado').draw();
        } else {
            // Limpa o filtro
            table.column(3).search('').draw();
        }
        atualizarContadores();
    });
    
    // Função para atualizar contadores após filtros
    function atualizarContadores() {
        var disponiveis = 0;
        var esgotados = 0;
        var totalFiltrado = 0;
        
        table.rows({filter: 'applied'}).every(function() {
            var data = this.data();
            var stockCell = $(data[3]);
            totalFiltrado++;
            
            if(stockCell.find('.badge.bg-danger').length > 0 || stockCell.text().includes('Esgotado')) {
                esgotados++;
            } else {
                disponiveis++;
            }
        });
        
        $('#count-disponiveis').text(disponiveis);
        $('#count-esgotados').text(esgotados);
        $('#total-favoritos-count').text(totalFiltrado);
    }
    
    // Botão de atualizar
    $('#refresh-table').click(function() {
        // Limpar todos os filtros
        $('#combo-categoria').val('');
        $('#combo-stock').val('');
        $('#custom-search').val('');
        table.search('').columns().search('').draw();
        atualizarContadores();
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
</script>