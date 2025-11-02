<?php
    use core\classes\Store;
    
    // ========================================
    // CONFIGURAÇÕES DE PAGINAÇÃO E FILTROS
    // ========================================
    $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $limite = 16; 

    // OBTER A CATEGORIA ATUAL DA URL
    $categoria_atual = isset($_GET['c']) && $_GET['c'] != 'todos' ? $_GET['c'] : null;
    
    // OBTER O TERMO DE BUSCA DA URL
    $termo_busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
    
    // OBTER ORDEM DE EXIBIÇÃO
    $ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'nome_asc';
    
    // NOVO: OBTER FILTRO DE PROMOÇÃO
    $apenas_promocao = isset($_GET['promocao']) && $_GET['promocao'] === '1';

    // ========================================
    // INSTANCIAR MODELO E BUSCAR DADOS
    // ========================================
    $produtos_model = new core\models\Produtos();
    
    // BUSCAR PRODUTOS COM PROMOÇÕES APLICADAS
    $produtos = $produtos_model->lista_produtos_com_promocoes(
        $categoria_atual, 
        $limite, 
        $pagina, 
        $ordem, 
        $termo_busca,
        $apenas_promocao
    );
    
    // CALCULAR O TOTAL DE PÁGINAS
    $totalPaginas = $produtos_model->lista_paginas($limite, $categoria_atual, $termo_busca, $apenas_promocao);

    // GARANTIR QUE A PÁGINA ATUAL NÃO SEJA MAIOR QUE O TOTAL DE PÁGINAS
    if ($pagina > $totalPaginas && $totalPaginas > 0) {
        $pagina = $totalPaginas;
    }

    // BUSCAR TODAS AS CATEGORIAS PARA EXIBIÇÃO NO MENU
    $categorias = $produtos_model->lista_categorias();
    
    // BUSCAR PRODUTOS EM PROMOÇÃO PARA DESTAQUE (BANNER)
    $produtos_em_promocao = $produtos_model->listar_produtos_em_promocao(6);
    
    // ========================================
    // SISTEMA DE FAVORITOS
    // ========================================
    // VERIFICAR SE CLIENTE ESTÁ LOGADO E BUSCAR FAVORITOS
    $id_cliente_logado = Store::clienteLogado() ? $_SESSION['cliente'] : null;
    $favoritos_ids = [];
    
    if ($id_cliente_logado) {
        $favoritos = $produtos_model->listar_favoritos($id_cliente_logado);
        foreach ($favoritos as $fav) {
            $favoritos_ids[] = $fav->id_produto;
        }
    }
    
    // ========================================
    // VARIÁVEIS AUXILIARES
    // ========================================
    // ID DO PRODUTO PARA NOTIFICAÇÃO (USADO NO MODAL)
    $id_produto_notificacao = 0;
    
    // VERIFICAR SE ESTÁ NA CATEGORIA ÁLCOOL
    $ehCategoriaAlcool = $categoria_atual && strtolower($categoria_atual) === strtolower('Álcool');
    
    // VARIÁVEL SEGURA PARA USO EM URLS
    $categoria_url = isset($_GET['c']) ? htmlspecialchars($_GET['c']) : 'todos';
?>


<!-- ========================================
     CORPO DA PÁGINA LOJA
     ======================================== -->
