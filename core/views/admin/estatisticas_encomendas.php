<style>
    :root {
        --primary: #2563eb;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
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

    .dashboard-card {
        border-radius: 0.5rem;
        border-left: 0.25rem solid;
        box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.15);
        margin-bottom: 1.5rem;
        transition: transform 0.2s;
    }
        
    .dashboard-card:hover {
        transform: translateY(-3px);
    }
        
    .card-encomendas { border-left-color: #0d3ab8ff; }
    .card-receita { border-left-color: #0faa4bff; }
    .card-medio { border-left-color: #db5806ff; }
    .card-analise { border-left-color: #f59e0b; }
    
    .summary-card-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
    }
    
    .card-encomendas .summary-card-icon { color: #0d3ab8ff; }
    .card-receita .summary-card-icon { color: #0faa4bff; }
    .card-medio .summary-card-icon { color: #db5806ff; }
    .card-analise.summary-card-icon { color: #f59e0b; }

    
    .stats-container {
        padding: 24px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header */
    .stats-header {
        margin-bottom: 32px;
    }

    .stats-header h2 {
        color: var(--gray-900);
        font-size: 24px;
        font-weight: 600;
        margin: 0 0 4px 0;
    }

    .stats-header p {
        color: var(--gray-600);
        margin: 0;
        font-size: 14px;
    }

    /* Filtros */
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
        color: var(--gray-900);
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--primary);
    }

    .btn-group {
        display: flex;
        gap: 8px;
    }

    .btn-filter,
    .btn-export {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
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


    /* Cards de Conteúdo */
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
    }

    /* Tabelas */
    .table-responsive {
        overflow-x: auto;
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
        color: var(--gray-900);
    }

    tbody tr:hover {
        background: var(--gray-50);
    }

    /* Status Badges */
    .status-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    .status-pendente { background: #ffeeba; color: #856404; border: 1px solid #856404; }
    .status-emprocessamento { background: #b8daff; color: #004085; border: 1px solid #004085; }
    .status-enviada { background: #d4edda; color: #28a745; border: 1px solid #28a745; }
    .status-concluida { background: #218838; color: #fff; border: 1px solid #28a745; }
    .status-cancelada { background: #f8d7da; color: #721c24; border: 1px solid #721c24; }

 
    
    
    /* Imagens de Produtos */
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

    /* Mensagem sem dados */
    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray-600);
        background: white;
        border-radius: 8px;
        border: 1px solid var(--gray-200);
    }

    .no-data i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.3;
        color: var(--gray-600);
    }

    .no-data h3 {
        color: var(--gray-900);
        margin-bottom: 8px;
        font-size: 18px;
    }

    /* Responsividade */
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

        .summary-cards {
            grid-template-columns: 1fr;
        }

        .btn-group {
            width: 100%;
            flex-direction: column;
        }

        .btn-filter,
        .btn-export {
            width: 100%;
            justify-content: center;
        }

        .summary-card .value {
            font-size: 28px;
        }

        .summary-card-icon {
            width: 50px;
            height: 50px;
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
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                    <div>                             
                                        <h5 class="d-inline mb-0">
                                            <i class="fas fa-chart-line text-success"></i> Estatísticas de Encomendas
                                        </h5> 
                                        <p class="text-muted py-1">Visão geral do desempenho do negócio</p>                                
                                    </div>
                                    
                                    <a href="?a=exportar_estatisticas&ano=<?= $ano_selecionado ?>&mes=<?= $mes_selecionado ?>&tipo=<?= $visualizacao ?>" 
                                        class="btn-export">
                                        <i class="fas fa-file-excel"></i> Exportar
                                    </a>    
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FILTROS POR ANOS, MÊS, DIAS -->
                    <div class="filter-section">
                        <form method="GET" action="">
                            <input type="hidden" name="a" value="estatisticas_encomendas">
                            <div class="filter-row">
                                <div class="filter-group">
                                    <label>Visualização</label>
                                    <select name="view" id="view-select">
                                        <option value="mensal" <?= $visualizacao == 'mensal' ? 'selected' : '' ?>>Mensal</option>
                                        <option value="diaria" <?= $visualizacao == 'diaria' ? 'selected' : '' ?>>Diária</option>
                                        <option value="anual" <?= $visualizacao == 'anual' ? 'selected' : '' ?>>Anual</option>
                                    </select>
                                </div>

                                <div class="filter-group">
                                    <label>Ano</label>
                                    <select name="ano" id="ano-select">
                                        <?php foreach($anos_disponiveis as $ano_disp): ?>
                                            <option value="<?= $ano_disp->ano ?>" <?= $ano_selecionado == $ano_disp->ano ? 'selected' : '' ?>>
                                                <?= $ano_disp->ano ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="filter-group" id="mes-filter" style="display: <?= $visualizacao == 'diaria' ? 'block' : 'none' ?>;">
                                    <label>Mês</label>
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

                                <div class="btn-group">
                                    <button type="submit" class="btn-filter">
                                        <i class="fas fa-filter"></i> Filtrar
                                    </button>
                                    
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- CARTÃO DE  RESUMO GERAL -->
                    <?php if($visualizacao == 'mensal'): ?>
                        
                        <!-- CARTÕES DE RESUMO DE ENCOMENDAS -->
                        <div class="content-card mb-4"> 
                            <div class="row">

                                <!-- TOTAL DE ENCOMENDAS -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #ddda0bff;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #f3efe4ff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-shopping-cart" style="font-size: 24px; color: #ddda0bff;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">TOTAL DE ENCOMENDAS</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($total_encomendas, 0, ',', '.') ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- VALOR DE TODAS ENCOMENDAS -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #218838;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #cce4bcff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-money-bill-wave" style="font-size: 24px; color: #218838;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">VALOR DE TODAS ENCOMENDAS</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valor_total, 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- VALOR MÉDIO -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #c7860dff;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #ccbdabff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-chart-line" style="font-size: 24px; color: #c7860dff;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">VALOR MÉDIO</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= $total_encomendas > 0 ? number_format($valor_total/$total_encomendas, 2, ',', '.') : '0,00' ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ANO EM ANÁLISE -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #d60808ff;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #e2e2e2ff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-calendar-alt" style="font-size: 24px; color: #d60808ff;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">ANO EM ANÁLISE</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= $ano_selecionado ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>     
                            </div>
                        </div>

                        <!-- CARTÕES DE ENCOMENDAS POR ESTADO -->
                        <div class="content-card mb-4">
                            <h3 class="mb-3">Valor por Estado de Encomenda</h3>
                            <div class="row">
                                <?php 
                                    // Inicializar valores por estado
                                    $valores_estados = [
                                        'pendente' => 0,
                                        'emprocessamento' => 0,
                                        'enviada' => 0,
                                        'concluida' => 0,
                                        'cancelada' => 0
                                    ];
                                    
                                    // Preencher valores baseado nos dados filtrados de $por_estado
                                    if(!empty($por_estado)) {
                                        foreach($por_estado as $estado) {
                                            $estado_lower = strtolower(str_replace(' ', '', $estado->estado));
                                            if(array_key_exists($estado_lower, $valores_estados)) {
                                                $valores_estados[$estado_lower] = $estado->valor_total;
                                            }
                                        }
                                    }
                                ?>

                                <!-- PENDENTE -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #856404;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #ffeeba; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-clock" style="font-size: 24px; color: #856404;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">PENDENTE</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valores_estados['pendente'], 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EM PROCESSAMENTO -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #004085;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #b8daff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-cog fa-spin" style="font-size: 24px; color: #004085;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">EM PROCESSAMENTO</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valores_estados['emprocessamento'], 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ENVIADA -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #28a745;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #d4edda; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-shipping-fast" style="font-size: 24px; color: #28a745;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">ENVIADA</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valores_estados['enviada'], 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONCLUÍDA -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #218838;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #218838; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-check-circle" style="font-size: 24px; color: #fff;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">CONCLUÍDA</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valores_estados['concluida'], 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CANCELADA -->
                                <div class="col-xl-4 col-lg-6 mb-3">
                                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #721c24;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div style="width: 48px; height: 48px; background: #f8d7da; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-times-circle" style="font-size: 24px; color: #721c24;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="small text-muted mb-1">CANCELADA</div>
                                                    <div class="h5 mb-0 font-weight-bold"><?= number_format($valores_estados['cancelada'], 2, ',', '.') ?> AOA</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    <?php endif; ?>
                   
                    <!-- ESTATÍCAS POR ESTADO -->
                    <?php if(!empty($por_estado)): ?>
                    <div class="content-card">
                        <h3>Encomendas por Estado</h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th>Quantidade</th>
                                        <th>Valor Total</th>
                                        <th>Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_geral = array_sum(array_column($por_estado, 'total'));
                                    foreach($por_estado as $estado): 
                                        $percentual = $total_geral > 0 ? ($estado->total / $total_geral) * 100 : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="status-badge status-<?= strtolower(str_replace(' ', '', $estado->estado)) ?>">
                                                <?= $estado->estado ?>
                                            </span>
                                        </td>
                                        <td><?= number_format($estado->total, 0, ',', '.') ?></td>
                                        <td><?= number_format($estado->valor_total, 2, ',', '.') ?> AOA</td>
                                        <td><?= number_format($percentual, 1, ',', '.') ?>%</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- VISUALIZAÇÃO ANUAL -->
                    <?php if($visualizacao == 'anual' && !empty($estatisticas_anos)): ?>
                    <div class="content-card">
                        <h3>Estatísticas Anuais</h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Ano</th>
                                        <th>Encomendas</th>
                                        <th>Receita Total</th>
                                        <th>Clientes Únicos</th>
                                        <th>Ticket Médio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($estatisticas_anos as $ano_stat): ?>
                                    <tr>
                                        <td><strong><?= $ano_stat->ano ?></strong></td>
                                        <td><?= number_format($ano_stat->total_encomendas, 0, ',', '.') ?></td>
                                        <td><?= number_format($ano_stat->valor_total, 2, ',', '.') ?> AOA</td>
                                        <td><?= number_format($ano_stat->clientes_unicos, 0, ',', '.') ?></td>
                                        <td><?= number_format($ano_stat->valor_medio, 2, ',', '.') ?> AOA</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- VISUALIZAÇÃO MENSAL -->
                    <?php if($visualizacao == 'mensal' && !empty($estatisticas_meses)): ?>
                    <div class="content-card">
                        <h3>Estatísticas Mensais - <?= $ano_selecionado ?></h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Mês</th>
                                        <th>Encomendas</th>
                                        <th>Receita Total</th>
                                        <th>Clientes Únicos</th>
                                        <th>Ticket Médio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($estatisticas_meses as $mes_stat): ?>
                                    <tr>
                                        <td><strong><?= $mes_stat->nome_mes ?></strong></td>
                                        <td><?= number_format($mes_stat->total_encomendas, 0, ',', '.') ?></td>
                                        <td><?= number_format($mes_stat->valor_total, 2, ',', '.') ?> AOA</td>
                                        <td><?= number_format($mes_stat->clientes_unicos, 0, ',', '.') ?></td>
                                        <td><?= number_format($mes_stat->valor_medio, 2, ',', '.') ?> AOA</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- VISUALIZAÇÃO DIÁRIA -->
                    <?php if($visualizacao == 'diaria' && !empty($estatisticas_periodo)): ?>
                    <div class="content-card">
                        <h3>Estatísticas Diárias</h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Encomendas</th>
                                        <th>Valor Total</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($estatisticas_periodo as $dia): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($dia->data)) ?></td>
                                        <td><?= number_format($dia->total_encomendas, 0, ',', '.') ?></td>
                                        <td><?= number_format($dia->valor_total, 2, ',', '.') ?> AOA</td>
                                        <td>
                                            <span class="status-badge status-<?= strtolower(str_replace(' ', '', $dia->estado)) ?>">
                                                <?= $dia->estado ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- TOP 10 PRODUTOS MAIS VENDIDOS -->
                    <?php if(!empty($produtos_top)): ?>
                    <div class="content-card">
                        <h3>Top 10 Produtos Mais Vendidos</h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Produto</th>
                                        <th>Categoria</th>
                                        <th>Vendidos</th>
                                        <th>Receita</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $posicao = 1; foreach($produtos_top as $produto): ?>
                                    <tr>
                                        <td><strong><?= $posicao++ ?></strong></td>
                                        <td>
                                            <div class="product-info">
                                                <?php if($produto->imagem): ?>
                                                <img src="<?= BASE_URL ?>assets/images/produtos/<?= $produto->imagem ?>" 
                                                     alt="<?= $produto->nome_produto ?>"
                                                     class="product-image">
                                                <?php endif; ?>
                                                <span><?= $produto->nome_produto ?></span>
                                            </div>
                                        </td>
                                        <td><?= $produto->categoria ?></td>
                                        <td><?= number_format($produto->total_vendido, 0, ',', '.') ?> un.</td>
                                        <td><?= number_format($produto->receita_total, 2, ',', '.') ?> AOA</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- TOP 10 CLIENTES -->
                    <?php if(!empty($clientes_top)): ?>
                    <div class="content-card">
                        <h3>Top 10 Melhores Clientes</h3>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Cliente</th>
                                        <th>Encomendas</th>
                                        <th>Total Gasto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $posicao = 1; foreach($clientes_top as $cliente): ?>
                                    <tr>
                                        <td><strong><?= $posicao++ ?></strong></td>
                                        <td>
                                            <div>
                                                <strong><?= $cliente->nome_completo ?></strong><br>
                                                <small style="color: #6b7280;"><?= $cliente->email ?></small>
                                            </div>
                                        </td>
                                        <td><?= number_format($cliente->total_encomendas, 0, ',', '.') ?></td>
                                        <td><strong><?= number_format($cliente->valor_total, 2, ',', '.') ?> AOA</strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- MENSAGEM SEM DADOS -->
                    <?php if(
                        empty($estatisticas_anos) && 
                        empty($estatisticas_meses) && 
                        empty($estatisticas_periodo) &&
                        empty($produtos_top) &&
                        empty($clientes_top)
                        ): ?>
                        <div class="no-data">
                            <i class="fas fa-chart-line"></i>
                            <h3>Sem dados disponíveis</h3>
                            <p>Não há estatísticas para o período selecionado.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mostrar/ocultar filtro de mês baseado na visualização
        document.getElementById('view-select').addEventListener('change', function() {
            const mesFilter = document.getElementById('mes-filter');
            if(this.value === 'diaria') {
                mesFilter.style.display = 'block';
            } else {
                mesFilter.style.display = 'none';
            }
        });

        // Submeter formulário automaticamente ao mudar ano
        document.getElementById('ano-select').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
</body>