<div class="container_carrinho py-4">
    <div class="linha mb-4">
        <div class="coluna">
            <h2 class="texto-negrito"><i class="icone fas fa-clipboard-check me-2"></i> A sua encomenda - resumo</h2>
            <p class="texto-neutro">Por favor, confira os detalhes antes de confirmar sua encomenda.</p>
        </div>
    </div>

    <?php
        if (isset($_SESSION['aviso'])) {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
            echo '<i class="fas fa-exclamation-triangle me-2"></i>' . $_SESSION['aviso'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            unset($_SESSION['aviso']);
        }
        
        if (isset($_SESSION['erro'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo '<i class="fas fa-exclamation-circle me-2"></i>' . $_SESSION['erro'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            unset($_SESSION['erro']);
        }
    ?>

    <div class="row">
        <!-- LISTA DE PRODUTOS -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="icone fas fa-shopping-basket me-2"></i>Produtos
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-center">Quantidade</th>
                                    <th class="text-end">Valor total</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $subtotal = 0;
                            $peso_total = 0;
                            $economia_total = 0;
                            ?>
                            <?php foreach ($carrinho as $produto) : ?>
                                <?php 
                                    $peso_unitario = isset($produto['peso']) ? $produto['peso'] : 0.5;
                                    $quantidade = isset($produto['quantidade']) ? $produto['quantidade'] : 1;
                                    $peso_produto = $peso_unitario * $quantidade;
                                    $peso_total += $peso_produto;
                                    $subtotal += $produto['preco'];
                                    
                                    // Calcular economia se houver promoção
                                    if($produto['tem_promocao']) {
                                        $economia = ($produto['preco_unitario'] - $produto['preco_final_unitario']) * $quantidade;
                                        $economia_total += $economia;
                                    }
                                ?>
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="position-relative">
                                                <?php if($produto['tem_promocao']): ?>
                                                    <span class="badge bg-danger position-absolute" style="top: -8px; left: -8px; font-size: 9px; z-index: 1;">
                                                        -<?= number_format($produto['desconto_percentual'], 0) ?>%
                                                    </span>
                                                <?php endif; ?>
                                                <img src="assets/images/produtos/<?= $produto['imagem'] ?>" 
                                                     class="product-image me-3 rounded" 
                                                     alt="<?= $produto['titulo'] ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            </div>
                                            <div>
                                                <h6 class="mb-0"><?= $produto['titulo'] ?></h6>
                                                <?php if($produto['tem_promocao']): ?>
                                                    <div class="mt-1">
                                                        <small class="text-muted text-decoration-line-through d-block">
                                                            <?= number_format($produto['preco_unitario'], 2, ',', '.') ?> Akz/un
                                                        </small>
                                                        <small class="text-danger fw-bold">
                                                            <?= number_format($produto['preco_final_unitario'], 2, ',', '.') ?> Akz/un
                                                        </small>
                                                    </div>
                                                <?php else: ?>
                                                    <small class="text-muted d-block mt-1">
                                                        <?= number_format($produto['preco_unitario'], 2, ',', '.') ?> Akz/un
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge" style="background-color: #ee5337; color: #fff;"><?= $quantidade ?></span>
                                    </td>
                                    <td class="text-end align-middle">
                                        <strong class="<?= $produto['tem_promocao'] ? 'text-danger' : 'text-success' ?>">
                                            <?= number_format($produto['preco'], 2, ',', '.') ?> Akz
                                        </strong>
                                        <?php if($produto['tem_promocao']): ?>
                                            <small class="text-muted d-block mt-1">
                                                Economia: <?= number_format($economia, 2, ',', '.') ?> Akz
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($economia_total > 0): ?>
                        <div class="alert alert-success d-flex align-items-center mt-3" role="alert">
                            <i class="fas fa-tag me-2"></i>
                            <div>
                                <strong>Você está economizando <?= number_format($economia_total, 2, ',', '.') ?> Akz</strong> com promoções ativas!
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- DADOS DO CLIENTE -->
            <div class="card mb-4">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="icone fas fa-user me-2"></i>Dados do Cliente</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nome:</label>
                                <p class="fw-bold mb-0"><?= $cliente->nome_completo ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Morada:</label>
                                <p class="fw-bold mb-0"><?= $cliente->morada ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Cidade:</label>
                                <p class="fw-bold mb-0"><?= $cliente->cidade ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Email:</label>
                                <p class="fw-bold mb-0"><?= $cliente->email ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Telefone:</label>
                                <p class="fw-bold mb-0"><?= $cliente->telefone ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMAÇÕES DE ENTREGA -->
            <div class="card mb-4">
                <div class="card-header py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="icone fas fa-truck me-2"></i>Informações de Entrega</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Cidade de entrega:</label>
                                <p class="fw-bold mb-0"><?= isset($_SESSION['endereco_entrega']['cidade']) ? $_SESSION['endereco_entrega']['cidade'] : $cliente->cidade ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Zona:</label>
                                <p class="fw-bold mb-0"><?= isset($_SESSION['endereco_entrega']['zona']) ? ucfirst($_SESSION['endereco_entrega']['zona']) : 'Centro' ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Endereço:</label>
                                <p class="fw-bold mb-0"><?= isset($_SESSION['endereco_entrega']['endereco']) ? $_SESSION['endereco_entrega']['endereco'] : $cliente->morada ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Peso total:</label>
                                <p class="fw-bold mb-0" style="color: #ee5337;"><?= number_format($peso_total, 2, ',', '.') ?> kg</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DADOS DE PAGAMENTO -->
            <div class="card mb-4">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="icone fas fa-credit-card me-2"></i>Dados do Pagamento</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Conta bancária:</label>
                                <p class="fw-bold mb-0">1234567890</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Código da encomenda:</label>
                                <p class="mb-0"><span class="badge fs-6" style="background-color: #ee5337;"><?= $_SESSION['codigo_encomenda'] ?></span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info d-flex align-items-start" role="alert">
                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                <div>
                                    <strong>Importante:</strong> Utilize o código da encomenda como referência ao efetuar o pagamento.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MORADA ALTERNATIVA -->
            <div class="card mb-4">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="icone fas fa-map-marker-alt me-2"></i>Morada alternativa de entrega</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" onchange="usar_morada_alternativa()" type="checkbox" name="check_morada_alternativa" id="check_morada_alternativa">
                        <label class="form-check-label" for="check_morada_alternativa">
                            Definir uma morada alternativa para entrega
                        </label>
                    </div>
                    
                    <div id="morada_alternativa" style="display: none">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Morada:</label>
                                    <input class="form-control" type="text" id="text_morada_alternativa" placeholder="Ex: Rua Principal, 123">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Cidade:</label>
                                    <select class="form-select" id="text_cidade_alternativa">
                                        <option value="Luanda">Luanda</option>
                                        <option value="Benguela">Benguela</option>
                                        <option value="Huambo">Huambo</option>
                                        <option value="Lobito">Lobito</option>
                                        <option value="Lubango">Lubango</option>
                                        <option value="Cabinda">Cabinda</option>
                                        <option value="Malanje">Malanje</option>
                                        <option value="Namibe">Namibe</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Zona:</label>
                                    <select class="form-select" id="text_zona_alternativa">
                                        <option value="centro">Centro</option>
                                        <option value="periferia">Periferia</option>
                                        <option value="rural">Rural</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email:</label>
                                    <input class="form-control" type="email" id="text_email_alternativo" placeholder="Ex: exemplo@email.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telefone:</label>
                                    <input class="form-control" type="text" id="text_telefone_alternativo" placeholder="Ex: 900 000 000">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ponto de Referência:</label>
                                    <input class="form-control" type="text" id="text_referencia_alternativo" placeholder="Ex: Próximo ao mercado">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- RESUMO DO PEDIDO -->
        <div class="col-lg-4">
            <div class="card mb-4 summary-card">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="icone fas fa-receipt me-2"></i>Resumo do Pedido</h5>
                </div>
                <div class="card-body">
                    <?php
                    $cidade_entrega = isset($_SESSION['endereco_entrega']['cidade']) ? $_SESSION['endereco_entrega']['cidade'] : $cliente->cidade;
                    $zona_entrega = isset($_SESSION['endereco_entrega']['zona']) ? $_SESSION['endereco_entrega']['zona'] : 'centro';
                    
                    if (!function_exists('calcular_taxa_entrega')) {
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
                            
                            $taxa_entrega = $taxa_base * $fator_peso * $fator_valor * $fator_zona;
                            return round($taxa_entrega);
                        }
                    }
                    
                    $taxa_entrega = calcular_taxa_entrega($cidade_entrega, $peso_total, $subtotal, $zona_entrega);
                    
                    // ✅ CALCULAR TOTAL COM/SEM PROMOÇÃO
                    $subtotal_sem_desconto = $subtotal + $economia_total;
                    $total_sem_desconto = $subtotal_sem_desconto + $taxa_entrega;
                    $total = $subtotal + $taxa_entrega;
                    ?>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                            Subtotal
                            <span id="subtotal">
                                <span><?= number_format($subtotal, 2, ',', '.') ?> Akz</span>
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            Taxa de entrega
                            <span id="taxa" style="color: #ee5337;"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</span>
                        </li>
                        
                        <?php if($economia_total > 0): ?>
                        <!-- ✅ DESTAQUE DE ECONOMIA -->
                        <li class="list-group-item border-0 ">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-success">Economia Total</span> 
                                </div>
                                <span class="text-success fw-bold mb-0"> -<?= number_format($economia_total, 2, ',', '.') ?> Akz</span>
                            </div>
                        </li>
                        <?php endif; ?>
                        
                    
                        
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                            <div>
                                <strong>Total a Pagar</strong>
                                <?php if($economia_total > 0): ?>
                                <br>
                                <small class="text-muted text-decoration-line-through">
                                    <?= number_format($total_sem_desconto, 2, ',', '.') ?> Akz
                                </small>
                                <?php endif; ?>
                            </div>
                            <span class="total-price fw-bold text-success fs-5" id="total-price">
                                <?= number_format($total, 2, ',', '.') ?> Akz
                            </span>
                        </li>
                    </ul>

                    

                    <!-- Horário de Entrega -->
                    <div class="card mb-3">
                        <div class="card-header text-white py-2" style="background-color: #e0e0e0;">
                            <h6 class="mb-0 text-black"><i class="icone fas fa-clock me-2"></i>Horário de Entrega</h6>
                        </div>
                        <div class="card-body py-2">
                            <?php if(isset($_SESSION['horario_entrega'])): ?>
                                <p class="mb-0 fw-bold text-black text-center"><?= $_SESSION['horario_entrega'] ?></p>
                            <?php else: ?>
                                <p class="text-danger mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Nenhum horário selecionado. 
                                    <a href="?a=carrinho" class="text-decoration-none">Voltar ao carrinho</a> para escolher.
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="alert alert-info d-flex align-items-start mb-4" role="alert">
                        <i class="fas fa-truck me-2 mt-1"></i>
                        <div>
                            <strong>Informação de entrega:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Sua encomenda será entregada em 1 hora após confirmação do pagamento</li>
                            </ul>
                        </div>
                    </div>
            
                    <div class="d-grid gap-2">
                        <a href="?a=carrinho" class="btn btn-outline-success btn-lg py-2">
                            <i class="fas fa-arrow-left me-2"></i>Voltar ao carrinho
                        </a>
                        <button onclick="confirmarEncomenda()" class="btn btn-success btn-lg py-2" id="confirmar-btn">
                            <i class="fas fa-check-circle me-2"></i>Confirmar encomenda
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scroll Buttons -->
<div class="scroll-buttons">
    <button id="scrollTopBtn" class="scroll-button scroll-top-hidden" title="Ir para o topo">
        <i class="fas fa-arrow-up"></i>
    </button>
    <button id="scrollBottomBtn" class="scroll-button" title="Ir para o fim">
        <i class="fas fa-arrow-down"></i>
    </button>
</div>

<script>
    function usar_morada_alternativa() {
        const check = document.getElementById('check_morada_alternativa');
        const morada_alternativa = document.getElementById('morada_alternativa');
        
        if (check.checked) {
            morada_alternativa.style.display = 'block';
        } else {
            morada_alternativa.style.display = 'none';
        }
    }
    
    function confirmarEncomenda() {
        const check = document.getElementById('check_morada_alternativa');
        const confirmarBtn = document.getElementById('confirmar-btn');
        
        if (check.checked) {
            const morada = document.getElementById('text_morada_alternativa').value.trim();
            const cidade = document.getElementById('text_cidade_alternativa').value;
            const zona = document.getElementById('text_zona_alternativa').value;
            const email = document.getElementById('text_email_alternativo').value.trim();
            const telefone = document.getElementById('text_telefone_alternativo').value.trim();
            
            if (!morada || !cidade || !zona || !email || !telefone) {
                alert('Por favor, preencha todos os campos obrigatórios da morada alternativa.');
                return false;
            }
            
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regexEmail.test(email)) {
                alert('Por favor, insira um email válido.');
                document.getElementById('text_email_alternativo').focus();
                return false;
            }
            
            const regexTelefone = /^[0-9]{9}$/;
            const telefoneNumeros = telefone.replace(/\s/g, '');
            if (!regexTelefone.test(telefoneNumeros)) {
                alert('Por favor, insira um número de telefone válido (9 dígitos).');
                document.getElementById('text_telefone_alternativo').focus();
                return false;
            }
        }
        
        <?php if(!isset($_SESSION['horario_entrega'])): ?>
            alert('Por favor, volte ao carrinho e selecione um horário de entrega.');
            return false;
        <?php endif; ?>
        
        confirmarBtn.disabled = true;
        confirmarBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processando encomenda...';
        
        let dadosEncomenda = {
            confirmar_encomenda: true
        };
        
        if (check.checked) {
            dadosEncomenda.morada_alternativa = {
                morada: document.getElementById('text_morada_alternativa').value.trim(),
                cidade: document.getElementById('text_cidade_alternativa').value,
                zona: document.getElementById('text_zona_alternativa').value,
                email: document.getElementById('text_email_alternativo').value.trim(),
                telefone: document.getElementById('text_telefone_alternativo').value.trim(),
                referencia: document.getElementById('text_referencia_alternativo').value.trim()
            };
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '?a=confirmar_encomenda';
        
        Object.keys(dadosEncomenda).forEach(key => {
            if (typeof dadosEncomenda[key] === 'object') {
                Object.keys(dadosEncomenda[key]).forEach(subKey => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `${key}[${subKey}]`;
                    input.value = dadosEncomenda[key][subKey];
                    form.appendChild(input);
                });
            } else {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = dadosEncomenda[key];
                form.appendChild(input);
            }
        });
        
        document.body.appendChild(form);
        form.submit();
    }
    
    // Scroll functionality
    const scrollTopBtn = document.getElementById("scrollTopBtn");
    const scrollBottomBtn = document.getElementById("scrollBottomBtn");
    
    window.onscroll = function() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.classList.remove("scroll-top-hidden");
        } else {
            scrollTopBtn.classList.add("scroll-top-hidden");
        }
        
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
            scrollBottomBtn.classList.add("scroll-bottom-hidden");
        } else {
            scrollBottomBtn.classList.remove("scroll-bottom-hidden");
        }
    };
    
    scrollTopBtn.addEventListener("click", function() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
    
    scrollBottomBtn.addEventListener("click", function() {
        window.scrollTo({
            top: document.body.scrollHeight,
            behavior: "smooth"
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const invalidField = document.querySelector('.is-invalid');
        if (invalidField) {
            invalidField.focus();
        }
    });
</script>