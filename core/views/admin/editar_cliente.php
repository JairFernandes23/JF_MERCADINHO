<?php use core\classes\Store; ?>

<style>
    :root {
        --cor-primaria: #4361ee;
        --cor-secundaria: #3f37c9;
        --cor-destaque: #4895ef;
        --cor-clara: #f8f9fa;
        --cor-escura: #212529;
    }

    .conteudo-principal {
        padding: 30px;
    }
    
    .cartao {
        border-radius: 10px;
        border: none;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.09);
        margin-bottom: 30px;
    }
    
    .cartao-cabecalho {
        background-color: white;
        border-bottom: 1px solid #eee;
        padding: 20px;
        border-radius: 10px 10px 0 0 !important;
    }
    
    .botao-primario {
        background-color: var(--cor-primaria);
        color: white;
        border-color: var(--cor-primaria);
    }
    
    .botao-primario:hover {
        background-color: var(--cor-secundaria);
        color: white;
        border-color: var(--cor-secundaria);
    }
    
    .botao-secundario {
        background-color: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    
    .botao-secundario:hover {
        background-color: #5a6268;
        color: white;
        border-color: #5a6268;
    }
    
    .alerta {
        border-radius: 10px;
        border: none;
    }
    
    .titulo-cabecalho {
        font-weight: 600;
        color: #333;
    }
    
    .formulario-grupo {
        margin-bottom: 1.5rem;
        position: relative;
    }
    
    .label-formulario {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .input-formulario {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .input-formulario:focus {
        border-color: var(--cor-primaria);
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }
    
    .texto-ajuda {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    .icone-campo {
        color: var(--cor-primaria);
        margin-right: 8px;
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
        color: var(--cor-primaria);
        text-decoration: none;
    }
    
    .breadcrumb-custom .breadcrumb-item a:hover {
        text-decoration: underline;
    }
    
    .separador {
        border-top: 1px solid #eee;
        margin: 1rem 0;
    }
    
    .info-atual {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 1rem;
    }
    
    .info-atual .label {
        font-weight: 600;
        color: #495057;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-atual .valor {
        color: #212529;
        font-size: 1rem;
        margin-top: 2px;
    }

    /* Estilos para validação */
    .error-message {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        min-height: 16px;
    }

    .formulario-grupo.error .input-formulario,
    .formulario-grupo.error .form-control,
    .formulario-grupo.error .form-select {
        border: 1px solid #d32f2f;
        background-color: #fff5f5;
    }

    .formulario-grupo.success .input-formulario,
    .formulario-grupo.success .form-control,
    .formulario-grupo.success .form-select {
        border: 1px solid #2e7d32;
        background-color: #f1f8e9;
    }

    .formulario-grupo .input-formulario,
    .formulario-grupo .form-control,
    .formulario-grupo .form-select {
        transition: border-color 0.3s ease, background-color 0.3s ease;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- MENU LATERAL -->
            <div class="col-md-2 px-0">
                <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
            </div>
            
            <!-- CONTEÚDO PRINCIPAL -->
            <div class="col-md-10 conteudo-principal">

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-custom">
                        <li class="breadcrumb-item"><a href="?a=admin_dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="?a=lista_clientes">Clientes</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Editar Cliente</li>
                    </ol>
                </nav>

                <!-- Cabeçalho da Página -->
                <div class="cartao cartao-cabecalho mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="titulo-cabecalho mb-0">
                                <i class="fas fa-user-edit me-2"></i>Editar Cliente
                            </h4>
                            <p class="text-muted mb-0">Atualize as informações do cliente</p>
                        </div>
                        <div>
                            <a href="?a=lista_clientes" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar à Lista
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- MENSAGEM DE ALERTAS -->
                <?php if(isset($_SESSION['erro'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show alerta" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= $_SESSION['erro'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['sucesso'])): ?>
                    <div class="alert alert-success alert-dismissible fade show alerta" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['sucesso'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <?php unset($_SESSION['sucesso']) ?>
                    </div>
                <?php endif; ?>
                
                <!-- FORMULÁRIO DE EDIÇÃO -->
                <div class="cartao">
                    <div class="card-body p-4">                        
                        <!-- FORMULÁRIO PARA EDITAR CLIENTE -->
                        <form method="POST" action="?a=editar_cliente_submit" id="formEditarCliente">
                            
                            <!-- CAMPO HIDDEN COM ID DO CLIENTE -->
                            <input type="hidden" name="id_cliente" value="<?= Store::aesDesencriptar($_GET['c']) ?>">
                            
                            <!-- Informações Básicas -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="nome_completo" class="form-label label-formulario">
                                            <i class="fas fa-user icone-campo"></i>Nome Completo
                                        </label>
                                        <input type="text" 
                                               class="form-control input-formulario" 
                                               id="nome_completo"
                                               maxlength="100" 
                                               name="text_nome_completo"
                                               value="<?= htmlspecialchars($dados_cliente->nome_completo) ?>" 
                                               required>
                                        <span class="error-message" id="nomeError"></span>
                                        <div class="texto-ajuda">Nome completo do cliente</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="email" class="form-label label-formulario">
                                            <i class="fas fa-envelope icone-campo"></i>Email / Usuário
                                        </label>
                                        <input type="email" 
                                               class="form-control input-formulario" 
                                               id="email"
                                               maxlength="100"
                                               name="text_email"
                                               value="<?= htmlspecialchars($dados_cliente->email) ?>" 
                                               required>
                                        <span class="error-message" id="emailError"></span>
                                        <div class="texto-ajuda">Email usado para login no sistema</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="telefone" class="form-label label-formulario">
                                            <i class="fas fa-phone icone-campo"></i>Telefone
                                        </label>
                                        <input type="tel" 
                                               class="form-control input-formulario" 
                                               id="telefone"
                                               maxlength="11"
                                               name="text_telefone"
                                               value="<?= htmlspecialchars($dados_cliente->telefone) ?>" 
                                               placeholder="9XX-XXX-XXX">
                                        <span class="error-message" id="telefoneError"></span>
                                        <div class="texto-ajuda">Número de telefone angolano (9XXXXXXXX)</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="status" class="form-label label-formulario">
                                            <i class="fas fa-toggle-on icone-campo"></i>Estado da Conta
                                        </label>
                                        <select class="form-select input-formulario" id="status" name="select_activo" required>
                                            <option value="1" <?= $dados_cliente->activo == 1 ? 'selected' : '' ?>>Ativada</option>
                                            <option value="0" <?= $dados_cliente->activo == 0 ? 'selected' : '' ?>>Desativada</option>
                                        </select>
                                        <span class="error-message" id="statusError"></span>
                                        <div class="texto-ajuda">Estado atual da conta do cliente</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Seção de Endereço -->
                            <div class="separador"></div>
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mb-3">
                                        <i class="fas fa-map-marker-alt icone-campo"></i>Informações de Endereço
                                    </h6>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="endereco" class="form-label label-formulario">
                                            <i class="fas fa-home icone-campo"></i>Endereço
                                        </label>
                                        <input type="text" 
                                               class="form-control input-formulario" 
                                               id="endereco"
                                               maxlength="200"
                                               name="text_morada"
                                               value="<?= htmlspecialchars($dados_cliente->morada) ?>" 
                                               placeholder="Rua, número, complemento">
                                        <span class="error-message" id="moradaError"></span>
                                        <div class="texto-ajuda">Endereço completo do cliente</div>
                                    </div>
                                </div>
                            
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="cidade" class="form-label label-formulario">
                                            <i class="fas fa-city icone-campo"></i>Cidade
                                        </label>
                                        <input type="text" 
                                               class="form-control input-formulario" 
                                               id="cidade"
                                               maxlength="50"
                                               name="text_cidade"
                                               value="<?= htmlspecialchars($dados_cliente->cidade) ?>" 
                                               placeholder="Nome da cidade">
                                        <span class="error-message" id="cidadeError"></span>
                                        <div class="texto-ajuda">Cidade onde o cliente reside</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="separador"></div>
                            
                            <!-- Botões de Ação -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <a href="?a=lista_clientes" class="btn botao-secundario">
                                                <i class="fas fa-times me-2"></i>Cancelar
                                            </a>
                                        </div>
                                        <div>
                                            <button type="submit" class="btn botao-primario">
                                                <i class="fas fa-save me-2"></i>Salvar Alterações
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- INFORMAÇÕES ADICIONAIS -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="cartao">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle text-info me-2"></i>Informações da Conta
                                </h6>
                                <div class="info-atual">
                                    <div class="label">Cliente desde:</div>
                                    <div class="valor"><?= date('d/m/Y', strtotime($dados_cliente->criado_em)) ?></div>
                                </div>
                                <div class="info-atual">
                                    <div class="label">Última atualização:</div>
                                    <div class="valor"><?= isset($dados_cliente->atualizado_em) ? date('d/m/Y', strtotime($dados_cliente->atualizado_em)) : 'Nunca' ?></div>
                                </div>
                                <div class="info-atual">
                                    <div class="label">ID do Cliente:</div>
                                    <div class="valor">#CLT - <?= str_pad($dados_cliente->id_cliente, 2, '0', STR_PAD_LEFT) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="cartao">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-shopping-cart text-success me-2"></i>Estatísticas
                                </h6>
                                <div class="info-atual">
                                    <div class="label">Total de encomendas:</div>
                                    <div class="valor"><?= isset($dados_cliente->total_encomendas) ? $dados_cliente->total_encomendas : '0' ?></div>
                                </div>
                                <div class="info-atual">
                                    <div class="label">Valor total gasto:</div>
                                    <div class="valor"><?= isset($dados_cliente->valor_total_gasto) ? number_format($dados_cliente->valor_total_gasto, 2, ',', '.') : '0,00' ?>Akz</div>
                                </div>
                                <div class="info-atual">
                                    <div class="label">Última encomenda:</div>
                                    <div class="valor"><?= isset($dados_cliente->ultima_encomenda) && $dados_cliente->ultima_encomenda ? date('d/m/Y', strtotime($dados_cliente->ultima_encomenda)) : 'Nunca' ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formEditarCliente');
            const inputs = {
                email: document.getElementById('email'),
                nome: document.getElementById('nome_completo'),
                morada: document.getElementById('endereco'),
                cidade: document.getElementById('cidade'),
                telefone: document.getElementById('telefone'),
                status: document.getElementById('status')
            };

            const errorElements = {
                email: document.getElementById('emailError'),
                nome: document.getElementById('nomeError'),
                morada: document.getElementById('moradaError'),
                cidade: document.getElementById('cidadeError'),
                telefone: document.getElementById('telefoneError'),
                status: document.getElementById('statusError')
            };

            // Validação de email
            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Validação de nome completo
            function validateNome(nome) {
                const nomeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
                return nomeRegex.test(nome.trim()) && nome.trim().split(' ').length >= 2;
            }

            // Validação de morada
            function validateMorada(morada) {
                return morada.trim().length >= 5;
            }

            // Validação de cidade
            function validateCidade(cidade) {
                const cidadeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
                return cidadeRegex.test(cidade.trim());
            }

            // Validação de telefone angolano
            function validateTelefoneAngolano(telefone) {
                // Remove espaços, traços e outros caracteres não numéricos
                const numeroLimpo = telefone.replace(/\D/g, '');
                
                // Telefones angolanos começam com 9 e têm 9 dígitos
                const telefoneRegex = /^9[0-9]{8}$/;
                return telefoneRegex.test(numeroLimpo);
            }

            // Função para formatar telefone
            function formatTelefone(value) {
                const numeroLimpo = value.replace(/\D/g, '');
                if (numeroLimpo.length <= 3) {
                    return numeroLimpo;
                } else if (numeroLimpo.length <= 6) {
                    return numeroLimpo.replace(/(\d{3})(\d+)/, '$1-$2');
                } else {
                    return numeroLimpo.replace(/(\d{3})(\d{3})(\d+)/, '$1-$2-$3');
                }
            }

            // Função para mostrar erro
            function showError(input, errorElement, message) {
                input.parentElement.classList.add('error');
                input.parentElement.classList.remove('success');
                errorElement.textContent = message;
            }

            // Função para mostrar sucesso
            function showSuccess(input, errorElement) {
                input.parentElement.classList.add('success');
                input.parentElement.classList.remove('error');
                errorElement.textContent = '';
            }

            // Validação em tempo real para email
            inputs.email.addEventListener('blur', function() {
                const email = this.value.trim();
                if (!email) {
                    showError(this, errorElements.email, 'Email é obrigatório');
                } else if (!validateEmail(email)) {
                    showError(this, errorElements.email, 'Digite um email válido');
                } else {
                    showSuccess(this, errorElements.email);
                }
            });

            // Validação para nome completo
            inputs.nome.addEventListener('blur', function() {
                const nome = this.value.trim();
                if (!nome) {
                    showError(this, errorElements.nome, 'Nome completo é obrigatório');
                } else if (!validateNome(nome)) {
                    showError(this, errorElements.nome, 'Digite um nome e sobrenome válidos');
                } else {
                    showSuccess(this, errorElements.nome);
                }
            });

            // Validação para morada
            inputs.morada.addEventListener('blur', function() {
                const morada = this.value.trim();
                if (morada && !validateMorada(morada)) {
                    showError(this, errorElements.morada, 'Digite uma morada válida (mínimo 5 caracteres)');
                } else {
                    showSuccess(this, errorElements.morada);
                }
            });

            // Validação para cidade
            inputs.cidade.addEventListener('blur', function() {
                const cidade = this.value.trim();
                if (cidade && !validateCidade(cidade)) {
                    showError(this, errorElements.cidade, 'Digite uma cidade válida');
                } else {
                    showSuccess(this, errorElements.cidade);
                }
            });

            // Formatação e validação do telefone
            inputs.telefone.addEventListener('input', function() {
                const valor = this.value;
                this.value = formatTelefone(valor);
            });

            inputs.telefone.addEventListener('blur', function() {
                const telefone = this.value.trim();
                if (telefone && !validateTelefoneAngolano(telefone)) {
                    showError(this, errorElements.telefone, 'Digite um número angolano válido (9XXXXXXXX)');
                } else {
                    showSuccess(this, errorElements.telefone);
                }
            });

            // Validação geral no envio do formulário
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validar email
                const email = inputs.email.value.trim();
                if (!email || !validateEmail(email)) {
                    showError(inputs.email, errorElements.email, 'Digite um email válido');
                    isValid = false;
                }

                // Validar nome
                const nome = inputs.nome.value.trim();
                if (!nome || !validateNome(nome)) {
                    showError(inputs.nome, errorElements.nome, 'Digite um nome e sobrenome válidos');
                    isValid = false;
                }

                // Validar morada (opcional, mas se preenchida deve ser válida)
                const morada = inputs.morada.value.trim();
                if (morada && !validateMorada(morada)) {
                    showError(inputs.morada, errorElements.morada, 'Digite uma morada válida');
                    isValid = false;
                }

                // Validar cidade (opcional, mas se preenchida deve ser válida)
                const cidade = inputs.cidade.value.trim();
                if (cidade && !validateCidade(cidade)) {
                    showError(inputs.cidade, errorElements.cidade, 'Digite uma cidade válida');
                    isValid = false;
                }

                // Validar telefone (opcional, mas se preenchido deve ser válido)
                const telefone = inputs.telefone.value.trim();
                if (telefone && !validateTelefoneAngolano(telefone)) {
                    showError(inputs.telefone, errorElements.telefone, 'Digite um número angolano válido');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    // Focar no primeiro campo com erro
                    const firstError = form.querySelector('.formulario-grupo.error input, .formulario-grupo.error select');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });

            // Limpar erros quando o usuário começar a digitar
            Object.keys(inputs).forEach(key => {
                inputs[key].addEventListener('input', function() {
                    if (this.parentElement.classList.contains('error')) {
                        this.parentElement.classList.remove('error');
                        errorElements[key].textContent = '';
                    }
                });
            });
        });
    </script>
</body>