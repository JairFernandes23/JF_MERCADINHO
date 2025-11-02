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
        margin: 2rem 0;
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
    
    /* Estilos para validação de formulário */
    .error-message {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        min-height: 16px;
    }

    .formulario-grupo.error .input-formulario {
        border: 1px solid #d32f2f;
        background-color: #fff5f5;
    }

    .formulario-grupo.success .input-formulario {
        border: 1px solid #2e7d32;
        background-color: #f1f8e9;
    }

    .formulario-grupo .input-formulario {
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
                        <li class="breadcrumb-item"><a href="?a=lista_admins">Administradores</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Editar Administrador</li>
                    </ol>
                </nav>

                <!-- Cabeçalho da Página -->
                <div class="cartao cartao-cabecalho mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="titulo-cabecalho mb-0">
                                <i class="fas fa-user-edit me-2"></i>Editar Administrador
                            </h4>
                            <p class="text-muted mb-0">Atualize as informações do administrador</p>
                        </div>
                        <div>
                            <a href="?a=lista_admins" class="btn btn-outline-secondary">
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
                        <!-- Formulário -->
                        <form method="POST" action="?a=editar_admin_submit" id="formEditarAdmin">
                            
                            <!-- CAMPO HIDDEN COM ID DO ADMIN - CORREÇÃO PRINCIPAL -->
                            <input type="hidden" name="id_admin" value="<?= Store::aesDesencriptar($_GET['id']) ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="nome_admin" class="form-label label-formulario">
                                            <i class="fas fa-user icone-campo"></i>Nome Completo
                                        </label>
                                        <input type="text" 
                                               class="form-control input-formulario" 
                                               id="nome_admin"
                                               maxlength="50" 
                                               name="text_nome_admin"
                                               value="<?= htmlspecialchars($dados_admin->nome_admin) ?>" 
                                               required>
                                        <span class="error-message" id="nomeError"></span>
                                        <div class="texto-ajuda">Nome completo do administrador</div>
                                    </div>
                                </div>
                                
                                <!-- Seção da Nome do Adminstrador -->
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="usuario" class="form-label label-formulario">
                                            <i class="fas fa-envelope icone-campo"></i>Email / Usuário
                                        </label>
                                        <input type="email" 
                                               class="form-control input-formulario" 
                                               id="usuario"
                                               maxlength="50"
                                               name="text_email"
                                               value="<?= htmlspecialchars($dados_admin->usuario) ?>" 
                                               required>
                                        <span class="error-message" id="emailError"></span>
                                        <div class="texto-ajuda">Email usado para login no sistema</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Seção de Senha (Opcional) -->
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mb-3">
                                        <i class="fas fa-key icone-campo"></i>Alterar Senha (Opcional)
                                    </h6>
                                    <div class="alert alert-info alerta">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Deixe os campos de senha em branco se não desejar alterá-la.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Seção de Nova senha -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="nova_senha" class="form-label label-formulario">
                                            <i class="fas fa-lock icone-campo"></i>Nova Senha
                                        </label>
                                        <input type="password" 
                                               class="form-control input-formulario" 
                                               id="nova_senha"
                                               maxlength="10" 
                                               name="text_nova_senha" 
                                               placeholder="Digite a nova senha">
                                        <span class="error-message" id="novaSenhaError"></span>
                                        <div class="texto-ajuda">Mínimo de 6 caracteres</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="formulario-grupo">
                                        <label for="confirmar_senha" class="form-label label-formulario">
                                            <i class="fas fa-lock icone-campo"></i>Confirmar Nova Senha
                                        </label>
                                        <input type="password" 
                                               class="form-control input-formulario" 
                                               id="confirmar_senha"
                                               maxlength="10" 
                                               name="text_repetir_nova_senha" 
                                               placeholder="Confirme a nova senha">
                                        <span class="error-message" id="confirmarSenhaError"></span>
                                        <div class="texto-ajuda">Repita a senha para confirmação</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="separador"></div>
                            
                            <!-- Botões de Ação -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <a href="?a=lista_admins" class="btn botao-secundario">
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
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formEditarAdmin');
        const inputs = {
            email: document.getElementById('usuario'),
            nome: document.getElementById('nome_admin'),
            novaSenha: document.getElementById('nova_senha'),
            confirmarSenha: document.getElementById('confirmar_senha')
        };

        const errorElements = {
            email: document.getElementById('emailError'),
            nome: document.getElementById('nomeError'),
            novaSenha: document.getElementById('novaSenhaError'),
            confirmarSenha: document.getElementById('confirmarSenhaError')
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

        // Validação de senha
        function validatePassword(password) {
            return password.length >= 6;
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

        // Validação para nova senha (opcional)
        inputs.novaSenha.addEventListener('input', function() {
            const password = this.value;
            if (password && !validatePassword(password)) {
                showError(this, errorElements.novaSenha, 'Senha deve ter pelo menos 6 caracteres');
            } else if (password) {
                showSuccess(this, errorElements.novaSenha);
            } else {
                // Limpar validação se campo estiver vazio
                this.parentElement.classList.remove('error', 'success');
                errorElements.novaSenha.textContent = '';
            }
            
            // Revalida a confirmação da senha se já foi preenchida
            if (inputs.confirmarSenha.value) {
                inputs.confirmarSenha.dispatchEvent(new Event('blur'));
            }
        });

        // Validação para confirmação de senha
        inputs.confirmarSenha.addEventListener('blur', function() {
            const confirmarSenha = this.value;
            const novaSenha = inputs.novaSenha.value;
            
            if (novaSenha && !confirmarSenha) {
                showError(this, errorElements.confirmarSenha, 'Confirme sua senha');
            } else if (novaSenha && novaSenha !== confirmarSenha) {
                showError(this, errorElements.confirmarSenha, 'As senhas não coincidem');
            } else if (confirmarSenha) {
                showSuccess(this, errorElements.confirmarSenha);
            } else {
                // Limpar validação se ambos os campos estiverem vazios
                this.parentElement.classList.remove('error', 'success');
                errorElements.confirmarSenha.textContent = '';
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

            // Validar senhas (apenas se foram preenchidas)
            const novaSenha = inputs.novaSenha.value;
            const confirmarSenha = inputs.confirmarSenha.value;
            
            if (novaSenha || confirmarSenha) {
                if (!novaSenha) {
                    showError(inputs.novaSenha, errorElements.novaSenha, 'Digite a nova senha');
                    isValid = false;
                } else if (!validatePassword(novaSenha)) {
                    showError(inputs.novaSenha, errorElements.novaSenha, 'Senha deve ter pelo menos 6 caracteres');
                    isValid = false;
                }
                
                if (!confirmarSenha) {
                    showError(inputs.confirmarSenha, errorElements.confirmarSenha, 'Confirme sua senha');
                    isValid = false;
                } else if (novaSenha !== confirmarSenha) {
                    showError(inputs.confirmarSenha, errorElements.confirmarSenha, 'As senhas não coincidem');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
                // Focar no primeiro campo com erro
                const firstError = form.querySelector('.formulario-grupo.error .input-formulario');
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