<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Gráficos</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f9fafb;
        }

        /* Header */
        .page-header {
            background: white;
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 24px;
        }

        .page-header h2 {
            color: #111827;
            font-size: 24px;
            font-weight: 600;
            margin: 0 0 4px 0;
        }

        .page-header p {
            color: #6b7280;
            margin: 0;
            font-size: 14px;
        }

        /* Section Headers */
        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            margin: 32px 0 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .section-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            align-items: center;
            gap: 10px;
        }

        .section-header.financeiro {
            background: linear-gradient(135deg, #0c9122ff 0%, #10b981 100%);
        }

        .section-header.produtos {
            background: linear-gradient(135deg, #0a77f5ff 0%, #3b82f6 100%);
        }

        .section-header.clientes {
            background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);
        }

        .section-header.promocoes {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        }

        /* Cards de Estatísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            transition: box-shadow 0.2s;
        }

        .stat-card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .stat-card .icon {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .stat-card .label {
            color: #9ca3af;
            font-size: 13px;
        }

        /* Grid de Gráficos */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .chart-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .chart-card.full-width {
            grid-column: 1 / -1;
        }

        .chart-card h2 {
            color: #111827;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .chart-container.small {
            height: 220px;
        }

        /* Tabela */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .products-table th,
        .products-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
        }

        .products-table th {
            background: #f9fafb;
            color: #374151;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
        }

        .products-table tr:hover {
            background: #f9fafb;
        }

        .products-table .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }

        .badge.success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Cores dos ícones */
        .stat-card.purple .icon { color: #8b5cf6; }
        .stat-card.green .icon { color: #10b981; }
        .stat-card.orange .icon { color: #f59e0b; }
        .stat-card.blue .icon { color: #3b82f6; }
        .stat-card.red .icon { color: #ef4444; }
        .stat-card.pink .icon { color: #ec4899; }
        .stat-card.cyan .icon { color: #06b6d4; }

        /* Responsivo */
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card .value {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- MENU LATERAL -->
            <div class="col-md-2">
                <?php include(__DIR__ . '/layouts/admin_menu.php')?>
            </div>

            <!-- CONTEÚDO PRINCIPAL -->
            <div class="col-md-10 py-4 px-4">
                
                <!-- CABEÇALHO -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                                <div>                             
                                    <h5 class="d-inline mb-0">
                                       <i class="fas fa-chart-pie me-2 text-success"></i>Dashboard de Análises
                                    </h5>
                                    <p class="text-muted py-1">Visão geral do desempenho do negócio</p>                                
                                </div>                           
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== SEÇÃO: ESTATÍSTICAS GERAIS ========== -->
                <div class="content-card mb-4">
                    <h3 class="mb-3">Estatísticas Gerais</h3>
                    <div class="row">
                        
                        <!-- Total de Clientes -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #6f42c1;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #e7d9ff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-users" style="font-size: 24px; color: #6f42c1;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">TOTAL DE CLIENTES</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_gerais->total_clientes ?></div>
                                            <div class="small text-success mt-1"><?= $stats_gerais->clientes_ativos ?> ativos</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total de Produtos -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #0a77f5ff;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #d4dbedff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-box" style="font-size: 24px; color: #0a77f5ff;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">TOTAL DE PRODUTOS</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_gerais->total_produtos ?></div>
                                            <div class="small text-success mt-1"><?= $stats_gerais->produtos_com_stock ?> com stock</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total de Encomendas -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #f57207ff;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #ffe5d0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-shopping-cart" style="font-size: 24px; color: #f57207ff;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">TOTAL DE ENCOMENDAS</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_gerais->total_encomendas ?></div>
                                            <div class="small text-danger mt-1"><?= $total_encomendas_pendentes ?> pendentes</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total de Favoritos -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #d42f06ff;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #ffd2ccff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-heart" style="font-size: 24px; color: #d42f06ff;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">TOTAL DE FAVORITOS</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_gerais->total_favoritos ?></div>
                                            <div class="small text-muted mt-1">Produtos salvos</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Receita Total -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #0c9122ff;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #d6fadeff; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-money-bill-wave" style="font-size: 24px; color: #0c9122ff;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">RECEITA TOTAL</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= number_format($total_valor_encomendas, 2, ',', '.') ?> AOA</div>
                                            <div class="small text-muted mt-1">Akz (concluídas)</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card de Promoções -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #06b6d4;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #cffafe; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-tag" style="font-size: 24px; color: #06b6d4;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">PROMOÇÕES ATIVAS</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_promocoes->promocoes_ativas ?></div>
                                            <div class="small text-success mt-1"><?= number_format($stats_promocoes->desconto_medio_geral, 1) ?>% desconto médio</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Administradores  -->
                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="card h-100 shadow-sm" style="border-left: 4px solid #f70576ff;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 48px; height: 48px; background: #f8d7e9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user-shield" style="font-size: 24px; color: #f70576ff;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted mb-1">ADMINISTRADORES</div>
                                            <div class="h5 mb-0 font-weight-bold"><?= $stats_gerais->total_admins ?></div>
                                            <div class="small text-success mt-1">ATIVO - Usuários admin</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== SEÇÃO 1: ANÁLISE FINANCEIRA ========== -->
                <div class="section-header financeiro">
                    <h3 class="text-center"><i class="fas fa-money-bill-wave"></i> Análise Financeira e Vendas</h3>
                </div>

                <div class="charts-grid">
                    <!-- Vendas dos Últimos 6 Meses -->
                    <div class="chart-card full-width">
                        <h2>Vendas dos Últimos 6 Meses</h2>
                        <div class="chart-container">
                            <canvas id="chartVendasMeses"></canvas>
                        </div>
                    </div>

                    <!-- Performance Mensal -->
                    <div class="chart-card full-width">
                        <h2>Performance do Mês Atual (Dia a Dia)</h2>
                        <div class="chart-container">
                            <canvas id="chartPerformanceMensal"></canvas>
                        </div>
                    </div>

                    <!-- Encomendas por Estado -->
                    <div class="chart-card">
                        <h2>Encomendas por Estado</h2>
                        <div class="chart-container small">
                            <canvas id="chartEncomendasEstado"></canvas>
                        </div>
                    </div>

                    <!-- Top 10 Produtos Mais Vendidos (Tabela) -->
                    <div class="chart-card full-width">
                        <h2>Top 10 Produtos Mais Vendidos</h2>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Quantidade Vendida</th>
                                    <th>Receita Total</th>
                                    <th>Stock Atual</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $posicao = 1; ?>
                                <?php foreach($top_produtos as $produto): ?>
                                <tr>
                                    <td><strong><?= $posicao++ ?></strong></td>
                                    <td><?= $produto->nome_produto ?></td>
                                    <td><?= $produto->categoria ?></td>
                                    <td><?= $produto->quantidade_vendida ?> unidades</td>
                                    <td><?= number_format($produto->receita_total, 2, ',', '.') ?> Akz</td>
                                    <td><?= $produto->stock ?></td>
                                    <td>
                                        <?php if($produto->stock == 0): ?>
                                            <span class="badge danger">Sem Stock</span>
                                        <?php elseif($produto->stock <= 10): ?>
                                            <span class="badge warning">Stock Baixo</span>
                                        <?php else: ?>
                                            <span class="badge success">Disponível</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========== SEÇÃO 2: GESTÃO DE PRODUTOS ========== -->
                <div class="section-header produtos">
                    <h3 class="text-center"><i class="fas fa-box"></i> Gestão de Produtos e Stock</h3>
                </div>

                <div class="charts-grid">
                    <!-- Produtos por Categoria -->
                    <div class="chart-card">
                        <h2>Produtos por Categoria</h2>
                        <div class="chart-container">
                            <canvas id="chartProdutosCategorias"></canvas>
                        </div>
                    </div>

                    <!-- Níveis de Stock -->
                    <div class="chart-card">
                        <h2>Níveis de Stock</h2>
                        <div class="chart-container">
                            <canvas id="chartStock"></canvas>
                        </div>
                    </div>

                    <!-- Favoritos por Categoria -->
                    <div class="chart-card">
                        <h2>Favoritos por Categoria</h2>
                        <div class="chart-container">
                            <canvas id="chartFavoritosCategorias"></canvas>
                        </div>
                    </div>
                </div>

                <!-- ========== SEÇÃO 3: ANÁLISE DE CLIENTES ========== -->
                <div class="section-header clientes">
                    <h3 class="text-center"><i class="fas fa-user-friends"></i> Análise de Clientes</h3>
                </div>

                <div class="charts-grid">
                    <!-- Clientes Ativos e Inativos -->
                    <div class="chart-card">
                        <h2>Clientes: Ativos vs Inativos</h2>
                        <div class="chart-container small">
                            <canvas id="chartClientesStatus"></canvas>
                        </div>
                    </div>

                    <!-- Evolução de Clientes -->
                    <div class="chart-card full-width">
                        <h2>Evolução de Novos Clientes (12 meses)</h2>
                        <div class="chart-container">
                            <canvas id="chartEvolucaoClientes"></canvas>
                        </div>
                    </div>
                </div>

                <!-- ========== SEÇÃO 4: PROMOÇÕES E DESCONTOS ========== -->
                <div class="section-header promocoes">
                    <h3 class="text-center"><i class="fas fa-tags"></i> Promoções e Descontos</h3>
                </div>

                <div class="charts-grid">
                    <!-- Promoções por Categoria -->
                    <div class="chart-card full-width">
                        <h2>Promoções por Categoria de Produtos</h2>
                        <div class="chart-container">
                            <canvas id="chartPromocoesCategorias"></canvas>
                        </div>
                    </div>

                    <!-- Timeline de Promoções -->
                    <div class="chart-card full-width">
                        <h2>Histórico de Promoções (Últimos 12 Meses)</h2>
                        <div class="chart-container">
                            <canvas id="chartPromocoesTimeline"></canvas>
                        </div>
                    </div>

                    <!-- Produtos Mais Vendidos em Promoções -->
                    <div class="chart-card">
                        <h2>Produtos Mais Vendidos em Promoções</h2>
                        <div class="chart-container">
                            <canvas id="chartProdutosVendidosPromocoes"></canvas>
                        </div>
                    </div>

                    <!-- Compras Promocionais por Mês -->
                    <div class="chart-card">
                        <h2>Compras Promocionais por Mês (Ano Atual)</h2>
                        <div class="chart-container">
                            <canvas id="chartComprasPromocionaisMes"></canvas>
                        </div>
                    </div>

                    <!-- Economia vs Receita em Promoções -->
                    <div class="chart-card full-width">
                        <h2>Economia Total de Clientes vs Receita em Promoções</h2>
                        <div class="chart-container">
                            <canvas id="chartEconomiaReceita"></canvas>
                        </div>
                    </div>

                    <!-- Top 10 Produtos Mais Promovidos (Tabela) -->
                    <div class="chart-card full-width">
                        <h2>Top 10 Produtos Mais Promovidos</h2>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Vezes Promovido</th>
                                    <th>Desconto Médio</th>
                                    <th>Maior Desconto</th>
                                    <th>Total Dias em Promoção</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($produtos_mais_promovidos)): ?>
                                    <?php $posicao = 1; ?>
                                    <?php foreach($produtos_mais_promovidos as $produto): ?>
                                    <tr>
                                        <td><strong><?= $posicao++ ?></strong></td>
                                        <td><?= htmlspecialchars($produto->nome_produto) ?></td>
                                        <td><?= htmlspecialchars($produto->categoria) ?></td>
                                        <td><span class="badge" style="background: #e0f2fe; color: #075985;"><?= $produto->vezes_promovido ?> vezes</span></td>
                                        <td><?= number_format($produto->desconto_medio, 1, ',', '.') ?>%</td>
                                        <td><strong><?= number_format($produto->maior_desconto, 1, ',', '.') ?>%</strong></td>
                                        <td><?= $produto->total_dias_em_promocao ?> dias</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">Nenhum produto promovido encontrado</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Top Clientes que Economizaram (Tabela) -->
                    <div class="chart-card full-width">
                        <h2>Top 10 Clientes que Mais Economizaram com Promoções</h2>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Email</th>
                                    <th>Compras Promocionais</th>
                                    <th>Total de Produtos</th>
                                    <th>Economia Total</th>
                                    <th>Valor Gasto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($top_clientes_promocoes)): ?>
                                    <?php $posicao = 1; ?>
                                    <?php foreach($top_clientes_promocoes as $cliente): ?>
                                    <tr>
                                        <td><strong><?= $posicao++ ?></strong></td>
                                        <td><?= htmlspecialchars($cliente->nome_completo) ?></td>
                                        <td><?= htmlspecialchars($cliente->email) ?></td>
                                        <td><?= $cliente->total_compras_promocionais ?> compras</td>
                                        <td><?= $cliente->total_produtos ?> produtos</td>
                                        <td><span class="badge success"><?= number_format($cliente->economia_total, 2, ',', '.') ?> Akz</span></td>
                                        <td><?= number_format($cliente->valor_gasto, 2, ',', '.') ?> Akz</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">Nenhuma compra promocional encontrada</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <script>
        // Configurações globais
        Chart.defaults.font.family = "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        Chart.defaults.font.size = 11;

        const colors = {
            purple: '#8b5cf6',
            green: '#10b981',
            orange: '#f59e0b',
            blue: '#3b82f6',
            red: '#ef4444',
            pink: '#ec4899',
            yellow: '#eab308',
            teal: '#14b8a6',
            cyan: '#06b6d4'
        };

        // 1. Encomendas por Estado
        <?php
            $estados = [];
            $totais = [];
            foreach($encomendas_por_estado as $item) {
                $estados[] = $item->estado;
                $totais[] = $item->total;
            }
        ?>
        new Chart(document.getElementById('chartEncomendasEstado'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($estados) ?>,
                datasets: [{
                    data: <?= json_encode($totais) ?>,
                    backgroundColor: [colors.orange, colors.blue, colors.green, colors.red, colors.purple]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } }
                }
            }
        });

        // 2. Clientes Status
        <?php
            $status_clientes = [];
            $total_status = [];
            foreach($clientes_ativos_inativos as $item) {
                $status_clientes[] = $item->status;
                $total_status[] = $item->total;
            }
        ?>
        new Chart(document.getElementById('chartClientesStatus'), {
            type: 'pie',
            data: {
                labels: <?= json_encode($status_clientes) ?>,
                datasets: [{
                    data: <?= json_encode($total_status) ?>,
                    backgroundColor: [colors.green, colors.red]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } }
                }
            }
        });

        // *** NOVO: Promoções por Categoria ***
        <?php
            $cat_promocoes = [];
            $total_promo_cat = [];
            $promo_ativas_cat = [];
            foreach($promocoes_por_categoria as $item) {
                $cat_promocoes[] = $item->categoria;
                $total_promo_cat[] = $item->total_promocoes;
                $promo_ativas_cat[] = $item->promocoes_ativas;
            }
        ?>
        new Chart(document.getElementById('chartPromocoesCategorias'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($cat_promocoes) ?>,
                datasets: [{
                    label: 'Total de Promoções',
                    data: <?= json_encode($total_promo_cat) ?>,
                    backgroundColor: colors.cyan,
                    borderColor: colors.cyan,
                    borderWidth: 1
                }, {
                    label: 'Promoções Ativas Agora',
                    data: <?= json_encode($promo_ativas_cat) ?>,
                    backgroundColor: colors.green,
                    borderColor: colors.green,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1 } 
                    } 
                },
                plugins: { 
                    legend: { 
                        position: 'bottom', 
                        labels: { padding: 12, usePointStyle: true } 
                    } 
                }
            }
        });

        // *** NOVO: Timeline de Promoções ***
        <?php
            $meses_promo = [];
            $total_promo_mes = [];
            $ativas_promo_mes = [];
            foreach($promocoes_timeline as $item) {
                $meses_promo[] = $item->mes;
                $total_promo_mes[] = $item->total_promocoes;
                $ativas_promo_mes[] = $item->ativas;
            }
        ?>
        new Chart(document.getElementById('chartPromocoesTimeline'), {
            type: 'line',
            data: {
                labels: <?= json_encode($meses_promo) ?>,
                datasets: [{
                    label: 'Promoções Criadas',
                    data: <?= json_encode($total_promo_mes) ?>,
                    borderColor: colors.cyan,
                    backgroundColor: 'rgba(6, 182, 212, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }, {
                    label: 'Promoções Ativas',
                    data: <?= json_encode($ativas_promo_mes) ?>,
                    borderColor: colors.green,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    } 
                },
                plugins: {
                    legend: { 
                        position: 'bottom', 
                        labels: { padding: 12, usePointStyle: true } 
                    }
                }
            }
        });

        // 3. Vendas Mensais
        <?php
            $meses_vendas = [];
            $valores_vendas = [];
            $encomendas_vendas = [];
            foreach($vendas_ultimos_meses as $item) {
                $meses_vendas[] = $item->mes_nome;
                $valores_vendas[] = floatval($item->valor_total);
                $encomendas_vendas[] = $item->total_encomendas;
            }
        ?>
        new Chart(document.getElementById('chartVendasMeses'), {
            type: 'line',
            data: {
                labels: <?= json_encode($meses_vendas) ?>,
                datasets: [{
                    label: 'Valor Total (Akz)',
                    data: <?= json_encode($valores_vendas) ?>,
                    borderColor: colors.purple,
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y'
                }, {
                    label: 'Nº de Encomendas',
                    data: <?= json_encode($encomendas_vendas) ?>,
                    borderColor: colors.green,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Valor (Akz)' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'Encomendas' },
                        grid: { drawOnChartArea: false }
                    }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true } }
                }
            }
        });

        // 4. Produtos por Categoria
        <?php
            $categorias = [];
            $total_produtos_cat = [];
            foreach($produtos_por_categoria as $item) {
                $categorias[] = $item->categoria;
                $total_produtos_cat[] = $item->total_produtos;
            }
        ?>
        new Chart(document.getElementById('chartProdutosCategorias'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($categorias) ?>,
                datasets: [{
                    label: 'Total de Produtos',
                    data: <?= json_encode($total_produtos_cat) ?>,
                    backgroundColor: colors.blue
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                plugins: { legend: { display: false } }
            }
        });

        // 5. Níveis de Stock
        <?php
            $niveis_stock = [];
            $total_niveis = [];
            foreach($stock_produtos as $item) {
                $niveis_stock[] = $item->nivel_stock;
                $total_niveis[] = $item->total_produtos;
            }
        ?>
        new Chart(document.getElementById('chartStock'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($niveis_stock) ?>,
                datasets: [{
                    data: <?= json_encode($total_niveis) ?>,
                    backgroundColor: [colors.red, colors.orange, colors.yellow, colors.green]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 10 } } }
                }
            }
        });

        // 6. Evolução Clientes
        <?php
            $meses_clientes = [];
            $novos_clientes = [];
            foreach($evolucao_clientes as $item) {
                $meses_clientes[] = $item->mes_nome;
                $novos_clientes[] = $item->novos_clientes;
            }
        ?>
        new Chart(document.getElementById('chartEvolucaoClientes'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($meses_clientes) ?>,
                datasets: [{
                    label: 'Novos Clientes',
                    data: <?= json_encode($novos_clientes) ?>,
                    backgroundColor: colors.purple
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                plugins: { legend: { display: false } }
            }
        });

        // 7. Performance Mensal
        <?php
            $dias_mes = [];
            $valores_dias = [];
            foreach($performance_mensal as $item) {
                $dias_mes[] = 'Dia ' . $item->dia;
                $valores_dias[] = floatval($item->valor_total);
            }
        ?>
        new Chart(document.getElementById('chartPerformanceMensal'), {
            type: 'line',
            data: {
                labels: <?= json_encode($dias_mes) ?>,
                datasets: [{
                    label: 'Valor (Akz)',
                    data: <?= json_encode($valores_dias) ?>,
                    borderColor: colors.green,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: colors.green,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });

        // 8. Favoritos por Categoria
        <?php
            $cat_favoritos = [];
            $total_fav = [];
            foreach($favoritos_por_categoria as $item) {
                $cat_favoritos[] = $item->categoria;
                $total_fav[] = $item->total_favoritos;
            }
        ?>
        new Chart(document.getElementById('chartFavoritosCategorias'), {
            type: 'polarArea',
            data: {
                labels: <?= json_encode($cat_favoritos) ?>,
                datasets: [{
                    data: <?= json_encode($total_fav) ?>,
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.6)',
                        'rgba(16, 185, 129, 0.6)',
                        'rgba(245, 158, 11, 0.6)',
                        'rgba(59, 130, 246, 0.6)',
                        'rgba(239, 68, 68, 0.6)',
                        'rgba(236, 72, 153, 0.6)'
                    ],
                    borderColor: [colors.purple, colors.green, colors.orange, colors.blue, colors.red, colors.pink],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 10 } } }
                }
            }
        });

        // 9. Produtos Mais Vendidos em Promoções
        <?php if(!empty($top_produtos_promocoes)): ?>
            <?php
            $nomes_prod_promo = [];
            $qtd_vendida_promo = [];
            foreach($top_produtos_promocoes as $item) {
                // Limitar nome do produto para não quebrar o gráfico
                $nome = strlen($item->nome_produto) > 25 ? substr($item->nome_produto, 0, 25) . '...' : $item->nome_produto;
                $nomes_prod_promo[] = $nome;
                $qtd_vendida_promo[] = $item->total_vendido;
            }
            ?>
            new Chart(document.getElementById('chartProdutosVendidosPromocoes'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($nomes_prod_promo) ?>,
                    datasets: [{
                        label: 'Unidades Vendidas',
                        data: <?= json_encode($qtd_vendida_promo) ?>,
                        backgroundColor: colors.cyan,
                        borderColor: colors.cyan,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: { 
                        x: { 
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        } 
                    },
                    plugins: { 
                        legend: { display: false }
                    }
                }
            });
        <?php endif; ?>

        // 10. Compras Promocionais por Mês
        <?php if(!empty($compras_promocionais_mes)): ?>
            <?php
            $meses_compras = [];
            $total_compras_mes = [];
            $economia_mes = [];
            foreach($compras_promocionais_mes as $item) {
                $meses_compras[] = $item->nome_mes;
                $total_compras_mes[] = $item->total_compras;
                $economia_mes[] = floatval($item->economia_total);
            }
            ?>
            new Chart(document.getElementById('chartComprasPromocionaisMes'), {
                type: 'line',
                data: {
                    labels: <?= json_encode($meses_compras) ?>,
                    datasets: [{
                        label: 'Total de Compras',
                        data: <?= json_encode($total_compras_mes) ?>,
                        borderColor: colors.purple,
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    }, {
                        label: 'Economia Total (Akz)',
                        data: <?= json_encode($economia_mes) ?>,
                        borderColor: colors.green,
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'Compras' },
                            ticks: { stepSize: 1 }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: { display: true, text: 'Economia (Akz)' },
                            grid: { drawOnChartArea: false }
                        }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true } }
                    }
                }
            });
        <?php endif; ?>

        // 11. Economia vs Receita em Promoções
        <?php if(!empty($top_clientes_promocoes)): ?>
            <?php
            $nomes_clientes = [];
            $economia_clientes = [];
            $gasto_clientes = [];
            $contador = 0;
            foreach($top_clientes_promocoes as $cliente) {
                if($contador >= 8) break; // Limitar a 8 para não poluir o gráfico
                $nome = strlen($cliente->nome_completo) > 20 ? substr($cliente->nome_completo, 0, 20) . '...' : $cliente->nome_completo;
                $nomes_clientes[] = $nome;
                $economia_clientes[] = floatval($cliente->economia_total);
                $gasto_clientes[] = floatval($cliente->valor_gasto);
                $contador++;
            }
            ?>
            new Chart(document.getElementById('chartEconomiaReceita'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($nomes_clientes) ?>,
                    datasets: [{
                        label: 'Economia (Akz)',
                        data: <?= json_encode($economia_clientes) ?>,
                        backgroundColor: colors.green,
                        borderColor: colors.green,
                        borderWidth: 1
                    }, {
                        label: 'Valor Gasto (Akz)',
                        data: <?= json_encode($gasto_clientes) ?>,
                        backgroundColor: colors.blue,
                        borderColor: colors.blue,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { 
                        y: { 
                            beginAtZero: true
                        } 
                    },
                    plugins: { 
                        legend: { 
                            position: 'bottom', 
                            labels: { padding: 12, usePointStyle: true } 
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>