<div class="loja-container">

    <!-- ========================================
         CATEGORIAS PARA MOBILE
         ======================================== -->
    <div class="categorias-toggle" id="categorias-toggle">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
        </svg>
        <span>Ver Categorias</span>
    </div>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- ========================================
         SIDEBAR DE CATEGORIAS
         ======================================== -->
    <div class="categorias-sidebar">
        <h4 class="titulo-categorias">Categorias</h4>
        <div class="categorias-lista">
            <!-- OPÇÃO "TODOS" -->
            <a href="?a=loja&c=todos<?= $apenas_promocao ? '&promocao=1' : '' ?>" class="categoria-item <?= !isset($_GET['c']) || $_GET['c'] == 'todos' ? 'active' : '' ?>">
                <span>Todos</span>
            </a>
            
            <!-- LOOP DAS CATEGORIAS DINÂMICAS -->
            <?php foreach ($categorias as $categoria) : ?>
                <a href="?a=loja&c=<?= urlencode($categoria) ?><?= $apenas_promocao ? '&promocao=1' : '' ?>" 
                   data-categoria="<?= htmlspecialchars($categoria) ?>"
                   class="categoria-item <?= isset($_GET['c']) && $_GET['c'] == $categoria ? 'active' : '' ?>"
                   onclick="verificarCategoriaAlcool(event)">
                    <span><?= ucfirst(preg_replace("/\_/", " ", htmlspecialchars($categoria))) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>


    <!-- ========================================
         CONTEÚDO PRINCIPAL
         ======================================== -->
    <main class="produtos-container">

        <!-- ========================================
             BARRA DE BUSCA E FILTROS
             ======================================== -->
        <div class="filtros-container">

            <!-- FORMULÁRIO DE BUSCA -->
            <form class="busca-form" method="GET" action="">
                <input type="hidden" name="a" value="loja">
                <?php if(isset($_GET['c']) && $_GET['c'] != 'todos'): ?>
                    <input type="hidden" name="c" value="<?= htmlspecialchars($_GET['c']) ?>">
                <?php else: ?>
                    <input type="hidden" name="c" value="todos">
                <?php endif; ?>
                <?php if($apenas_promocao): ?>
                    <input type="hidden" name="promocao" value="1">
                <?php endif; ?>
                <div class="campo-busca">
                    <input type="text" name="busca" placeholder="Buscar produtos..." 
                        value="<?= isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : '' ?>">
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </div>
            </form>
            
            <!-- NOVO: FILTRO DE PROMOÇÃO -->
            <div class="filtro-promocao-container">
                <label class="filtro-promocao-toggle">
                    <input type="checkbox" id="filtro-promocao" <?= $apenas_promocao ? 'checked' : '' ?> onchange="toggleFiltroPromocao(this.checked)">
                    <span class="filtro-promocao-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8.5 5.034v1.1l.953-.55.5.867L9 7l.953.55-.5.866-.953-.55v1.1h-1v-1.1l-.953.55-.5-.866L7 7l-.953-.55.5-.866.953.55v-1.1h1ZM13.25 9a.25.25 0 0 0-.25.25v.5c0 .138.112.25.25.25h.5a.25.25 0 0 0 .25-.25v-.5a.25.25 0 0 0-.25-.25h-.5ZM13 11.25a.25.25 0 0 1 .25-.25h.5a.25.25 0 0 1 .25.25v.5a.25.25 0 0 1-.25.25h-.5a.25.25 0 0 1-.25-.25v-.5Zm.25 1.75a.25.25 0 0 0-.25.25v.5c0 .138.112.25.25.25h.5a.25.25 0 0 0 .25-.25v-.5a.25.25 0 0 0-.25-.25h-.5Zm-11-4a.25.25 0 0 0-.25.25v.5c0 .138.112.25.25.25h.5A.25.25 0 0 0 3 9.75v-.5A.25.25 0 0 0 2.75 9h-.5Zm0 2a.25.25 0 0 0-.25.25v.5c0 .138.112.25.25.25h.5a.25.25 0 0 0 .25-.25v-.5a.25.25 0 0 0-.25-.25h-.5ZM2 13.25a.25.25 0 0 1 .25-.25h.5a.25.25 0 0 1 .25.25v.5a.25.25 0 0 1-.25.25h-.5a.25.25 0 0 1-.25-.25v-.5Z"/>
                            <path d="M5 1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1a1 1 0 0 1 1 1v4h3a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h3V3a1 1 0 0 1 1-1V1Zm2 14h2v-3H7v3Zm3 0h1V3H5v12h1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3Zm0-14H6v1h4V1Zm2 7v7h3V8h-3Zm-8 7V8H1v7h3Z"/>
                        </svg>
                        Apenas promoções
                    </span>
                </label>
            </div>
            
            <!-- SELECT DE ORDENAÇÃO -->
            <div class="ordenacao-container">
                <label for="ordenacao">Ordenar por:</label>
                <select id="ordenacao" onchange="alterarOrdenacao(this.value)">
                    <option value="id_asc" <?= !isset($_GET['ordem']) || $_GET['ordem'] == 'id_asc' ? 'selected' : '' ?>>Padrão</option>
                    <option value="preco_asc" <?= isset($_GET['ordem']) && $_GET['ordem'] == 'preco_asc' ? 'selected' : '' ?>>Menor Preço</option>
                    <option value="preco_desc" <?= isset($_GET['ordem']) && $_GET['ordem'] == 'preco_desc' ? 'selected' : '' ?>>Maior Preço</option>
                    <option value="nome_asc" <?= isset($_GET['ordem']) && $_GET['ordem'] == 'nome_asc' ? 'selected' : '' ?>>A-Z</option>
                    <option value="nome_desc" <?= isset($_GET['ordem']) && $_GET['ordem'] == 'nome_desc' ? 'selected' : '' ?>>Z-A</option>
                    <option value="estoque_desc" <?= isset($_GET['ordem']) && $_GET['ordem'] == 'estoque_desc' ? 'selected' : '' ?>>Mais Disponíveis</option>
                </select>
            </div>
        </div>

        <!-- ========================================
             INDICADOR DE FILTRO ATIVO
             ======================================== -->
        <?php if($apenas_promocao): ?>
            <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                </svg>
                <div>
                    Exibindo apenas produtos em promoção
                    <a href="<?= '?a=loja&c=' . $categoria_url ?>" class="ms-2 text-decoration-none">
                        (Remover filtro)
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- ========================================
             MENSAGEM SE NÃO ENCONTRAR PRODUTOS
             ======================================== -->
        <?php if (count($produtos) == 0) : ?>
            <div class="sem-produtos">
                <div class="icone-sem-produtos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-inbox" viewBox="0 0 16 16">
                        <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4H4.98zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374l3.7-4.625z"/>
                    </svg>
                </div>
                <h3>Não existem produtos disponíveis nesta categoria.</h3>
                <a href="?a=loja&c=todos" class="btn-voltar">Ver todos os produtos</a>
            </div>

        
            <!-- ========================================
             CONTAINER PRINCIPAL DE PRODUTOS
             ======================================== -->
        <?php else : ?>
            
            <!-- ========================================
                 BANNER DE PROMOÇÕES IMPERDÍVEIS
                 ======================================== -->
            <?php if(!empty($produtos_em_promocao)): ?>
                <div class="promocoes-destaque mb-4">
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-fire me-2 fs-4"></i>
                        <div>
                            <h5 class="alert-heading mb-1">🔥 Promoções Imperdíveis!</h5>
                            <p class="mb-0">Aproveite descontos de até <?php 
                                $max_desconto = 0;
                                foreach($produtos_em_promocao as $p) {
                                    if($p->desconto_percentual > $max_desconto) {
                                        $max_desconto = $p->desconto_percentual;
                                    }
                                }
                                echo number_format($max_desconto, 0);
                            ?>% em produtos selecionados!</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ========================================
                 GRID DE PRODUTOS
                 ======================================== -->
            <div class="produtos-grid">
                <?php foreach ($produtos as $produto) : ?>
                    <?php
                    // VERIFICAR SE PRODUTO TEM PROMOÇÃO ATIVA
                    $tem_promocao = isset($produto->id_promocao) && $produto->id_promocao;
                    $preco_exibir = $tem_promocao ? $produto->preco_final : $produto->preco;
                    ?>
                    
                    <!-- CARD DO PRODUTO -->
                    <div class="produto-card">
                        <!-- BADGE DE DESCONTO (SE TEM PROMOÇÃO) -->
                        <?php if($tem_promocao): ?>
                            <span class="badge-promocao">
                                -<?= number_format($produto->desconto_percentual, 0) ?>%
                            </span>
                        <?php endif; ?>
                        
                        <!-- BOTÃO DE FAVORITO -->
                        <?php if($id_cliente_logado): ?>
                            <!-- CLIENTE LOGADO: BOTÃO FUNCIONAL -->
                            <button class="btn-favorito <?= in_array($produto->id_produto, $favoritos_ids) ? 'favorito-ativo' : '' ?>" 
                                    onclick="toggleFavorito(<?= $produto->id_produto ?>, this)"
                                    data-produto-id="<?= $produto->id_produto ?>"
                                    title="<?= in_array($produto->id_produto, $favoritos_ids) ? 'Remover dos favoritos' : 'Adicionar aos favoritos' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
                                </svg>
                            </button>
                        <?php else: ?>
                            <!-- CLIENTE NÃO LOGADO: AVISO PARA LOGIN -->
                            <button class="btn-favorito" 
                                    onclick="toggleFavorito(<?= $produto->id_produto ?>, this)"
                                    title="Fazer login para adicionar aos favoritos">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
                                </svg>
                            </button>
                        <?php endif; ?>
                        
                        <!-- IMAGEM DO PRODUTO -->
                        <div class="produto-imagem">
                            <img src="assets/images/produtos/<?= $produto->imagem ?>" alt="<?= $produto->nome_produto ?>">
                            
                            <!-- BADGE DE ESTOQUE -->
                            <?php if($produto->stock <= 10 && $produto->stock > 0): ?>
                                <span class="badge-estoque estoque-baixo">Últimas unidades</span>
                            <?php elseif($produto->stock == 0): ?>
                                <span class="badge-estoque estoque-esgotado">Esgotado</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- INFORMAÇÕES DO PRODUTO -->
                        <div class="produto-info">
                            <!-- NOME DO PRODUTO -->
                            <h3 class="produto-nome"><?= $produto->nome_produto ?></h3>
                            
                            <!-- SEÇÃO DE PREÇOS -->
                            <div class="produto-preco-container">
                                <?php if($tem_promocao): ?>
                                    <!-- PRODUTO COM PROMOÇÃO -->
                                    <div class="preco-container">
                                        <!-- PREÇO ORIGINAL RISCADO -->
                                        <span class="preco-original text-center">
                                            <?= number_format($produto->preco, 2, ',', '.') ?> Akz
                                        </span>
                                        
                                        <!-- PREÇO PROMOCIONAL -->
                                        <div class="produto-preco">
                                            <span class="preco-valor preco-promocao">
                                                <?= number_format($preco_exibir, 2, ',', '.') ?>
                                            </span>
                                            <span class="preco-moeda">Akz</span>
                                        </div>
                                        
                                        <?php 
                                        // CALCULAR ECONOMIA E DIAS RESTANTES
                                        $economia = $produto->preco - $preco_exibir;
                                        $dias_restantes = ceil((strtotime($produto->data_fim) - time()) / 86400);
                                        ?>
                                        
                                        <!-- VALOR DE ECONOMIA -->
                                        <span class="economia">
                                            Economize <?= number_format($economia, 2, ',', '.') ?> Akz
                                        </span>
                                        
                                        <!-- AVISO DE EXPIRAÇÃO (SE FALTAM 3 DIAS OU MENOS) -->
                                        <?php if($dias_restantes <= 3 && $dias_restantes > 0): ?>
                                            <span class="expira-em">
                                                <i class="fas fa-clock"></i>
                                                Expira em <?= $dias_restantes ?> dia<?= $dias_restantes > 1 ? 's' : '' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- PRODUTO SEM PROMOÇÃO (PREÇO NORMAL) -->
                                    <div class="produto-preco">
                                        <span class="preco-valor">
                                            <?= number_format($produto->preco, 2, ',', '.') ?>
                                        </span>
                                        <span class="preco-moeda">Akz</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- INFORMAÇÃO DE ESTOQUE -->
                            <div class="produto-preco-estoque">
                                <div class="produto-estoque <?= $produto->stock > 0 ? 'estoque-disponivel' : 'estoque-esgotado' ?>">
                                    <?php if($produto->stock > 0): ?>
                                        <span>
                                            <?= $produto->stock ?> unidade<?= $produto->stock > 1 ? 's' : '' ?>
                                        </span>
                                    <?php else: ?>
                                        <span>Esgotado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- BOTÃO DE AÇÃO (ADICIONAR AO CARRINHO OU ESGOTADO) -->
                            <?php if($produto->stock > 0): ?>
                                <!-- PRODUTO DISPONÍVEL -->
                                <button class="btn-adicionar" onclick="adicionar_carrinho(<?= $produto->id_produto ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart-plus" viewBox="0 0 16 16">
                                        <path d="M9 5.5a.5.5 0 0 0-1 0V7H6.5a.5.5 0 0 0 0 1H8v1.5a.5.5 0 0 0 1 0V8h1.5a.5.5 0 0 0 0-1H9V5.5z"/>
                                        <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4h7a2 2 0 1 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                    </svg>
                                    Adicionar ao carrinho
                                </button>
                            <?php else: ?>
                                <!-- PRODUTO ESGOTADO -->
                                <button class="btn-esgotado" onclick="estoque()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-ban" viewBox="0 0 16 16">
                                        <path d="M15 8a6.97 6.97 0 0 0-1.71-4.584l-9.874 9.875A7 7 0 0 0 15 8M2.71 12.584l9.874-9.875a7 7 0 0 0-9.874 9.874ZM16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0"/>
                                    </svg>
                                    Sem estoque
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ========================================
                 SISTEMA DE PAGINAÇÃO
                 ======================================== -->
            <?php if ($totalPaginas > 1): ?>
                <div class="paginacao">
                    <nav aria-label="Paginação de produtos">
                        <ul class="pagination">
                            
                            <?php
                            // PARÂMETROS PARA MANTER NA PAGINAÇÃO
                            $categoriaPaginacao = isset($_GET['c']) ? $_GET['c'] : 'todos';
                            $buscaPaginacao = isset($_GET['busca']) ? '&busca=' . urlencode($_GET['busca']) : '';
                            $ordemPaginacao = isset($_GET['ordem']) ? '&ordem=' . $_GET['ordem'] : '';
                            $promocaoPaginacao = $apenas_promocao ? '&promocao=1' : '';
                            ?>

                            <!-- BOTÃO ANTERIOR -->
                            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?a=loja&c=<?= $categoriaPaginacao ?>&pagina=<?= max(1, $pagina - 1) ?><?= $buscaPaginacao ?><?= $ordemPaginacao ?><?= $promocaoPaginacao ?>" aria-label="Anterior">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>

                            <?php
                            // LÓGICA PARA EXIBIR RETICÊNCIAS
                            $mostrarElipsesAntes = $pagina > 4;
                            $mostrarElipsesDepois = $pagina < $totalPaginas - 3;
                            $inicio = max(1, $pagina - 1);
                            $fim = min($totalPaginas, $pagina + 1);
                            ?>

                            <!-- PRIMEIRA PÁGINA (COM RETICÊNCIAS SE NECESSÁRIO) -->
                            <?php if ($mostrarElipsesAntes): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?a=loja&c=<?= $categoriaPaginacao ?>&pagina=1<?= $buscaPaginacao ?><?= $ordemPaginacao ?><?= $promocaoPaginacao ?>">1</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>

                            <!-- PÁGINAS DO INTERVALO ATUAL -->
                            <?php for ($i = $inicio; $i <= $fim; $i++): ?>
                                <li class="page-item <?= $i == $pagina ? 'active' : '' ?>">
                                    <a class="page-link" href="?a=loja&c=<?= $categoriaPaginacao ?>&pagina=<?= $i ?><?= $buscaPaginacao ?><?= $ordemPaginacao ?><?= $promocaoPaginacao ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <!-- ÚLTIMA PÁGINA (COM RETICÊNCIAS SE NECESSÁRIO) -->
                            <?php if ($mostrarElipsesDepois): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="?a=loja&c=<?= $categoriaPaginacao ?>&pagina=<?= $totalPaginas ?><?= $buscaPaginacao ?><?= $ordemPaginacao ?><?= $promocaoPaginacao ?>">
                                        <?= $totalPaginas ?>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- BOTÃO PRÓXIMA -->
                            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
                                <a class="page-link" href="?a=loja&c=<?= $categoriaPaginacao ?>&pagina=<?= min($totalPaginas, $pagina + 1) ?><?= $buscaPaginacao ?><?= $ordemPaginacao ?><?= $promocaoPaginacao ?>" aria-label="Próxima">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</div>


