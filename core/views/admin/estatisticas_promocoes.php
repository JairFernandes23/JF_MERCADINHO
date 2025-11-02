<style>
    :root {
        --primary: #2563eb;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --purple: #8b5cf6;
        --indigo: #6366f1;
        --teal: #14b8a6;
        --pink: #ec4899;
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #dadadaff;
        --gray-600: #4b5563;
        --gray-900: #111827;
    }

    body {
        background-color: var(--gray-50);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .stats-container {
        padding: 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Filtros Simplificados */
     .filter-section {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 24px;
        border: 1px solid var(--gray-200);
    }

    .filter-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: var(--gray-900);
        font-size: 13px;
    }

    .filter-group select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid var(--gray-200);
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-filter, .btn-export {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .btn-filter {
        background: var(--primary);
        color: white;
    }

    .btn-filter:hover {
        background: #1d4ed8;
    }

    .btn-export {
        background: var(--success);
        color: white;
    }

    .btn-export:hover {
        background: #059669;
    }

    /* Cards de Métricas */
    .metric-card {
        background: white;
        border-radius: 8px;
        padding: 16px;
        border: 1px solid var(--gray-200);
        height: 100%;
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }


    /* Seção de Conteúdo */
    .content-card {
        background: white;
        padding: 24px;
        border-radius: 8px;
        border: 1px solid var(--gray-200);
        margin-bottom: 24px;
    }

    .content-card h3 {
        margin: 0 0 20px 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--gray-900);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .content-card h3 i {
        color: var(--purple);
    }


    /* Tabelas Simplificadas */
    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 10px;
        border-bottom: 2px solid var(--gray-200);
        font-weight: 600;
        font-size: 13px;
        background: var(--gray-50);
        white-space: nowrap;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid var(--gray-100);
        font-size: 13px;
    }

    tr:hover {
        background: var(--gray-50);
    }

    /* Controle de Linhas Visíveis */
    .table-rows-limited tbody tr {
        display: none;
    }

    .table-rows-limited tbody tr.visible-row {
        display: table-row;
    }

    .product-image {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid var(--gray-200);
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .show-more-container {
        text-align: center;
        padding: 16px;
        border-top: 1px solid var(--gray-200);
    }

    .btn-show-more {
        background: var(--gray-100);
        color: var(--gray-900);
        padding: 8px 20px;
        border: 1px solid var(--gray-200);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.2s;
    }

    .btn-show-more:hover {
        background: var(--gray-200);
    }

    /* Badges */
    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    .badge-secondary { background: #e2e3e5; color: #383d41; }

    .badge-ativa { background: #d4edda; color: #155724; }
    .badge-agendada { background: #d1ecf1; color: #0c5460; }
    .badge-expirada { background: #f8d7da; color: #721c24; }
    .badge-futura { background: #fff3cd; color: #856404; }
    .badge-emandamento { background: #d4edda; color: #155724; }
    .badge-finalizada { background: #e2e3e5; color: #383d41; }

    .desconto-badge {
        background: var(--purple);
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 12px;
    }

    /* Tabs */
    .tabs {
        display: flex;
        gap: 4px;
        border-bottom: 2px solid var(--gray-200);
        margin-bottom: 20px;
        overflow-x: auto;
    }

    .tab {
        padding: 10px 16px;
        border: none;
        background: none;
        cursor: pointer;
        font-weight: 500;
        color: var(--gray-600);
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        font-size: 14px;
        white-space: nowrap;
    }

    .tab:hover {
        color: #ee5337;
    }

    .tab.active {
        color: #ee5337;
        border-bottom-color: #ee5337;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Progress Bar */
    .progress-bar-container {
        width: 100%;
        height: 6px;
        background: var(--gray-200);
        border-radius: 3px;
        overflow: hidden;
        margin-top: 4px;
    }

    .progress-bar {
        height: 100%;
        background: var(--success);
        transition: width 0.3s;
    }

    /* Preços */
    .preco-original {
        text-decoration: line-through;
        color: var(--gray-600);
        font-size: 12px;
    }

    .preco-promocional {
        color: var(--danger);
        font-weight: 600;
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .stats-container {
            padding: 12px;
        }
        
        .metrics-grid {
            grid-template-columns: 1fr;
        }

        .filter-row {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
        }

        .metric-value {
            font-size: 24px;
        }
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- MENU LATERAL -->
            <div class="col-md-2">
                <?php include(__DIR__ . '/layouts/admin_menu.php')?>
            </div>

            <!-- CONTEÚDO PRINCIPAL -->
            <div class="col-md-10 col-lg-10 py-4 px-4">
                <div class="stats-container">

                    <!-- CABEÇALHO -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card shadow-sm mb-3">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <h5 class="d-inline mb-0">
                                            <i class="fas fa-tags text-purple"></i> Estatísticas de Promoções
                                        </h5>
                                        <p class="text-muted small mb-0 mt-1">Análise de desempenho das promoções</p>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <a href="?a=lista_promocoes" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-arrow-left"></i> Voltar
                                        </a>
                                        <a href="?a=exportar_estatisticas_promocoes&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>" 
                                            class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel"></i> Exportar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FILTROS -->
                    <div class="filter-section">
                        <form method="GET" action="">
                            <input type="hidden" name="a" value="estatisticas_promocoes">
                            <div class="filter-row">
                                <div class="filter-group">
                                    <label><i class="fas fa-calendar-alt"></i> Ano</label>
                                    <select name="ano">
                                        <?php foreach($anos_disponiveis as $ano_disp): ?>
                                            <option value="<?= $ano_disp->ano ?>" <?= $ano_selecionado == $ano_disp->ano ? 'selected' : '' ?>>
                                                <?= $ano_disp->ano ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="filter-group">
                                    <label><i class="fas fa-calendar-day"></i> Mês</label>
                                    <select name="mes">
                                        <option value="">Todos os meses</option>
                                        <?php 
                                        $meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 
                                                  'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
                                        for($i = 1; $i <= 12; $i++): 
                                        ?>
                                            <option value="<?= $i ?>" <?= $mes_selecionado == $i ? 'selected' : '' ?>>
                                                <?= $meses[$i-1] ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn-filter">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- CARDS DE RESUMO -->
                    <div class="content-card mb-4">
                        <h3><i class="fas fa-chart-line"></i> Resumo Geral</h3>
                        <div class="row">
                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="metric-card" style="border-left: 4px solid #8b5cf6;">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="metric-icon" style="background: #ede9fe; color: #8b5cf6;">
                                                <i class="fas fa-tags"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">TOTAL PROMOÇÕES</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= number_format($resumo->total_promocoes, 0, ',', '.') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="metric-card" style="border-left: 4px solid #10b981;">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="metric-icon" style="background: #d1fae5; color: #10b981;">
                                                <i class="fas fa-bolt"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">ATIVAS AGORA</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= number_format($resumo->promocoes_ativas_agora, 0, ',', '.') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="metric-card" style="border-left: 4px solid #f59e0b;">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="metric-icon" style="background: #fef3c7; color: #f59e0b;">
                                                <i class="fas fa-percent"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">DESCONTO MÉDIO</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= number_format($resumo->desconto_medio, 1, ',', '.') ?>%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-6 mb-3">
                                <div class="metric-card" style="border-left: 4px solid #ef4444;">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="metric-icon" style="background: #fee2e2; color: #ef4444;">
                                                <i class="fas fa-piggy-bank"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">ECONOMIA POTENCIAL</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= number_format($resumo->economia_total_potencial, 2, ',', '.') ?> Akz</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TABS NAVIGATION-->
                    <div class="tabs">
                        <button class="tab active" onclick="switchTab(event, 'overview')">
                            <i class="fas fa-chart-pie"></i> Visão Geral
                        </button>
                        <button class="tab" onclick="switchTab(event, 'products')">
                            <i class="fas fa-box"></i> Produtos
                        </button>
                        <button class="tab" onclick="switchTab(event, 'performance')">
                            <i class="fas fa-chart-bar"></i> Desempenho
                        </button>
                        <button class="tab" onclick="switchTab(event, 'calendar')">
                            <i class="fas fa-calendar"></i> Calendário
                        </button>
                    </div>

                    <!-- TAB: VISÃO GERAL -->
                    <div id="overview" class="tab-content active">
                        
                        <!-- PROMOÇÕES POR CATEGORIA -->
                        <?php if(!empty($promocoes_categoria)): ?>
                        <div class="content-card">
                            <h3>Promoções por Categoria</h3>
                            <div class="table-container">
                                <table class="table-rows-limited" data-limit="5">
                                    <thead>
                                        <tr>
                                            <th>Categoria</th>
                                            <th>Total</th>
                                            <th>Desconto Médio</th>
                                            <th>Economia</th>
                                            <th>Performance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $max_promocoes = max(array_column((array)$promocoes_categoria, 'total_promocoes'));
                                        $row_index = 0;
                                        foreach($promocoes_categoria as $cat): 
                                            $percentage = ($cat->total_promocoes / $max_promocoes) * 100;
                                            $row_class = $row_index < 5 ? 'visible-row' : '';
                                            $row_index++;
                                        ?>
                                        <tr class="<?= $row_class ?>">
                                            <td><strong><?= $cat->categoria ?></strong></td>
                                            <td><?= number_format($cat->total_promocoes, 0, ',', '.') ?></td>
                                            <td><span class="desconto-badge"><?= number_format($cat->desconto_medio, 1, ',', '.') ?>%</span></td>
                                            <td><?= number_format($cat->economia_total, 2, ',', '.') ?> Akz</td>
                                            <td>
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar" style="width: <?= $percentage ?>%"></div>
                                                </div>
                                                <small class="text-muted"><?= number_format($percentage, 1) ?>%</small>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php if(count($promocoes_categoria) > 5): ?>
                                <div class="show-more-container">
                                    <button class="btn-show-more" onclick="toggleRows(this)">
                                        <i class="fas fa-chevron-down"></i> Mostrar mais (<?= count($promocoes_categoria) - 5 ?>)
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- PROMOÇÕES DO PERÍODO -->
                        <?php if(!empty($promocoes_periodo)): ?>
                        <div class="content-card">
                            <h3>Promoções do Período</h3>
                            <div class="table-container">
                                <table class="table-rows-limited" data-limit="8">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Preços</th>
                                            <th>Desconto</th>
                                            <th>Período</th>
                                            <th>Status</th>
                                            <th>Vendidos</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $row_index = 0;
                                        foreach($promocoes_periodo as $promo): 
                                            $row_class = $row_index < 8 ? 'visible-row' : '';
                                            $row_index++;
                                        ?>
                                        <tr class="<?= $row_class ?>">
                                            <td><strong><?= $promo->nome_produto ?></strong></td>
                                            <td><?= $promo->categoria ?></td>
                                            <td>
                                                <div class="preco-original"><?= number_format($promo->preco, 2, ',', '.') ?> Akz</div>
                                                <div class="preco-promocional"><?= number_format($promo->preco_promocional, 2, ',', '.') ?> Akz</div>
                                            </td>
                                            <td><span class="desconto-badge"><?= number_format($promo->desconto_percentual, 1, ',', '.') ?>%</span></td>
                                            <td>
                                                <small>
                                                    <?= date('d/m/Y', strtotime($promo->data_inicio)) ?><br>
                                                    <?= date('d/m/Y', strtotime($promo->data_fim)) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= strtolower(str_replace(' ', '', $promo->status_promocao)) ?>">
                                                    <?= $promo->status_promocao ?>
                                                </span>
                                            </td>
                                            <td><?= number_format($promo->produtos_vendidos, 0, ',', '.') ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php if(count($promocoes_periodo) > 8): ?>
                                <div class="show-more-container">
                                    <button class="btn-show-more" onclick="toggleRows(this)">
                                        <i class="fas fa-chevron-down"></i> Mostrar mais (<?= count($promocoes_periodo) - 8 ?>)
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB: PRODUTOS -->
                    <div id="products" class="tab-content">
                        <?php if(!empty($produtos_mais_promovidos)): ?>
                        <div class="content-card">
                            <h3>Top 10 Produtos Mais Promovidos</h3>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Vezes</th>
                                            <th>Desconto Médio</th>
                                            <th>Maior Desconto</th>
                                            <th>Dias Promo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $pos = 1; foreach($produtos_mais_promovidos as $prod): ?>
                                        <tr>
                                            <td><strong><?= $pos++ ?></strong></td>
                                            <td>
                                                <div class="product-info">
                                                    <?php if($prod->imagem): ?>
                                                    <img src="<?= BASE_URL ?>assets/images/produtos/<?= $prod->imagem ?>" 
                                                         alt="<?= $prod->nome_produto ?>"
                                                         class="product-image">
                                                    <?php endif; ?>
                                                    <span><strong><?= $prod->nome_produto ?></strong></span>
                                                </div>
                                            </td>
                                            <td><?= $prod->categoria ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?= $prod->vezes_promovido ?>x
                                                </span>
                                            </td>
                                            <td><span class="desconto-badge"><?= number_format($prod->desconto_medio, 1, ',', '.') ?>%</span></td>
                                            <td>
                                                <span class="badge badge-danger">
                                                    <?= number_format($prod->maior_desconto, 1, ',', '.') ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?= $prod->total_dias_em_promocao ?> dias
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB: DESEMPENHO -->
                    <div id="performance" class="tab-content">
                        <?php if(!empty($efetividade)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-chart-line"></i> Efetividade das Promoções (ROI e Vendas)</h3>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-info-circle"></i> 
                                Análise de retorno sobre investimento e impacto nas vendas durante o período promocional
                            </p>
                            <div class="table-container">
                                <table class="table-rows-limited" data-limit="10">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Desconto</th>
                                            <th>Vendidos</th>
                                            <th>Receita</th>
                                            <th>Custo</th>
                                            <th>ROI</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $row_index = 0;
                                        foreach($efetividade as $ef): 
                                            $roi = $ef->perda_desconto > 0 ? (($ef->receita_gerada - $ef->perda_desconto) / $ef->perda_desconto) * 100 : 0;
                                            $roi_color = $roi > 100 ? '#10b981' : ($roi > 50 ? '#f59e0b' : '#ef4444');
                                            $row_class = $row_index < 10 ? 'visible-row' : '';
                                            $row_index++;
                                        ?>
                                        <tr class="<?= $row_class ?>">
                                            <td><strong><?= $ef->nome_produto ?></strong></td>
                                            <td><span class="desconto-badge"><?= number_format($ef->desconto_percentual, 1, ',', '.') ?>%</span></td>
                                            <td><strong><?= number_format($ef->vendidos_durante_promocao, 0, ',', '.') ?></strong></td>
                                            <td style="color: var(--success);">
                                                <?= number_format($ef->receita_gerada, 2, ',', '.') ?> Akz
                                            </td>
                                            <td style="color: var(--danger);">
                                                <?= number_format($ef->perda_desconto, 2, ',', '.') ?> Akz
                                            </td>
                                            <td>
                                                <span class="badge" style="background: <?= $roi_color ?>; color: white;">
                                                    <?= number_format($roi, 1, ',', '.') ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($ef->vendidos_durante_promocao > 0): ?>
                                                    <span class="badge badge-success">Com vendas</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">Sem vendas</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php if(count($efetividade) > 10): ?>
                                <div class="show-more-container">
                                    <button class="btn-show-more" onclick="toggleRows(this)">
                                        <i class="fas fa-chevron-down"></i> Mostrar mais (<?= count($efetividade) - 10 ?>)
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- LEGENDA ROI -->
                            <div class="mt-3 p-3" style="background: var(--gray-50); border-radius: 6px;">
                                <small>
                                    <strong>Legenda ROI:</strong>
                                    <span class="ms-3 badge" style="background: #10b981; color: white;">Excelente (>100%)</span>
                                    <span class="ms-3 badge" style="background: #f59e0b; color: white;">Moderado (50-100%)</span>
                                    <span class="ms-3 badge" style="background: #ef4444; color: white;">Baixo (<50%)</span>
                                </small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB: CALENDÁRIO -->
                    <div id="calendar" class="tab-content">
                        <?php if(!empty($calendario)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-calendar-alt"></i> Calendário de Promoções - <?= $ano_selecionado ?></h3>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-info-circle"></i> 
                                Visão cronológica de todas as promoções agendadas, ativas e finalizadas
                            </p>
                            <div class="table-container">
                                <table class="table-rows-limited" data-limit="10">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Desconto</th>
                                            <th>Data Início</th>
                                            <th>Data Fim</th>
                                            <th>Duração</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $row_index = 0;
                                        foreach($calendario as $evento): 
                                            $row_class = $row_index < 10 ? 'visible-row' : '';
                                            $row_index++;
                                        ?>
                                        <tr class="<?= $row_class ?>">
                                            <td><strong><?= $evento->nome_produto ?></strong></td>
                                            <td><span class="desconto-badge"><?= number_format($evento->desconto_percentual, 1, ',', '.') ?>%</span></td>
                                            <td><?= date('d/m/Y', strtotime($evento->data_inicio)) ?></td>
                                            <td><?= date('d/m/Y', strtotime($evento->data_fim)) ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?= $evento->duracao_dias ?> dias
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= strtolower(str_replace(' ', '', $evento->status)) ?>">
                                                    <?= $evento->status ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php if(count($calendario) > 10): ?>
                                <div class="show-more-container">
                                    <button class="btn-show-more" onclick="toggleRows(this)">
                                        <i class="fas fa-chevron-down"></i> Mostrar mais (<?= count($calendario) - 10 ?>)
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div> 
                            
                            <!-- RESUMO DO CALENDÁRIO -->
                            <div class="row mt-4">
                                <?php
                                $total_calendario = count($calendario);
                                $futuras = 0;
                                $andamento = 0;
                                $finalizadas = 0;
                                foreach($calendario as $evento) {
                                    switch($evento->status) {
                                        case 'Futura': $futuras++; break;
                                        case 'Em Andamento': $andamento++; break;
                                        case 'Finalizada': $finalizadas++; break;
                                    }
                                }
                                ?>
                                <div class="col-md-3">
                                    <div class="metric-card" style="border-left: 4px solid var(--primary);">
                                        <div class="small text-muted mb-1">TOTAL NO ANO</div>
                                        <div class="h4 mb-0"><?= $total_calendario ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="metric-card" style="border-left: 4px solid var(--warning);">
                                        <div class="small text-muted mb-1">FUTURAS</div>
                                        <div class="h4 mb-0"><?= $futuras ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="metric-card" style="border-left: 4px solid var(--success);">
                                        <div class="small text-muted mb-1">EM ANDAMENTO</div>
                                        <div class="h4 mb-0"><?= $andamento ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="metric-card" style="border-left: 4px solid var(--gray-600);">
                                        <div class="small text-muted mb-1">FINALIZADAS</div>
                                        <div class="h4 mb-0"><?= $finalizadas ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- SEÇÃO ADICIONAL: INSIGHTS E RECOMENDAÇÕES -->
                    <div class="content-card">
                        <h3><i class="fas fa-lightbulb"></i> Insights e Recomendações</h3>
                        <div class="row">
                            <?php
                            // ========== CÁLCULO DE INSIGHTS - SEMPRE EXIBE DADOS DISPONÍVEIS ==========
                            
                            // 1. Verificar dados de resumo geral (sempre disponível)
                            $tem_resumo = isset($resumo) && $resumo->total_promocoes > 0;
                            
                            // 2. Verificar dados de promoções do período
                            $tem_promocoes_periodo = isset($promocoes_periodo) && !empty($promocoes_periodo);
                            $total_promocoes_periodo = $tem_promocoes_periodo ? count($promocoes_periodo) : 0;
                            
                            // 3. Verificar dados de efetividade (vendas)
                            $tem_efetividade = isset($efetividade) && !empty($efetividade);
                            
                            // 4. Calcular estatísticas de vendas se disponível
                            $promocoes_com_vendas = 0;
                            $promocoes_sem_vendas = 0;
                            $total_receita = 0;
                            $total_perda = 0;
                            
                            if($tem_efetividade) {
                                foreach($efetividade as $ef) {
                                    if($ef->vendidos_durante_promocao > 0) {
                                        $promocoes_com_vendas++;
                                        $total_receita += $ef->receita_gerada;
                                        $total_perda += $ef->perda_desconto;
                                    } else {
                                        $promocoes_sem_vendas++;
                                    }
                                }
                            }
                            
                            // 5. Calcular taxa de conversão
                            $total_promocoes_analisadas = $promocoes_com_vendas + $promocoes_sem_vendas;
                            $taxa_conversao = $total_promocoes_analisadas > 0 
                                ? ($promocoes_com_vendas / $total_promocoes_analisadas) * 100 
                                : 0;
                            
                            // 6. Calcular ROI
                            $roi_geral = $total_perda > 0 
                                ? (($total_receita - $total_perda) / $total_perda) * 100 
                                : 0;
                            
                            // 7. Determinar qual card exibir
                            $exibir_vendas = ($promocoes_com_vendas > 0);
                            $exibir_periodo = ($total_promocoes_periodo > 0);
                            $exibir_geral = $tem_resumo;
                            ?>
                            
                            <!-- ========== CARDS DE MÉTRICAS ========== -->
                            
                            <?php if($exibir_vendas): ?>
                                <!-- CENÁRIO 1: Há vendas registradas - mostrar taxa de conversão e ROI -->
                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-percentage" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">Taxa de Conversão</h6>
                                        </div>
                                        <div class="h2 mb-1"><?= number_format($taxa_conversao, 1, ',', '.') ?>%</div>
                                        <small style="opacity: 0.9;">
                                            <?= $promocoes_com_vendas ?> de <?= $total_promocoes_analisadas ?> promoções geraram vendas
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-chart-line" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">ROI Geral do Período</h6>
                                        </div>
                                        <div class="h2 mb-1"><?= number_format($roi_geral, 1, ',', '.') ?>%</div>
                                        <small style="opacity: 0.9;">
                                            Receita: <?= number_format($total_receita, 2, ',', '.') ?> Akz | 
                                            Custo: <?= number_format($total_perda, 2, ',', '.') ?> Akz
                                        </small>
                                    </div>
                                </div>
                                
                            <?php elseif($exibir_periodo): ?>
                                <!-- CENÁRIO 2: Há promoções mas sem vendas - mostrar estatísticas do período -->
                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-tags" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">Promoções no Período</h6>
                                        </div>
                                        <div class="h2 mb-1"><?= $total_promocoes_periodo ?></div>
                                        <small style="opacity: 0.9;">
                                            <?php 
                                            $ativas_periodo = 0;
                                            foreach($promocoes_periodo as $p) {
                                                if($p->status_promocao == 'Ativa') $ativas_periodo++;
                                            }
                                            ?>
                                            <?= $ativas_periodo ?> ativas agora no período selecionado
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-percent" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">Desconto Médio do Período</h6>
                                        </div>
                                        <?php 
                                        $soma_descontos = 0;
                                        foreach($promocoes_periodo as $promo) {
                                            $soma_descontos += $promo->desconto_percentual;
                                        }
                                        $desconto_medio_calc = $total_promocoes_periodo > 0 ? $soma_descontos / $total_promocoes_periodo : 0;
                                        ?>
                                        <div class="h2 mb-1"><?= number_format($desconto_medio_calc, 1, ',', '.') ?>%</div>
                                        <small style="opacity: 0.9;">
                                            Média aplicada nas <?= $total_promocoes_periodo ?> promoções do período
                                        </small>
                                    </div>
                                </div>
                                
                            <?php elseif($exibir_geral): ?>
                                <!-- CENÁRIO 3: Dados gerais (resumo) -->
                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-tags" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">Total de Promoções</h6>
                                        </div>
                                        <div class="h2 mb-1"><?= number_format($resumo->total_promocoes, 0, ',', '.') ?></div>
                                        <small style="opacity: 0.9;">
                                            <?= number_format($resumo->promocoes_ativas_agora, 0, ',', '.') ?> ativas no momento
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 8px; color: white;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-piggy-bank" style="font-size: 24px; opacity: 0.8;"></i>
                                            <h6 class="ms-2 mb-0">Economia Potencial Total</h6>
                                        </div>
                                        <div class="h2 mb-1"><?= number_format($resumo->economia_total_potencial, 2, ',', '.') ?> Akz</div>
                                        <small style="opacity: 0.9;">
                                            Desconto médio de <?= number_format($resumo->desconto_medio, 1, ',', '.') ?>%
                                        </small>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- ========== ALERTAS E RECOMENDAÇÕES ========== -->
                            
                            <?php if($exibir_vendas && $promocoes_sem_vendas > 0): ?>
                                <!-- Alerta: Promoções sem vendas -->
                                <div class="col-12">
                                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                                        <i class="fas fa-exclamation-triangle me-3" style="font-size: 24px;"></i>
                                        <div>
                                            <strong>Atenção!</strong> 
                                            Existem <?= $promocoes_sem_vendas ?> promoções sem vendas registradas no período. 
                                            Considere revisar os produtos, descontos e períodos destas promoções.
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if($exibir_geral && $resumo->desconto_medio > 40): ?>
                                <!-- Dica: Desconto médio elevado -->
                                <div class="col-12">
                                    <div class="alert alert-info d-flex align-items-center" role="alert">
                                        <i class="fas fa-info-circle me-3" style="font-size: 24px;"></i>
                                        <div>
                                            <strong>Dica:</strong> 
                                            O desconto médio geral de <?= number_format($resumo->desconto_medio, 1, ',', '.') ?>% está elevado. 
                                            Avalie se é possível reduzir gradualmente os descontos mantendo a taxa de conversão.
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if(isset($produtos_mais_promovidos) && !empty($produtos_mais_promovidos)): ?>
                                <!-- Sucesso: Produtos mais promovidos -->
                                <div class="col-12">
                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                        <i class="fas fa-check-circle me-3" style="font-size: 24px;"></i>
                                        <div>
                                            <strong>Sucesso!</strong> 
                                            Os produtos mais promovidos demonstram boa aceitação. 
                                            Produto destaque: <strong><?= $produtos_mais_promovidos[0]->nome_produto ?></strong> 
                                            (<?= $produtos_mais_promovidos[0]->vezes_promovido ?>x promovido, 
                                            desconto médio de <?= number_format($produtos_mais_promovidos[0]->desconto_medio, 1, ',', '.') ?>%)
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if(!$exibir_vendas && !$exibir_periodo && !$exibir_geral): ?>
                                <!-- Sem dados disponíveis -->
                                <div class="col-12">
                                    <div class="alert alert-secondary d-flex align-items-center" role="alert">
                                        <i class="fas fa-info-circle me-3" style="font-size: 24px;"></i>
                                        <div>
                                            <strong>Sem Dados:</strong> 
                                            Não há promoções registradas para o período selecionado.
                                            <?php if($mes_selecionado): ?>
                                                <a href="?a=estatisticas_promocoes&ano=<?= $ano_selecionado ?>" class="alert-link ms-2">
                                                    <i class="fas fa-calendar-alt"></i> Ver estatísticas do ano completo
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif($exibir_periodo && !$exibir_vendas): ?>
                                <!-- Aguardando dados de vendas -->
                                <div class="col-12">
                                    <div class="alert alert-info d-flex align-items-center" role="alert">
                                        <i class="fas fa-info-circle me-3" style="font-size: 24px;"></i>
                                        <div>
                                            <strong>Aguardando Dados de Vendas:</strong> 
                                            Existem <?= $total_promocoes_periodo ?> promoções no período selecionado, mas ainda não há vendas registradas para análise de ROI.
                                            Os dados de efetividade serão calculados conforme as vendas forem realizadas.
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- MENSAGEM SEM DADOS -->
                    <?php if(
                        empty($promocoes_periodo) && 
                        empty($promocoes_categoria) && 
                        empty($produtos_mais_promovidos) &&
                        empty($efetividade) &&
                        empty($calendario)
                        ): ?>
                            <div class="content-card text-center py-5">
                                <i class="fas fa-tags" style="font-size: 48px; color: var(--gray-600); opacity: 0.3;"></i>
                                <h4 style="color: var(--gray-900); margin: 20px 0 12px;">Sem dados disponíveis</h4>
                                <p style="color: var(--gray-600); margin-bottom: 20px;">
                                    Não há promoções registradas para o período selecionado.
                                </p>
                                <a href="?a=adicionar_promocao" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Criar Nova Promoção
                                </a>
                            </div>
                    <?php endif; ?>

                    <!-- SEÇÃO DE EXPORTAÇÃO ADICIONAL -->
                    <div class="content-card">
                        <h3><i class="fas fa-download"></i> Opções de Exportação</h3>
                        <p class="text-muted small mb-3">Exporte os dados em diferentes formatos para análise externa</p>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <a href="?a=exportar_estatisticas_promocoes&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>&tipo=resumo" 
                                   class="btn btn-outline-success w-100">
                                    <i class="fas fa-file-excel"></i> Exportar Resumo (CSV)
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="?a=exportar_estatisticas_promocoes&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>&tipo=detalhado" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="fas fa-file-csv"></i> Exportar Detalhado (CSV)
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="?a=exportar_estatisticas_promocoes&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>&tipo=efetividade" 
                                   class="btn btn-outline-warning w-100">
                                    <i class="fas fa-chart-bar"></i> Exportar Efetividade (CSV)
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Função para alternar entre tabs
        function switchTab(event, tabName) {
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            event.currentTarget.classList.add('active');
            document.getElementById(tabName).classList.add('active');
        }

        // Função para mostrar/ocultar linhas da tabela
        function toggleRows(button) {
            const container = button.closest('.show-more-container');
            const table = container.previousElementSibling;
            const tbody = table.querySelector('tbody');
            const allRows = tbody.querySelectorAll('tr');
            const visibleRows = tbody.querySelectorAll('tr.visible-row');
            const limit = parseInt(table.getAttribute('data-limit')) || 10;
            
            if (visibleRows.length === allRows.length) {
                // Ocultar linhas extras
                allRows.forEach((row, index) => {
                    if (index >= limit) {
                        row.classList.remove('visible-row');
                    }
                });
                button.innerHTML = `<i class="fas fa-chevron-down"></i> Mostrar mais (${allRows.length - limit})`;
            } else {
                // Mostrar todas as linhas
                allRows.forEach(row => {
                    row.classList.add('visible-row');
                });
                button.innerHTML = `<i class="fas fa-chevron-up"></i> Mostrar menos`;
            }
        }

        // Submeter formulário automaticamente ao mudar filtros
        document.querySelector('select[name="ano"]')?.addEventListener('change', function() {
            this.form.submit();
        });

        document.querySelector('select[name="mes"]')?.addEventListener('change', function() {
            this.form.submit();
        });

        // Animação das barras de progresso ao carregar
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
    </script>
</body>