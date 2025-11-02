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
        --gray-200: #e5e7eb;
        --gray-600: #4b5563;
        --gray-900: #111827;
    }

    body {
        background-color: var(--gray-50);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .stats-container {
        padding: 24px;
        max-width: 1400px;
        margin: 0 auto;
    }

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
        background: white;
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

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 12px;
        border-bottom: 2px solid var(--gray-200);
        font-weight: 600;
        color: var(--gray-900);
        font-size: 13px;
        background: var(--gray-50);
    }

    td {
        padding: 12px;
        border-bottom: 1px solid var(--gray-100);
        font-size: 14px;
    }

    tr:hover {
        background: var(--gray-50);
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

    .badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    .badge-ativa { background: #d4edda; color: #155724; }
    .badge-agendada { background: #d1ecf1; color: #0c5460; }
    .badge-expirada { background: #f8d7da; color: #721c24; }
    .badge-futura { background: #fff3cd; color: #856404; }
    .badge-emandamento { background: #d4edda; color: #155724; }
    .badge-finalizada { background: #e2e3e5; color: #383d41; }

    .desconto-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
    }

    .preco-original {
        text-decoration: line-through;
        color: var(--gray-600);
        font-size: 13px;
    }

    .preco-promocional {
        color: var(--danger);
        font-weight: 600;
        font-size: 16px;
    }

    .progress-bar-container {
        width: 100%;
        height: 8px;
        background: var(--gray-200);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--success), var(--teal));
        transition: width 0.3s;
    }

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

    .chart-placeholder {
        background: var(--gray-50);
        border: 2px dashed var(--gray-200);
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        color: var(--gray-600);
    }

    .tabs {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid var(--gray-200);
        margin-bottom: 24px;
    }

    .tab {
        padding: 12px 20px;
        border: none;
        background: none;
        cursor: pointer;
        font-weight: 500;
        color: var(--gray-600);
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s;
    }

    .tab:hover {
        color: var(--purple);
    }

    .tab.active {
        color: var(--purple);
        border-bottom-color: var(--purple);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    @media (max-width: 768px) {
        .stats-container {
            padding: 16px;
        }
        
        .filter-row {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
        }

        .tabs {
            overflow-x: auto;
        }

        .tab {
            white-space: nowrap;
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
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <h5 class="d-inline mb-0">
                                            <i class="fas fa-tags text-purple"></i> Estatísticas de Promoções
                                        </h5>
                                        <p class="text-muted py-1 mb-0">Análise completa de desempenho das promoções</p>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <a href="?a=lista_promocoes" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-arrow-left"></i> Voltar
                                        </a>
                                        <a href="?a=exportar_estatisticas_promocoes&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>" 
                                            class="btn-export">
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

                    <!-- TABS DE NAVEGAÇÃO -->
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
                            <h3><i class="fas fa-layer-group"></i> Promoções por Categoria</h3>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Categoria</th>
                                            <th>Total Promoções</th>
                                            <th>Desconto Médio</th>
                                            <th>Economia Total</th>
                                            <th>Performance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $max_promocoes = max(array_column((array)$promocoes_categoria, 'total_promocoes'));
                                        foreach($promocoes_categoria as $cat): 
                                            $percentage = ($cat->total_promocoes / $max_promocoes) * 100;
                                        ?>
                                        <tr>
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
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- TODAS AS PROMOÇÕES DO PERÍODO -->
                        <?php if(!empty($promocoes_periodo)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-list"></i> Promoções do Período Selecionado</h3>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Preços</th>
                                            <th>Desconto</th>
                                            <th>Período</th>
                                            <th>Duração</th>
                                            <th>Status</th>
                                            <th>Vendidos</th>
                                            <th>Receita</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($promocoes_periodo as $promo): ?>
                                        <tr>
                                            <td>
                                                <div class="product-info">
                                                    <span><strong><?= $promo->nome_produto ?></strong></span>
                                                </div>
                                            </td>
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
                                            <td><?= $promo->dias_duracao ?> dias</td>
                                            <td>
                                                <span class="badge badge-<?= strtolower(str_replace(' ', '', $promo->status_promocao)) ?>">
                                                    <?= $promo->status_promocao ?>
                                                </span>
                                            </td>
                                            <td><?= number_format($promo->produtos_vendidos, 0, ',', '.') ?></td>
                                            <td><?= number_format($promo->receita_durante_promocao, 2, ',', '.') ?> Akz</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB: PRODUTOS -->
                    <div id="products" class="tab-content">
                        <!-- TOP 10 PRODUTOS MAIS PROMOVIDOS -->
                        <?php if(!empty($produtos_mais_promovidos)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-trophy"></i> Top 10 Produtos Mais Promovidos</h3>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Vezes Promovido</th>
                                            <th>Desconto Médio</th>
                                            <th>Maior Desconto</th>
                                            <th>Dias em Promoção</th>
                                            <th>Preço Base</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $pos = 1; foreach($produtos_mais_promovidos as $prod): ?>
                                        <tr>
                                            <td>
                                                <div style="width: 28px; height: 28px; background: linear-gradient(135deg, var(--purple), var(--pink)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px;">
                                                    <?= $pos++ ?>
                                                </div>
                                            </td>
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
                                                <span class="badge" style="background: var(--indigo); color: white;">
                                                    <?= $prod->vezes_promovido ?>x
                                                </span>
                                            </td>
                                            <td><span class="desconto-badge"><?= number_format($prod->desconto_medio, 1, ',', '.') ?>%</span></td>
                                            <td>
                                                <span class="badge" style="background: var(--danger); color: white;">
                                                    <?= number_format($prod->maior_desconto, 1, ',', '.') ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: var(--teal); color: white;">
                                                    <?= $prod->total_dias_em_promocao ?> dias
                                                </span>
                                            </td>
                                            <td><?= number_format($prod->preco, 2, ',', '.') ?> Akz</td>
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
                        <!-- EFETIVIDADE DAS PROMOÇÕES -->
                        <?php if(!empty($efetividade)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-chart-line"></i> Efetividade das Promoções (ROI e Vendas)</h3>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-info-circle"></i> 
                                Análise de retorno sobre investimento e impacto nas vendas durante o período promocional
                            </p>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Desconto</th>
                                            <th>Período</th>
                                            <th>Vendidos</th>
                                            <th>Receita Gerada</th>
                                            <th>Perda por Desconto</th>
                                            <th>ROI</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($efetividade as $ef): 
                                            $roi = $ef->perda_desconto > 0 ? (($ef->receita_gerada - $ef->perda_desconto) / $ef->perda_desconto) * 100 : 0;
                                            $roi_color = $roi > 100 ? '#10b981' : ($roi > 50 ? '#f59e0b' : '#ef4444');
                                        ?>
                                        <tr>
                                            <td><strong><?= $ef->nome_produto ?></strong></td>
                                            <td><?= $ef->categoria ?></td>
                                            <td><span class="desconto-badge"><?= number_format($ef->desconto_percentual, 1, ',', '.') ?>%</span></td>
                                            <td>
                                                <small>
                                                    <?= date('d/m/Y', strtotime($ef->data_inicio)) ?><br>
                                                    <?= date('d/m/Y', strtotime($ef->data_fim)) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <strong><?= number_format($ef->vendidos_durante_promocao, 0, ',', '.') ?></strong> un.
                                            </td>
                                            <td style="color: var(--success); font-weight: 600;">
                                                <?= number_format($ef->receita_gerada, 2, ',', '.') ?> Akz
                                            </td>
                                            <td style="color: var(--danger); font-weight: 600;">
                                                -<?= number_format($ef->perda_desconto, 2, ',', '.') ?> Akz
                                            </td>
                                            <td>
                                                <span class="badge" style="background: <?= $roi_color ?>; color: white; padding: 6px 12px;">
                                                    <?= number_format($roi, 1, ',', '.') ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($ef->vendidos_durante_promocao > 0): ?>
                                                    <span class="badge" style="background: var(--success); color: white;">
                                                        <i class="fas fa-check-circle"></i> Com vendas
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge" style="background: var(--warning); color: white;">
                                                        <i class="fas fa-exclamation-triangle"></i> Sem vendas
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- LEGENDA ROI -->
                            <div class="mt-3 p-3" style="background: var(--gray-50); border-radius: 6px;">
                                <small>
                                    <strong>Legenda ROI:</strong>
                                    <span class="ms-2 badge" style="background: #10b981; color: white;">Excelente (>100%)</span>
                                    <span class="ms-2 badge" style="background: #f59e0b; color: white;">Moderado (50-100%)</span>
                                    <span class="ms-2 badge" style="background: #ef4444; color: white;">Baixo (<50%)</span>
                                </small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- TAB: CALENDÁRIO -->
                    <div id="calendar" class="tab-content">
                        <!-- CALENDÁRIO DE PROMOÇÕES -->
                        <?php if(!empty($calendario)): ?>
                        <div class="content-card">
                            <h3><i class="fas fa-calendar-alt"></i> Calendário de Promoções - <?= $ano_selecionado ?></h3>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-info-circle"></i> 
                                Visão cronológica de todas as promoções agendadas, ativas e finalizadas
                            </p>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Categoria</th>
                                            <th>Desconto</th>
                                            <th>Data Início</th>
                                            <th>Data Fim</th>
                                            <th>Duração</th>
                                            <th>Status</th>
                                            <th>Ativo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($calendario as $evento): ?>
                                        <tr>
                                            <td><strong><?= $evento->nome_produto ?></strong></td>
                                            <td><?= $evento->categoria ?></td>
                                            <td><span class="desconto-badge"><?= number_format($evento->desconto_percentual, 1, ',', '.') ?>%</span></td>
                                            <td><?= date('d/m/Y', strtotime($evento->data_inicio)) ?></td>
                                            <td><?= date('d/m/Y', strtotime($evento->data_fim)) ?></td>
                                            <td>
                                                <span class="badge" style="background: var(--teal); color: white;">
                                                    <?= $evento->duracao_dias ?> dias
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= strtolower(str_replace(' ', '', $evento->status)) ?>">
                                                    <?= $evento->status ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($evento->ativo == 1): ?>
                                                    <span class="badge" style="background: var(--success); color: white;">
                                                        <i class="fas fa-check"></i> Sim
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge" style="background: var(--gray-600); color: white;">
                                                        <i class="fas fa-times"></i> Não
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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

                        <!-- TIMELINE VISUAL (Placeholder para implementação futura) -->
                        <div class="content-card">
                            <h3><i class="fas fa-stream"></i> Timeline de Promoções</h3>
                            <div class="chart-placeholder">
                                <i class="fas fa-chart-gantt" style="font-size: 48px; opacity: 0.3;"></i>
                                <p class="mt-3 mb-0">Gráfico de Gantt com timeline das promoções</p>
                                <small class="text-muted">Visualização disponível em breve</small>
                            </div>
                        </div>
                    </div>

                    <!-- SEÇÃO ADICIONAL: INSIGHTS E RECOMENDAÇÕES -->
                    <div class="content-card">
                        <h3><i class="fas fa-lightbulb"></i> Insights e Recomendações</h3>
                        <div class="row">
                            <?php
                            // Cálculo de insights
                            $promocoes_sem_vendas = 0;
                            $promocoes_com_vendas = 0;
                            $total_receita = 0;
                            $total_perda = 0;
                            
                            if(!empty($efetividade)) {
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
                            
                            $taxa_conversao = ($promocoes_com_vendas + $promocoes_sem_vendas) > 0 
                                ? ($promocoes_com_vendas / ($promocoes_com_vendas + $promocoes_sem_vendas)) * 100 
                                : 0;
                            
                            $roi_geral = $total_perda > 0 ? (($total_receita - $total_perda) / $total_perda) * 100 : 0;
                            ?>
                            
                            <div class="col-md-6 mb-3">
                                <div class="p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-percentage" style="font-size: 24px; opacity: 0.8;"></i>
                                        <h6 class="ms-2 mb-0">Taxa de Conversão</h6>
                                    </div>
                                    <div class="h2 mb-1"><?= number_format($taxa_conversao, 1, ',', '.') ?>%</div>
                                    <small style="opacity: 0.9;">
                                        <?= $promocoes_com_vendas ?> de <?= ($promocoes_com_vendas + $promocoes_sem_vendas) ?> promoções geraram vendas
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

                            <?php if($promocoes_sem_vendas > 0): ?>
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

                            <?php if($resumo->desconto_medio > 40): ?>
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="fas fa-info-circle me-3" style="font-size: 24px;"></i>
                                    <div>
                                        <strong>Dica:</strong> 
                                        O desconto médio de <?= number_format($resumo->desconto_medio, 1, ',', '.') ?>% está elevado. 
                                        Avalie se é possível reduzir gradualmente os descontos mantendo a taxa de conversão.
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if(!empty($produtos_mais_promovidos)): ?>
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
                                <i class="fas fa-tags" style="font-size: 64px; color: var(--gray-600); opacity: 0.2;"></i>
                                <h3 style="color: var(--gray-900); margin: 24px 0 12px;">Sem dados disponíveis</h3>
                                <p style="color: var(--gray-600); margin-bottom: 24px;">
                                    Não há promoções registradas para o período selecionado.
                                </p>
                                <a href="?a=adicionar_promocao" class="btn-filter">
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
            // Remover classe active de todos os tabs e conteúdos
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Adicionar classe active ao tab clicado e seu conteúdo
            event.currentTarget.classList.add('active');
            document.getElementById(tabName).classList.add('active');
        }

        // Submeter formulário automaticamente ao mudar filtros
        document.querySelector('select[name="ano"]').addEventListener('change', function() {
            this.form.submit();
        });

        document.querySelector('select[name="mes"]').addEventListener('change', function() {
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

        // Tooltip para informações adicionais
        document.querySelectorAll('[data-toggle="tooltip"]').forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltip = this.getAttribute('title');
                if(tooltip) {
                    // Implementar tooltip customizado
                    console.log('Tooltip:', tooltip);
                }
            });
        });
    </script>
</body>