<!-- ========================================
     MODAL: PRODUTO SEM ESTOQUE
     ======================================== -->
<div class="modal" id="modal-sem-estoque">
    <div class="modal-conteudo">
        <div class="modal-header">
            <svg class="modal-icon" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 16v2a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2"></path>
                <path d="M10.17 2.06 12 4l-1.83 1.94"></path>
                <path d="M16 10.17 14.06 12 16 13.83"></path>
                <path d="M7 12l7 0"></path>
                <path d="M21 18a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"></path>
                <path d="m21 18-6 0"></path>
            </svg>
        </div>
        
        <div class="modal-body">
            <h4 class="modal-titulo">Produto Indisponível</h4>
            <p class="modal-texto">Este produto está temporariamente fora de estoque.</p>
            <div class="modal-opcoes">
                <button class="modal-btn-notificar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z"/>
                    </svg>
                    Notificar quando disponível
                </button>
            </div>
        </div>
        
        <div class="modal-footer">
            <button onclick="fechar()" class="modal-btn-fechar">Continuar comprando</button>
        </div>
    </div>
</div>


<!-- ========================================
     MODAL: AVISO DE CATEGORIA ÁLCOOL
     ======================================== -->
<div class="modal" id="modal-aviso-alcool">
    <div class="modal-conteudo modal-aviso">
        <div class="modal-header modal-header-aviso">
            <svg class="modal-icon modal-icon-aviso" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3.05h16.94a2 2 0 0 0 1.71-3.05L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </div>
        
        <div class="modal-body">
            <h4 class="modal-titulo">Aviso Importante</h4>
            <p class="modal-texto">Você está acessando a categoria de <strong>Bebidas Alcoólicas</strong>.</p>
            <p class="modal-texto-secundario">Este conteúdo é restrito para maiores de idade. Ao continuar, você confirma que é maior de 18 anos.</p>
        </div>
        
        <div class="modal-footer modal-footer-aviso">
            <button onclick="fecharModalAviso()" class="modal-btn btn-cancelar">Voltar</button>
            <button onclick="confirmarCategoriaAlcool()" class="modal-btn modal-btn-confirmar">Confirmar e Continuar</button>
        </div>
    </div>
