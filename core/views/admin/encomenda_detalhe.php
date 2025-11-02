<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --light-color: #ecf0f1;
        --dark-color: #34495e;
        --success-color: #2ecc71;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
    }
    
    body {
        background-color: #f8f9fa;
        color: #333;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        scroll-behavior: smooth;
    }
    
    .content-wrapper {
        padding: 30px;
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 25px;
    }
    
    .card-header {
        background-color: white;
        border-bottom: 1px solid #e9ecef;
        padding: 15px 20px;
    }

    .breadcrumb-custom {
        background-color: transparent;
        padding: 0;
        margin-bottom: 1rem;
    }
    
    .breadcrumb-custom .breadcrumb-item {
        font-size: 1rem;
    }
    
    .breadcrumb-custom .breadcrumb-item a {
        color:  #4361ee;
        text-decoration: none;
    }
    
    .breadcrumb-custom .breadcrumb-item a:hover {
        text-decoration: underline;
    }
    
    .status-badge {
        padding: 8px 15px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .status-badge:hover {
        opacity: 0.9;
    }
    
    .status-badge.pending {
        background-color: #fff3cd;
        border: 1px solid #f39c12;
        color: #000;
    }

    .status-badge.processing {
        background-color: #3498db;
        color: white;
    }
    
    .status-badge.sent {
        background-color: #2ecc71;
        color: white;
    }
    
    .status-badge.canceled {
        background-color: #e74c3c;
        color: white;
    }

    .status-badge.completed {
        background-color: #e9ecef;
        border: 1px solid #2ecc71;
        color: #2ecc71;
    }
    
    .action-btn {
        border-radius: 50px;
        padding: 5px 15px;
        font-size: 13px;
        margin-left: 10px;
    }
    
    .customer-info {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
    }
    
    .info-label {
        color: #7f8c8d;
        font-size: 13px;
        margin-bottom: 3px;
    }
    
    .info-value {
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .products-table {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .products-table thead {
        background-color: var(--light-color);
    }
    
    .products-table th {
        font-weight: 600;
        padding: 15px;
        color: var(--dark-color);
    }
    
    .products-table td {
        padding: 15px;
        vertical-align: middle;
    }
    
    .modal-status-option {
        padding: 10px;
        margin: 5px 0;
        border-radius: 5px;
        transition: all 0.2s;
    }
    
    .modal-status-option:hover {
        background-color: var(--light-color);
    }
    
    .modal-status-option.active {
        background-color: var(--secondary-color);
        color: white;
    }
    
    .back-btn {
        background-color: var(--primary-color);
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .back-btn:hover {
        background-color: var(--dark-color);
        color: white;
    }
    
    .order-code {
        color: var(--secondary-color);
        font-weight: 500;
    }
    
    .scroll-to-top {
        position: fixed;
        bottom: 80px;
        right: 30px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
        z-index: 1000;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .scroll-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .scroll-to-top:hover {
        background-color: var(--secondary-color);
        transform: translateY(-3px);
    }
    
    .back-to-previous {
        position: fixed;
        bottom: 30px;
        right: 70px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--dark-color);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
        z-index: 1000;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .back-to-previous.show {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-previous:hover {
        background-color: var(--secondary-color);
        transform: translateY(-3px);
    }

    .delivery-info {
        background-color: #e9f7ef;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        border-left: 4px solid #28a745;
    }

    .delivery-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .delivery-item {
        flex: 1;
        min-width: 150px;
    }

    .subtotal-row {
        background-color: #f8f9fa;
        font-weight: 500;
    }

    .delivery-row {
        background-color: #fff3cd;
        font-weight: 500;
    }

    .total-row {
        background-color: #d4edda;
        font-weight: 700;
        font-size: 1.1em;
    }

    /* ✅ ESTILOS PARA PROMOÇÕES */
    .promo-badge {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.75em;
        font-weight: bold;
        margin-left: 8px;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
    }
    
    .price-original {
        text-decoration: line-through;
        color: #6c757d;
        font-size: 0.9em;
        display: block;
        margin-bottom: 2px;
    }
    
    .price-discounted {
        color: #dc3545;
        font-weight: bold;
        font-size: 1.05em;
    }

    .price-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 2px;
    }

    .savings-row {
        background-color: #d4edda;
        border-left: 4px solid #28a745;
        font-weight: 600;
        color: #155724;
    }

    .savings-icon {
        color: #28a745;
        margin-right: 5px;
    }
</style>

<body>
    <?php
        /**
         * Função para calcular a taxa de entrega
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

        // Calcular peso total, quantidade de itens e economia total
        $peso_total = 0;
        $quantidade_itens = 0;
        $total_encomenda = 0;
        $economia_total = 0;
        
        foreach($lista_produtos as $produto) {
            $peso_produto = isset($produto->peso) ? $produto->peso : 0.5;
            $peso_total += $peso_produto * $produto->quantidade;
            $quantidade_itens += $produto->quantidade;
            
            // ✅ Calcular total usando o preço que foi pago (com ou sem promoção)
            $total_encomenda += $produto->preco_unidade * $produto->quantidade;
            
            // ✅ Se teve promoção, calcular a economia
            if(isset($produto->tem_promocao) && $produto->tem_promocao == 1 && isset($produto->preco_sem_promocao)) {
                $economia_por_produto = ($produto->preco_sem_promocao - $produto->preco_unidade) * $produto->quantidade;
                $economia_total += $economia_por_produto;
            }
        }
        
        // Determinar zona com base no endereço
        $zona = 'centro';
        if (strpos(strtolower($encomenda->morada), 'periferia') !== false || 
            strpos(strtolower($encomenda->morada), 'subúrbio') !== false) {
            $zona = 'periferia';
        } elseif (strpos(strtolower($encomenda->morada), 'rural') !== false ||
                strpos(strtolower($encomenda->morada), 'campo') !== false) {
            $zona = 'rural';
        }
        
        // Calcular taxa de entrega
        $taxa_entrega = calcular_taxa_entrega(
            $encomenda->cidade,
            $peso_total,
            $total_encomenda,
            $zona
        );
        
        // Calcular total final
        $total_final = $total_encomenda + $taxa_entrega;
    ?>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- MENU LATERAL -->
            <div class="col-lg-2 col-md-3">
                <?php include(__DIR__ . '/layouts/admin_menu.php')?>
            </div>
            
            <!-- CONTEÚDO PRINCIPAL -->
            <div class="col-lg-10 col-md-9">
                <div class="content-wrapper">
                    <!-- BREADCRUMB -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-custom">
                            <li class="breadcrumb-item"><a href="?a=admin_dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="?a=lista_encomendas">Encomendas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalhes da encomenda</li>
                        </ol>
                    </nav>
                    
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="mb-0">Detalhes da Encomenda</h4>
                                    <span class="order-code">#<?= $encomenda->codigo_encomenda ?></span>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <?php 
                                        $statusClass = '';
                                        switch($encomenda->estado) {
                                            case 'PENDENTE':
                                                $statusClass = 'pending';
                                                break;
                                            case 'EM PROCESSAMENTO':
                                                $statusClass = 'processing';
                                                break;
                                            case 'ENVIADA':
                                                $statusClass = 'sent';
                                                break;
                                            case 'CANCELADA':
                                                $statusClass = 'canceled';
                                                break;
                                            case 'CONCLUIDA':
                                                $statusClass = 'completed';
                                                break;
                                        }
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>" onclick="apresentarModal()">
                                        <i class="fas fa-circle-notch me-1"></i> <?= $encomenda->estado ?>
                                    </span>
                                    
                                    <?php if($encomenda->estado == 'EM PROCESSAMENTO'): ?>                       
                                        <a href="?a=criar_pdf_encomenda&e=<?= core\classes\Store::aesEncriptar($encomenda->id_encomenda)?>" class="btn btn-outline-primary action-btn">
                                            <i class="fas fa-file-pdf me-1"></i> Ver PDF
                                        </a>
                                    <?php elseif($encomenda->estado == 'ENVIADA'): ?>
                                        <a href="?a=enviar_pdf_encomenda&e=<?= core\classes\Store::aesEncriptar($encomenda->id_encomenda)?>" class="btn btn-outline-primary action-btn">
                                            <i class="fas fa-paper-plane me-1"></i> Enviar PDF
                                        </a>
                                    <?php elseif($encomenda->estado == 'CANCELADA'): ?>
                                        <a href="?a=enviar_cancelamento&e=<?= core\classes\Store::aesEncriptar($encomenda->id_encomenda)?>" class="btn btn-outline-danger action-btn">
                                            <i class="fas fa-times-circle me-1"></i> Enviar cancelamento
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- INFORMAÇÕES DO CLIENTE -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-4"><i class="fas fa-user me-2"></i>Informação do Cliente</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="info-label">Nome</div>
                                            <div class="info-value"><?= $encomenda->nome_completo ?></div>
                                            
                                            <div class="info-label">Email</div>
                                            <div class="info-value"><?= $encomenda->email ?></div>
                                            
                                            <div class="info-label">Telefone</div>
                                            <div class="info-value"><?= $encomenda->telefone ?></div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="info-label">Data da Encomenda</div>
                                            <div class="info-value"><?= $encomenda->data_encomenda ?></div>
                                            
                                            <div class="info-label">Horário de Entrega</div>
                                            <div class="info-value"><?= !empty($encomenda->horario_entrega) ? $encomenda->horario_entrega : 'A definir' ?></div>
                                            
                                            <div class="info-label">Morada</div>
                                            <div class="info-value"><?= $encomenda->morada ?></div>
                                            
                                            <div class="info-label">Cidade</div>
                                            <div class="info-value"><?= $encomenda->cidade ?></div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="card bg-light h-100">
                                                <div class="card-body text-center">
                                                    <h6 class="mb-3">Estado da encomenda</h6>
                                                    <div class="mb-3">
                                                        <span class="status-badge <?= $statusClass ?> d-inline-block mb-2">
                                                            <?= $encomenda->estado ?>
                                                        </span>
                                                    </div>
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="apresentarModal()">
                                                        <i class="fas fa-edit me-1"></i> Alterar Estado
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informações de Entrega -->
                                    <div class="delivery-info mt-4">
                                        <h6><i class="fas fa-truck me-2"></i>Informações de Entrega</h6>
                                        <div class="delivery-details mt-3">
                                            <div class="delivery-item">
                                                <div class="info-label">Peso Total Estimado</div>
                                                <div class="info-value"><?= number_format($peso_total, 2, ',', '.') ?> kg</div>
                                            </div>
                                            <div class="delivery-item">
                                                <div class="info-label">Quantidade de Itens</div>
                                                <div class="info-value"><?= $quantidade_itens ?></div>
                                            </div>
                                            <div class="delivery-item">
                                                <div class="info-label">Zona de Entrega</div>
                                                <div class="info-value"><?= ucfirst($zona) ?></div>
                                            </div>
                                            <div class="delivery-item">
                                                <div class="info-label">Taxa de Entrega</div>
                                                <div class="info-value text-success"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- TABELA DOS PRODUTOS -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Itens da Encomenda</h5>
                            <div class="table-responsive products-table">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th class="text-end">Preço/unid</th>
                                            <th class="text-center">Quantidade</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        foreach($lista_produtos as $produto):
                                            $subtotal = $produto->preco_unidade * $produto->quantidade;
                                            $tem_promocao = isset($produto->tem_promocao) && $produto->tem_promocao == 1;
                                        ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-light rounded p-2 me-3">
                                                            <i class="fas fa-box text-secondary"></i>
                                                        </div>
                                                        <div>
                                                            <?= $produto->designacao_produto ?>
                                                            <?php if($tem_promocao): ?>
                                                                <span class="promo-badge">
                                                                    <i class="fas fa-tag"></i> -<?= number_format($produto->desconto_percentual, 0) ?>%
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <div class="price-container">
                                                        <?php if($tem_promocao && isset($produto->preco_sem_promocao)): ?>
                                                            <span class="price-original">
                                                                <?= number_format($produto->preco_sem_promocao, 2, ',', '.') ?> Akz
                                                            </span>
                                                            <span class="price-discounted">
                                                                <?= number_format($produto->preco_unidade, 2, ',', '.') ?> Akz
                                                            </span>
                                                        <?php else: ?>
                                                            <?= number_format($produto->preco_unidade, 2, ',', '.') ?> Akz
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark"><?= $produto->quantidade ?></span>
                                                </td>
                                                <td class="text-end fw-bold">
                                                    <?= number_format($subtotal, 2, ',', '.') ?> Akz
                                                </td>
                                            </tr>
                                        <?php endforeach; ?> 
                                        
                                        <tr class="subtotal-row">
                                            <td colspan="3" class="text-end">Subtotal:</td>
                                            <td class="text-end"><?= number_format($total_encomenda, 2, ',', '.') ?> Akz</td>
                                        </tr>
                                        
                                        <?php if($economia_total > 0): ?>
                                        <tr class="savings-row">
                                            <td colspan="3" class="text-end">
                                                <i class="fas fa-piggy-bank savings-icon"></i>Economia com Promoções:
                                            </td>
                                            <td class="text-end">-<?= number_format($economia_total, 2, ',', '.') ?> Akz</td>
                                        </tr>
                                        <?php endif; ?>
                                        
                                        <tr class="delivery-row">
                                            <td colspan="3" class="text-end">
                                                <i class="fas fa-truck me-2"></i>Taxa de Entrega:
                                            </td>
                                            <td class="text-end"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</td>
                                        </tr>
                                        
                                        <tr class="total-row">
                                            <td colspan="3" class="text-end">Valor Total:</td>
                                            <td class="text-end"><strong><?= number_format($total_final, 2, ',', '.') ?> Akz</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <?php if($economia_total > 0): ?>
                            <div class="alert alert-success mt-3 mb-0">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>O cliente economizou <?= number_format($economia_total, 2, ',', '.') ?> Akz</strong> com produtos em promoção nesta encomenda!
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- BOTÃO DE AÇÃO -->
                    <div class="text-center mt-4 mb-5">
                        <a href="?a=lista_encomendas" class="back-btn btn">
                            <i class="fas fa-arrow-left me-2"></i> Voltar para Lista de Encomendas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll to Top Button -->
    <div class="scroll-to-top" id="scrollToTop" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </div>
    
    <!-- Botão para voltar à página anterior -->
    <div class="back-to-previous" id="backToPrevious" onclick="goBack()">
        <i class="fas fa-arrow-left"></i>
    </div>
    
    <!-- Status Modal -->
    <div class="modal fade" id="modalStatus" tabindex="-1" aria-labelledby="modalStatusLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalStatusLabel">
                        <i class="fas fa-exchange-alt me-2"></i>Alterar estado da encomenda
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <?php foreach(STATUS as $estado): ?>
                            <?php if($encomenda->estado == $estado): ?>
                                <div class="modal-status-option active">
                                    <i class="fas fa-check-circle me-2"></i><?= $estado ?>
                                </div>
                            <?php else: ?>
                                <a href="?a=encomenda_alterar_estado&e=<?= core\classes\Store::aesEncriptar($encomenda->id_encomenda) ?>&s=<?= $estado ?>" 
                                   class="modal-status-option d-block text-decoration-none text-dark">
                                    <?= $estado ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function apresentarModal(){
            var modalStatus = new bootstrap.Modal(document.getElementById('modalStatus'));
            modalStatus.show();
        }
        
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
        
        function goBack() {
            window.history.back();
        }
        
        window.addEventListener('scroll', function() {
            const scrollToTopBtn = document.getElementById('scrollToTop');
            const backToPreviousBtn = document.getElementById('backToPrevious');
            
            if (window.pageYOffset > 100) {
                scrollToTopBtn.classList.add('show');
                backToPreviousBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
                backToPreviousBtn.classList.remove('show');
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const backToPreviousBtn = document.getElementById('backToPrevious');
            backToPreviousBtn.classList.add('show');
        });
    </script>
</body>
</html>