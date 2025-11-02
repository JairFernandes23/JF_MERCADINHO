<?php use core\classes\Store;?>

<body>
    <div class="conteudo-pagina">
        <div class="painel-conta">
            <!-- MENU LATERAL COM INFORMAÇÕES DO USUÁRIO -->
            <div class="buttons">
                <?php include(__DIR__ . '/perfil_navegacao.php')?>           
            </div>
            
            <!-- ÁREA DE CONTEÚDO PRINCIPAL -->
            <div class="conteudo-principal">
                <div class="topo-conteudo">
                    <h2 class="titulo-secao">Histórico de encomendas</h2>
                </div>
                
                <!-- FORMULÁRIO DE PESQUISA E FILTRO -->
                <div class="filtro-pesquisa">
                    <form action="?a=historico_encomendas" method="GET" class="form-filtro">
                        <input type="hidden" name="a" value="historico_encomendas">
                        
                        <div class="row">
                            <div class="col-lg-6 col-md-12 mb-3">
                                <input type="text" name="pesquisa" class="form-control" placeholder="Pesquisar por código..." value="<?= isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '' ?>">
                            </div>
                            <div class="col-lg-4 col-md-8 col-sm-8 mb-3">
                                <select name="estado" class="form-select">
                                    <option value="">Todos os estados</option>
                                    <option value="pendente" <?= (isset($_GET['estado']) && $_GET['estado'] == 'pendente') ? 'selected' : '' ?>>Pendente</option>
                                    <option value="em processamento" <?= (isset($_GET['estado']) && $_GET['estado'] == 'em processamento') ? 'selected' : '' ?>>Em Processamento</option>
                                    <option value="enviada" <?= (isset($_GET['estado']) && $_GET['estado'] == 'enviada') ? 'selected' : '' ?>>Enviada</option>
                                    <option value="concluida" <?= (isset($_GET['estado']) && $_GET['estado'] == 'concluida') ? 'selected' : '' ?>>Concluída</option>
                                    <option value="cancelada" <?= (isset($_GET['estado']) && $_GET['estado'] == 'cancelada') ? 'selected' : '' ?>>Cancelada</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-4 mb-3">
                                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                            </div>
                        </div>
                    </form>
                </div>
        
                <!-- SEÇÃO DE TODAS ENCOMENDAS -->
                <div class="secao-historico mt-3">
                    <div class="cabecalho-historico">
                        <h3 class="titulo-historico"></h3>
                    </div>
                    
                    <?php if (count($encomendas_paginadas) == 0) : ?>
                        <p class="empty-orders">Não existem encomendas registradas.</p>
                    <?php else : ?>
                        <div class="tabela-responsiva">
                            <table class="tabela-historico table table-secondary table-hover">
                                <thead class="table-dark">
                                    <tr class="letras_tabela">
                                        <th class="text-center">Código</th>
                                        <th class="text-center">Data</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Mostrar apenas as encomendas paginadas
                                    foreach ($encomendas_paginadas as $encomenda) : 
                                    ?>
                                        <tr>
                                            <td class="dados-bloco text-center"><?= $encomenda->codigo_encomenda ?></td>
                                            <td class="dados-bloco text-center"><?= $encomenda->data_encomenda ?></td>
                                            <td class="text-center">
                                                <?php
                                                $classe_status = 'etiqueta-pendente';
                                                if (strtolower($encomenda->estado) == 'concluida') {
                                                    $classe_status = 'etiqueta-concluido';
                                                } elseif (strtolower($encomenda->estado) == 'em processamento') {
                                                    $classe_status = 'etiqueta-em-processamento';
                                                } elseif (strtolower($encomenda->estado) == 'cancelada') {
                                                    $classe_status = 'etiqueta-cancelado';
                                                } elseif (strtolower($encomenda->estado) == 'enviada') {
                                                    $classe_status = 'etiqueta-enviado';
                                                }
                                                ?>
                                                <span class="etiqueta-pedido <?= $classe_status ?>"><?= $encomenda->estado ?></span>
                                            </td>
                                            <td class="text-center">
                                                <div class="grupo-acoes">
                                                    <a href="?a=detalhe_encomenda&id=<?= Store::aesEncriptar($encomenda->id_encomenda) ?>" class="botao-acao-ver" title="Ver Detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if (strtolower($encomenda->estado) == 'pendente'): ?>
                                                    <button class="botao-acao" title="Encomenda para ser paga">
                                                        <i class="fas fa-clock"></i>
                                                    </button>
                                                    
                                                    <?php elseif (strtolower($encomenda->estado) == 'em processamento'): ?>
                                                    <button class="botao-acao" title="Preparando à encomenda">
                                                        <i class="fas fa-clock-rotate-left"></i>
                                                    </button>
                                                    
                                                    <?php elseif (strtolower($encomenda->estado) == 'cancelada'): ?>
                                                    <button class="botao-acao" title="Comprar Novamente">
                                                        <i class="fas fa-redo"></i>
                                                    </button>

                                                    <?php elseif (strtolower($encomenda->estado) == 'enviada'): ?>
                                                    <button class="botao-acao" title="Rastrear Pedido">
                                                        <i class="fas fa-truck"></i>
                                                    </button>

                                                    <?php elseif (strtolower($encomenda->estado) == 'concluida'): ?>
                                                    <button class="botao-acao" title="Encomenda concluída">
                                                        <i class="fas fa-check"></i>
                                                    </button> 
  
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!--  PAGINAÇÃO -->
                        <div class="row mt-3">
                            <div class="col-md-6 col-sm-12 mb-2">
                                <p>Mostrando <strong><?= count($encomendas_paginadas) ?></strong> de <strong><?= $total_encomendas ?></strong> encomendas.</p>
                            </div>
                            <div class="col-md-6 col-sm-12 text-md-end text-center">
                                <nav aria-label="Navegação de páginas">
                                    <ul class="pagination justify-content-md-end justify-content-center">
                                        <?php
                                        // Link para página anterior
                                        $disabled = ($pagina_atual <= 1) ? 'disabled' : '';
                                        $prev_page = max(1, $pagina_atual - 1);
                                        
                                        // Parâmetros atuais de filtro
                                        $params = [];
                                        if(isset($_GET['pesquisa']) && !empty($_GET['pesquisa'])) {
                                            $params[] = 'pesquisa=' . urlencode($_GET['pesquisa']);
                                        }
                                        if(isset($_GET['estado']) && !empty($_GET['estado'])) {
                                            $params[] = 'estado=' . urlencode($_GET['estado']);
                                        }
                                        $query_string = !empty($params) ? '&' . implode('&', $params) : '';
                                        ?>
                                        
                                        <li class="page-item <?= $disabled ?>">
                                            <a class="page-link" href="?a=historico_encomendas&pagina=<?= $prev_page . $query_string ?>" aria-label="Anterior">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                        
                                        <?php
                                        // Gerar links de paginação
                                        $start_page = max(1, $pagina_atual - 1);
                                        $end_page = min($total_paginas, $pagina_atual + 1);
                                        
                                        // Mostrar menos páginas em telas pequenas
                                        for ($i = $start_page; $i <= $end_page; $i++): 
                                            $active = ($i == $pagina_atual) ? 'active' : '';
                                        ?>
                                            <li class="page-item <?= $active ?>">
                                                <a class="page-link" href="?a=historico_encomendas&pagina=<?= $i . $query_string ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        
                                        <?php
                                        // Link para próxima página
                                        $disabled = ($pagina_atual >= $total_paginas) ? 'disabled' : '';
                                        $next_page = min($total_paginas, $pagina_atual + 1);
                                        ?>
                                        
                                        <li class="page-item <?= $disabled ?>">
                                            <a class="page-link" href="?a=historico_encomendas&pagina=<?= $next_page . $query_string ?>" aria-label="Próxima">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>