</div>


<!-- ========================================
     BOTÕES DE SCROLL (TOPO/RODAPÉ)
     ======================================== -->
<div class="scroll-buttons">
    <button id="scrollTopBtn" class="scroll-button scroll-top-hidden" title="Ir para o topo">
        <i class="fas fa-arrow-up"></i>
    </button>
    <button id="scrollBottomBtn" class="scroll-button" title="Ir para o fim">
        <i class="fas fa-arrow-down"></i>
    </button>
</div>


<!-- ========================================
    BIBLIOTECAS EXTERNAS

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
======================================== -->



<!-- ========================================
     CSS PARA FILTRO DE PROMOÇÃO
     ======================================== -->
<style>
    .filtro-promocao-container {
        display: flex;
        align-items: center;
        margin: 0 10px;
    }
    
    .filtro-promocao-toggle {
        display: flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
        margin: 0;
    }
    
    .filtro-promocao-toggle input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        margin-right: 8px;
        accent-color: #dc3545;
    }
    
    .filtro-promocao-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #495057;
        font-weight: 500;
    }
    
    .filtro-promocao-label svg {
        color: #dc3545;
    }
    
    .filtro-promocao-toggle:hover .filtro-promocao-label {
        color: #dc3545;
    }
    
    @media (max-width: 768px) {
        .filtro-promocao-container {
            margin: 10px 0;
            width: 100%;
        }
        
        .filtros-container {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>


<!-- ========================================
     JAVASCRIPT - FUNCIONALIDADES DA LOJA
     ======================================== -->
<script>
    
    // ==========================================
    // CONFIGURAÇÕES GLOBAIS E CACHE
    // ==========================================
    const CACHE_FAVORITOS = new Map();
    const DEBOUNCE_DELAY = 300; // MILISSEGUNDOS
    let debounceTimers = {};

    // ==========================================
    // FUNÇÃO: FEEDBACK VISUAL IMEDIATO
    // ==========================================
    function aplicarFeedbackImediato(botao, acao) {
        if (acao === 'adicionar') {
            botao.classList.add('favorito-ativo', 'animate-pulse');
            botao.style.transform = 'scale(1.2)';
        } else {
            botao.classList.remove('favorito-ativo');
            botao.style.transform = 'scale(0.9)';
        }
        
        setTimeout(() => {
            botao.style.transform = 'scale(1)';
            botao.classList.remove('animate-pulse');
        }, 200);
    }

    // ==========================================
    // FUNÇÃO: DEBOUNCE GENÉRICO
    // ==========================================
    function debounce(func, delay, key) {
        return function(...args) {
            if (debounceTimers[key]) {
                clearTimeout(debounceTimers[key]);
            }
            debounceTimers[key] = setTimeout(() => func.apply(this, args), delay);
        };
    }

    // NOVA FUNÇÃO: TOGGLE FILTRO DE PROMOÇÃO
    function toggleFiltroPromocao(ativo) {
        const urlParams = new URLSearchParams(window.location.search);
        const categoria = urlParams.get('c') || 'todos';
        const busca = urlParams.get('busca') ? '&busca=' + encodeURIComponent(urlParams.get('busca')) : '';
        const ordem = urlParams.get('ordem') ? '&ordem=' + urlParams.get('ordem') : '';
        
        let novaUrl = '?a=loja&c=' + categoria + busca + ordem;
        
        if (ativo) {
            novaUrl += '&promocao=1';
        }
        
        // Feedback visual
        const checkbox = document.getElementById('filtro-promocao');
        checkbox.disabled = true;
        checkbox.parentElement.style.opacity = '0.6';
        
        window.location.href = novaUrl;
    }

    // ==========================================
    // FUNÇÃO PRINCIPAL: TOGGLE FAVORITO
    // ==========================================
    function toggleFavorito(idProduto, botao) {
        // VERIFICAR SE O CLIENTE ESTÁ LOGADO
        const clienteLogado = <?= Store::clienteLogado() ? 'true' : 'false' ?>;
        
        if (!clienteLogado) {
            showToast("Faça login para adicionar favoritos", 'warning', 3000);
            return;
        }
        
        // PREVENIR MÚLTIPLOS CLIQUES
        if (botao.disabled) return;
        botao.disabled = true;
        
        const isFavorito = botao.classList.contains('favorito-ativo');
        const acao = isFavorito ? 'remover' : 'adicionar';
        
        // GUARDAR ESTADO VISUAL ANTERIOR PARA POSSÍVEL ROLLBACK
        const estadoAnterior = {
            classeFavorito: botao.classList.contains('favorito-ativo'),
            titulo: botao.title
        };
        
        // APLICAR FEEDBACK IMEDIATO (ANTES DA REQUISIÇÃO)
        aplicarFeedbackImediato(botao, acao);
        
        // REQUISIÇÃO OTIMIZADA COM PROMISE.ALL
        Promise.all([
            obterNomeProdutoCache(idProduto),
            executarAcaoFavorito(idProduto, acao)
        ])
        .then(([nomeProduto, data]) => {
            console.log('Resposta do servidor:', data);
            
            if (data.status === 'success') {
                // ATUALIZAR BADGE DE FAVORITOS CORRETAMENTE
                const incrementar = acao === 'adicionar';
                atualizarBadgeFavoritos(incrementar);
                
                // CONFIRMAR ESTADO VISUAL
                if (acao === 'adicionar') {
                    botao.classList.add('favorito-ativo');
                    botao.title = 'Remover dos favoritos';
                } else {
                    botao.classList.remove('favorito-ativo');
                    botao.title = 'Adicionar aos favoritos';
                }
                
                // ATUALIZAR CACHE LOCAL
                CACHE_FAVORITOS.set(idProduto, acao === 'adicionar');
                
                // EXIBIR TOAST APROPRIADO
                const mensagem = acao === 'adicionar' 
                    ? `${nomeProduto} adicionado aos favoritos!` 
                    : `${nomeProduto} removido dos favoritos`;
                const tipo = acao === 'adicionar' ? 'favorito' : 'desfavorito';
                showToast(mensagem, tipo, 2000);
                
            } else if (data.status === 'error') {
                // REVERTER FEEDBACK VISUAL
                if (estadoAnterior.classeFavorito) {
                    botao.classList.add('favorito-ativo');
                } else {
                    botao.classList.remove('favorito-ativo');
                }
                botao.title = estadoAnterior.titulo;
                
                // VERIFICAR SE PRODUTO JÁ EXISTE NOS FAVORITOS
                if (data.message && data.message.toLowerCase().includes('já está')) {
                    // FORÇAR ESTADO CORRETO
                    botao.classList.add('favorito-ativo');
                    botao.title = 'Remover dos favoritos';
                    CACHE_FAVORITOS.set(idProduto, true);
                    
                    // SINCRONIZAR BADGE COM SERVIDOR
                    sincronizarBadgeComServidor();
                    
                    showToast('Este produto já está nos seus favoritos', 'info', 2000);
                } else if (data.redirect === 'login') {
                    showToast(data.message || 'É necessário fazer login', 'warning', 2000);
                    setTimeout(() => window.location.href = '?a=login', 2000);
                } else {
                    showToast(data.message || 'Erro ao processar favorito', 'error', 2000);
                }
            }
        })
        .catch(error => {
            console.error('ERRO:', error);
            
            // REVERTER FEEDBACK VISUAL COMPLETAMENTE
            if (estadoAnterior.classeFavorito) {
                botao.classList.add('favorito-ativo');
            } else {
                botao.classList.remove('favorito-ativo');
            }
            botao.title = estadoAnterior.titulo;
            
            showToast('Erro ao processar solicitação. Tente novamente.', 'error', 2000);
            
            // SINCRONIZAR COM SERVIDOR EM CASO DE ERRO
            sincronizarBadgeComServidor();
        })
        .finally(() => {
            // REABILITAR BOTÃO APÓS DELAY
            setTimeout(() => {
                botao.disabled = false;
            }, 300);
        });
    }

    // ==========================================
    // FUNÇÃO: ATUALIZAR BADGE DE FAVORITOS
    // ==========================================
    function atualizarBadgeFavoritos(incrementar = true) {
        const badgeFavoritos = document.getElementById('badge-favoritos');
        
        if (!badgeFavoritos) {
            console.warn('Badge de favoritos não encontrado');
            return;
        }
        
        // OBTER VALOR ATUAL (CONSIDERAR BADGE ESCONDIDO COMO 0)
        let totalAtual = 0;
        if (badgeFavoritos.style.display !== 'none') {
            const textoAtual = badgeFavoritos.textContent.trim();
            if (textoAtual === '99+') {
                totalAtual = 99;
            } else {
                totalAtual = parseInt(textoAtual) || 0;
            }
        }
        
        console.log('Badge atual:', totalAtual, 'Incrementar:', incrementar);
        
        // CALCULAR NOVO TOTAL
        let novoTotal = incrementar ? totalAtual + 1 : Math.max(0, totalAtual - 1);
        
        console.log('Novo total:', novoTotal);
        
        // ATUALIZAR VISUALIZAÇÃO
        if (novoTotal > 0) {
            badgeFavoritos.textContent = novoTotal > 99 ? '99+' : novoTotal;
            badgeFavoritos.style.display = '';
            
            // ANIMAÇÃO DE ATUALIZAÇÃO
            badgeFavoritos.style.transform = 'scale(1.3)';
            setTimeout(() => {
                badgeFavoritos.style.transform = 'scale(1)';
            }, 200);
        } else {
            badgeFavoritos.style.display = 'none';
            badgeFavoritos.textContent = '0';
        }
    }

    // ==========================================
    // FUNÇÃO: SINCRONIZAR BADGE COM SERVIDOR
    // ==========================================
    async function sincronizarBadgeComServidor() {
        try {
            const response = await fetch('?a=contar_favoritos_ajax');
            const data = await response.json();
            
            if (data.status === 'success' && typeof data.total !== 'undefined') {
                const badgeFavoritos = document.getElementById('badge-favoritos');
                
                if (!badgeFavoritos) return;
                
                const total = parseInt(data.total) || 0;
                
                console.log('Sincronizando badge. Total do servidor:', total);
                
                if (total > 0) {
                    badgeFavoritos.textContent = total > 99 ? '99+' : total;
                    badgeFavoritos.style.display = '';
                } else {
                    badgeFavoritos.style.display = 'none';
                    badgeFavoritos.textContent = '0';
                }
            }
        } catch (error) {
            console.error('Erro ao sincronizar badge:', error);
        }
    }

    // ==========================================
    // FUNÇÃO: OBTER NOME DO PRODUTO COM CACHE
    // ==========================================
    const cacheProdutos = new Map();

    async function obterNomeProdutoCache(idProduto) {
        // VERIFICAR CACHE PRIMEIRO
        if (cacheProdutos.has(idProduto)) {
            return cacheProdutos.get(idProduto);
        }
        
        try {
            const response = await axios.get('?a=obter_produto&id_produto=' + idProduto);
            const nomeProduto = response.data && response.data.nome_produto 
                ? response.data.nome_produto 
                : 'Produto';
            
            // ARMAZENAR NO CACHE
            cacheProdutos.set(idProduto, nomeProduto);
            return nomeProduto;
        } catch (error) {
            console.error('Erro ao obter produto:', error);
            return 'Produto';
        }
    }

    // ==========================================
    // FUNÇÃO: EXECUTAR AÇÃO DE FAVORITO
    // ==========================================
    async function executarAcaoFavorito(idProduto, acao) {
        const acaoCompleta = acao === 'adicionar' ? 'adicionar_favorito' : 'remover_favorito';
        
        try {
            const response = await fetch('?a=' + acaoCompleta + '&id=' + idProduto, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
                throw new Error('Erro HTTP: ' + response.status);
            }
            
            const text = await response.text();
            
            // EXTRAIR JSON DA RESPOSTA
            const jsonStart = text.indexOf('{');
            const jsonEnd = text.lastIndexOf('}') + 1;
            
            if (jsonStart !== -1 && jsonEnd > jsonStart) {
                const jsonText = text.substring(jsonStart, jsonEnd);
                const data = JSON.parse(jsonText);
                
                // VALIDAR ESTRUTURA DA RESPOSTA
                if (!data.status) {
                    throw new Error('Resposta inválida do servidor');
                }
                
                return data;
            } else {
                throw new Error('Nenhum JSON válido encontrado na resposta');
            }
        } catch (error) {
            console.error('Erro na requisição:', error);
            throw error;
        }
    }

    // ==========================================
    // FUNÇÃO: ALTERNAR ORDENAÇÃO
    // ==========================================
    function alterarOrdenacao(valor) {
        const urlParams = new URLSearchParams(window.location.search);
        const categoria = urlParams.get('c') || 'todos';
        const busca = urlParams.get('busca') ? '&busca=' + encodeURIComponent(urlParams.get('busca')) : '';
        const promocao = urlParams.get('promocao') === '1' ? '&promocao=1' : '';
        
        // Feedback visual imediato
        const select = document.getElementById('ordenacao');
        select.style.opacity = '0.6';
        select.disabled = true;
        
        const novaUrl = '?a=loja&c=' + categoria + '&ordem=' + valor + busca + promocao;
        window.location.href = novaUrl;
    }


    // ==========================================
    // MODAL DE ÁLCOOL - VERIFICAÇÃO DE IDADE
    // ==========================================
    let urlAlcoolRedirect = '';

    function verificarCategoriaAlcool(event) {
        event.preventDefault();
        
        const categoria = event.target.closest('a').getAttribute('data-categoria');
        
        if (categoria && normalizarCategoria(categoria) === normalizarCategoria('Álcool')) {
            urlAlcoolRedirect = '?a=loja&c=' + encodeURIComponent(categoria);
            abrirModalAviso();
            return false;
        }
        
        window.location.href = event.target.closest('a').getAttribute('href');
        return false;
    }

    function normalizarCategoria(cat) {
        return cat.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function abrirModalAviso() {
        const modal = document.getElementById('modal-aviso-alcool');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function fecharModalAviso() {
        const modal = document.getElementById('modal-aviso-alcool');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        urlAlcoolRedirect = '';
        window.location.href = '?a=loja&c=todos';
    }

    function confirmarCategoriaAlcool() {
        sessionStorage.setItem('alcool_confirmado', 'true');
        if (urlAlcoolRedirect) {
            window.location.href = urlAlcoolRedirect;
        }
    }

    // ==========================================
    // SCROLL BUTTONS - OTIMIZADO
    // ==========================================
    let scrollTicking = false;

    function otimizarScroll() {
        if (!scrollTicking) {
            window.requestAnimationFrame(() => {
                const scrollTopBtn = document.getElementById("scrollTopBtn");
                const scrollBottomBtn = document.getElementById("scrollBottomBtn");
                
                // BOTÃO DE SCROLL PARA O TOPO
                if (document.documentElement.scrollTop > 100) {
                    scrollTopBtn.classList.remove("scroll-top-hidden");
                } else {
                    scrollTopBtn.classList.add("scroll-top-hidden");
                }
                
                // BOTÃO DE SCROLL PARA O RODAPÉ
                if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
                    scrollBottomBtn.classList.add("scroll-bottom-hidden");
                } else {
                    scrollBottomBtn.classList.remove("scroll-bottom-hidden");
                }
                
                scrollTicking = false;
            });
            
            scrollTicking = true;
        }
    }

    // ==========================================
    // FUNÇÃO: PRÉ-CARREGAR PRODUTOS VISÍVEIS
    // ==========================================
    function preCarregarProdutosVisiveis() {
        const botoesFavoritos = document.querySelectorAll('.btn-favorito[data-produto-id]');
        
        botoesFavoritos.forEach(botao => {
            const idProduto = parseInt(botao.getAttribute('data-produto-id'));
            
            // PRÉ-CARREGAR APENAS PRODUTOS VISÍVEIS NA TELA
            const rect = botao.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                obterNomeProdutoCache(idProduto);
            }
        });
    }

    // ==========================================
    // FUNÇÃO: CARREGAR ECONOMIA DO CLIENTE
    // ==========================================
    async function carregarEconomiaCliente() {
        try {
            const response = await fetch('?a=economia_promocoes_ajax');
            const data = await response.json();
            
            if (data.sucesso && data.economia_total > 0) {
                const widget = document.getElementById('economia-widget');
                const valorElement = document.getElementById('economia-total-valor');
                
                // FORMATAR VALOR NO PADRÃO ANGOLANO
                const valorFormatado = parseFloat(data.economia_total).toLocaleString('pt-AO', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                
                valorElement.innerHTML = valorFormatado + ' <span class="fs-6">Akz</span>';
                widget.style.display = 'block';
            }
        } catch (error) {
            console.error('Erro ao carregar economia:', error);
            // ESCONDER WIDGET EM CASO DE ERRO
            const widget = document.getElementById('economia-widget');
            if (widget) {
                widget.style.display = 'none';
            }
        }
    }

    // ==========================================
    // INICIALIZAÇÃO DO DOCUMENTO
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        // VERIFICAR CATEGORIA ÁLCOOL
        const urlParams = new URLSearchParams(window.location.search);
        const categoriaAtual = urlParams.get('c');
        
        if (categoriaAtual && normalizarCategoria(categoriaAtual) === normalizarCategoria('Álcool')) {
            const alcoolConfirmado = sessionStorage.getItem('alcool_confirmado');
            if (!alcoolConfirmado) {
                abrirModalAviso();
            }
        }
        
        // SCROLL LISTENERS OTIMIZADOS
        window.addEventListener('scroll', otimizarScroll, { passive: true });
        
        const scrollTopBtn = document.getElementById("scrollTopBtn");
        const scrollBottomBtn = document.getElementById("scrollBottomBtn");
        
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener("click", function() {
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
        }
        
        if (scrollBottomBtn) {
            scrollBottomBtn.addEventListener("click", function() {
                window.scrollTo({ top: document.body.scrollHeight, behavior: "smooth" });
            });
        }
        
        // FECHAR MODAL AO CLICAR FORA
        window.addEventListener('click', function(event) {
            const modalAviso = document.getElementById('modal-aviso-alcool');
            if (event.target == modalAviso) {
                fecharModalAviso();
            }
        });
        
        // PRÉ-CARREGAR NOMES DE PRODUTOS VISÍVEIS
        preCarregarProdutosVisiveis();
        
        // SINCRONIZAR BADGE AO CARREGAR PÁGINA
        sincronizarBadgeComServidor();
        
        // CARREGAR ECONOMIA DO CLIENTE (SE LOGADO)
        <?php if($id_cliente_logado): ?>
        carregarEconomiaCliente();
        <?php endif; ?>
        
        // INJETAR CSS PARA ANIMAÇÕES
        const style = document.createElement('style');
        style.textContent = `
            .btn-favorito {
                transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), 
                            opacity 0.2s ease;
            }
            
            .btn-favorito:active {
                transform: scale(0.95) !important;
            }
            
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }
            
            .animate-pulse {
                animation: pulse 0.3s ease-in-out;
            }
            
            #ordenacao {
                transition: opacity 0.2s ease;
            }
            
            #badge-favoritos {
                transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                            opacity 0.2s ease;
            }
        `;
        document.head.appendChild(style);
    });
</script>