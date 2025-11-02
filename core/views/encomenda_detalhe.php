<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .order-container {
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        padding: 30px;
        margin-top: 40px;
        margin-bottom: 40px;
    }
    .order-header {
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    .order-details {
        background-color:rgb(234, 235, 235);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s;
    }
    .order-details:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    .order-status {
        padding: 15px;
        background-color:rgb(234, 235, 235);
        border-radius: 8px;
        text-align: center;
    }
    .status-badge {
        padding: 8px 15px;
        border-radius: 10px;
        font-weight: 600;
        display: inline-block;
        color: white;
    }
    
    .status-pending {
        background-color: #b8daff;
        color: #004085;
        border: 1px solid  #004085;
    }

    .status-processing {
        background-color:rgb(240, 255, 184);
        color: rgb(94 99 18);
        border: 1px solid rgb(94 99 18);
    }

    .status-shipped {
        background-color: #c3e6cb;
        color: #155724;
        border: 1px solid #155724;
    }

    .status-delivered {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #155724;
    }

    .status-cancelled {
        background-color: #f5c6cb;
        color: #721c24;
        border: 1px solid #721c24;
    }
    .table {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .table thead {
        background-color: #f8f9fa;
    }
    .table th {
        border-top: none;
        font-weight: 600;
        padding: 15px;
    }
    .info-label {
        color: #6c757d;
        font-size: 0.9em;
        margin-bottom: 5px;
    }
    .info-value {
        font-size: 1.1em;
        font-weight: 500;
    }
    .total-row {
        font-size: 1.2em;
        background-color: #f8f9fa;
    }
    .scroll-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #007bff;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s;
        opacity: 0;
        visibility: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 1000;
    }
    .scroll-to-top:hover {
        background-color: #0056b3;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    }
    .scroll-to-top.visible {
        opacity: 1;
        visibility: visible;
    }
    .delivery-info {
        background-color: #e9f7ef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border-left: 4px solid #28a745;
    }

    .codigo_encomenda{
        color: #004085;
    }

    .savings-highlight {
        background-color: #d4edda;
        border-left: 4px solid #28a745;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
    }

    .savings-text {
        color: #155724;
        font-weight: 600;
        font-size: 1.1em;
    }
    
    .promo-badge {
        background-color: #dc3545;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75em;
        font-weight: bold;
        margin-left: 8px;
    }
    
    .price-original {
        text-decoration: line-through;
        color: #6c757d;
        font-size: 0.9em;
        margin-right: 8px;
    }
    
    .price-discounted {
        color: #dc3545;
        font-weight: bold;
    }
</style>

<body>
    <?php
        /**
         * Calcula a taxa de entrega com base em diversos parâmetros
         */
        function calcular_taxa_entrega($cidade, $peso_total, $valor_encomenda, $zona = null, $distancia = null) {
            $taxas_base = [
                'Luanda' => 2000,
                'Benguela' => 2500,
                'Huambo' => 3000,
                'Lobito' => 2700,
                'Lubango' => 3200,
                'default' => 3500
            ];
        
            $taxa_base = isset($taxas_base[ucfirst($cidade)]) ? $taxas_base[ucfirst($cidade)] : $taxas_base['default'];
            
            $fator_peso = $peso_total <= 5 ? 1 : ($peso_total <= 10 ? 1.5 : ($peso_total <= 20 ? 2 : 3));
            $fator_valor = $valor_encomenda <= 10000 ? 1 : ($valor_encomenda <= 50000 ? 1.1 : 1.2);
            
            $fator_zona = 1;
            if ($zona) {
                $zonas = [
                    'centro' => 0.9,
                    'periferia' => 1.2,
                    'rural' => 1.5
                ];
                $fator_zona = isset($zonas[strtolower($zona)]) ? $zonas[strtolower($zona)] : 1;
            }
            
            $fator_distancia = 1;
            if ($distancia) {
                $fator_distancia = $distancia <= 5 ? 1 : ($distancia <= 10 ? 1.3 : ($distancia <= 20 ? 1.6 : 2));
            }
            
            $taxa_entrega = $taxa_base * $fator_peso * $fator_valor * $fator_zona * $fator_distancia;
            
            return round($taxa_entrega);
        }

        $peso_total = 0;
        $quantidade_itens = 0;
        $economia_total = 0;
        
        foreach($produtos_encomenda as $produto) {
            $peso_produto = isset($produto->peso) ? $produto->peso : 0.5;
            $peso_total += $peso_produto * $produto->quantidade;
            $quantidade_itens += $produto->quantidade;
            
            // ✅ CALCULAR ECONOMIA usando dados de promocoes_clientes
            if($produto->tem_promocao && isset($produto->valor_economizado)) {
                $economia_total += $produto->valor_economizado;
            }
        }
        
        $zona = 'centro';
        if (strpos(strtolower($dados_encomenda->morada), 'periferia') !== false || 
            strpos(strtolower($dados_encomenda->morada), 'subúrbio') !== false) {
            $zona = 'periferia';
        } elseif (strpos(strtolower($dados_encomenda->morada), 'rural') !== false ||
                strpos(strtolower($dados_encomenda->morada), 'campo') !== false) {
            $zona = 'rural';
        }
        
        $taxa_entrega = calcular_taxa_entrega(
            $dados_encomenda->cidade,
            $peso_total,
            $total_encomenda,
            $zona
        );
        
        $total_final = $total_encomenda + $taxa_entrega;
        
    ?>

    <div class="container order-container">
        <div class="row order-header">
            <div class="col-md-6">
                <h2><i class="fas fa-shopping-bag me-2"></i>Detalhe da Encomenda</h2>
                <p class="text-muted">Código: <strong class="codigo_encomenda"><?= $dados_encomenda->codigo_encomenda ?></strong></p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="order-status">
                    <p class="info-label mb-2">Estado da Encomenda</p>
                    <?php
                    $status_class = 'status-pending';
                    switch (strtolower($dados_encomenda->estado)) {
                        case 'pendente': $status_class = 'status-pending'; break;
                        case 'em processamento': $status_class = 'status-processing'; break;
                        case 'enviada': $status_class = 'status-shipped'; break;
                        case 'concluida': $status_class = 'status-delivered'; break;
                        case 'cancelada': $status_class = 'status-cancelled'; break;
                    }
                    ?>
                    <span class="status-badge <?= $status_class ?>"><?= $dados_encomenda->estado ?></span>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Informações da Encomenda</h5>
            </div>
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="far fa-calendar-alt me-2"></i>Data da Encomenda</p>
                    <p class="info-value"><?= $dados_encomenda->data_encomenda ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="far fa-clock me-2"></i>Horário de Entrega</p>
                    <p class="info-value"><?= !empty($dados_encomenda->horario_entrega) ? $dados_encomenda->horario_entrega : 'A definir' ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="fas fa-envelope me-2"></i>Email</p>
                    <p class="info-value"><?= $dados_encomenda->email ?></p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="fas fa-map-marker-alt me-2"></i>Morada</p>
                    <p class="info-value"><?= $dados_encomenda->morada ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="fas fa-city me-2"></i>Cidade</p>
                    <p class="info-value"><?= $dados_encomenda->cidade ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details">
                    <p class="info-label"><i class="fas fa-phone me-2"></i>Telefone</p>
                    <p class="info-value"><?= !empty($dados_encomenda->telefone) ? $dados_encomenda->telefone : 'Não fornecido' ?></p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="delivery-info">
                    <h5><i class="fas fa-truck me-2"></i>Informações de Entrega</h5>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <p class="info-label">Peso Total Estimado</p>
                            <p class="info-value"><?= number_format($peso_total, 2, ',', '.') ?> kg</p>
                        </div>
                        <div class="col-md-4">
                            <p class="info-label">Quantidade de Itens</p>
                            <p class="info-value"><?= $quantidade_itens ?></p>
                        </div>
                        <div class="col-md-4">
                            <p class="info-label">Zona de Entrega</p>
                            <p class="info-value"><?= ucfirst($zona) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <h5 class="mb-3"><i class="fas fa-box-open me-2"></i>Produtos da Encomenda</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50%">Produto</th>
                                <th class="text-center">Quantidade</th>
                                <th class="text-end">Preço / Uni.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($produtos_encomenda as $produto): ?>
                                <tr>
                                    <td>
                                        <?= $produto->designacao_produto ?>
                                        <?php if($produto->tem_promocao): ?>
                                            <span class="promo-badge">
                                                <i class="fas fa-tag"></i> -<?= number_format($produto->desconto_percentual, 0) ?>%
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= $produto->quantidade ?></td>
                                    <td class="text-end">
                                        <?php if($produto->tem_promocao && isset($produto->preco_sem_promocao)): ?>
                                            <span class="price-original">
                                                <?= number_format($produto->preco_sem_promocao, 2, ',', '.') ?> Akz
                                            </span>
                                            <br>
                                            <span class="price-discounted">
                                                <?= number_format($produto->preco_unidade, 2, ',', '.') ?> Akz
                                            </span>
                                        <?php else: ?>
                                            <?= number_format($produto->preco_unidade, 2, ',', '.') ?> Akz
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php 
                                        $subtotal = $produto->quantidade * $produto->preco_unidade;
                                        ?>
                                        <strong><?= number_format($subtotal, 2, ',', '.') ?> Akz</strong>
                                        
                                        <?php if($produto->tem_promocao && isset($produto->economia_unitaria)): ?>
                                            <br>
                                            <small class="text-success">
                                                <i class="fas fa-arrow-down"></i>
                                                Economizou: <?= number_format($produto->economia_unitaria * $produto->quantidade, 2, ',', '.') ?> Akz
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="3" class="text-end">Subtotal:</td>
                                <td class="text-end"><?= number_format($total_encomenda, 2, ',', '.') ?> Akz</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Taxa de Entrega:</td>
                                <td class="text-end"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</td>
                            </tr>
                            <tr class="total-row">
                                <td colspan="3" class="text-end">Valor total:</td>
                                <td class="text-end"><strong><?= number_format($total_final, 2, ',', '.') ?> Akz</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if($economia_total > 0): ?>
                    <div class="savings-highlight">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <i class="fas fa-piggy-bank me-2"></i>
                                <span class="savings-text">Você economizou com promoções nesta encomenda:</span>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="savings-text text-success">
                                    <?= number_format($economia_total, 2, ',', '.') ?> Akz
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 text-center">
                <a href="?a=historico_encomendas" class="btn btn-outline-primary me-2">
                    <i class="fas fa-history me-2"></i>Ver Histórico de Encomendas
                </a>
            </div>
        </div>
    </div>

    <div class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });
        
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>