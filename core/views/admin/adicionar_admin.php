<?php use core\classes\Store; ?>

<style>
    /* CSS Responsivo e Personalizado */
    .conteudo-principal {
        padding: 1.5rem;
    }

    .cartao {
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .cartao:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .cartao-cabecalho {
        border-radius: 0.5rem 0.5rem 0 0;
        padding: 1rem 1.25rem;
    }

    .cartao-corpo {
        padding: 1.5rem;
    }

    .formulario-grupo {
        margin-bottom: 1.25rem;
    }

    .campo-flutuante {
        position: relative;
        margin-bottom: 0.5rem;
    }

    .texto-ajuda {
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    .botoes-acao {
        display: flex;
        gap: 0.5rem;
    }

    .alerta-erro {
        border-left: 4px solid #dc3545;
    }

    .icone-campo {
        margin-right: 0.5rem;
    }

    /* Estilos para validação de formulário - Adicionados do documento 1 */
    .error-message {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        min-height: 16px;
    }

    .campo-flutuante.error .form-control {
        border: 1px solid #d32f2f;
        background-color: #fff5f5;
    }

    .campo-flutuante.success .form-control {
        border: 1px solid #2e7d32;
        background-color: #f1f8e9;
    }

    .campo-flutuante .form-control {
        transition: border-color 0.3s ease, background-color 0.3s ease;
    }

    /* Responsividade */
    @media (max-width: 992px) {
        .botoes-acao {
            flex-direction: column;
            width: 100%;
        }
        
        .botao {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 768px) {
        .conteudo-principal {
            padding: 1rem;
        }
        
        .cartao-corpo {
            padding: 1rem;
        }
        
        .menu-lateral {
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 576px) {
        .cartao-cabecalho h4 {
            font-size: 1.25rem;
        }
    }
</style>

<div class="container-fluid py-4 conteudo-principal">
    <div class="row">
        <!-- Menu lateral -->
        <div class="col-md-2 menu-lateral">
            <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
        </div>
        
        <!-- Conteúdo principal -->
        <div class="col-md-10">
            <div class="card cartao">
                <div class="card-header bg-primary text-center text-white cartao-cabecalho">
                    <h4 class="mb-0"><i class="fas fa-user-plus icone-campo"></i>Adicionar Novo Administrador</h4>
                </div>
                <div class="card-body cartao-corpo">
                    
                    <!-- Mensagem de erro -->
                    <?php if(isset($_SESSION['erro'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show alerta-erro" role="alert">
                            <i class="fas fa-exclamation-triangle icone-campo"></i><?= $_SESSION['erro'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                            <?php unset($_SESSION['erro']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Formulário -->
                    <form action="?a=adicionar_admin_submit" method="post" class="formulario-validacao" id="formAdicionarAdmin" novalidate>
                        <div class="row formulario-grupo">
                            <div class="col-lg-6 mb-3 mb-lg-0">
                                <div class="form-floating campo-flutuante">
                                    <input type="email" name="text_email" class="form-control" id="email" placeholder="nome@exemplo.com" required>
                                    <label for="email"><i class="fas fa-envelope icone-campo"></i>Email</label>
                                   
                                </div>
                                <span class="error-message" id="emailError"></span>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-floating campo-flutuante">
                                    <input type="text" name="text_nome_admin" class="form-control" id="nome" placeholder="Nome completo" required>
                                    <label for="nome"><i class="fas fa-user icone-campo"></i>Nome completo</label>
                                    
                                </div>
                                <span class="error-message" id="nomeError"></span>
                            </div>
                        </div>
                        
                        <div class="row formulario-grupo">
                            <div class="col-lg-6 mb-3 mb-lg-0">
                                <div class="form-floating campo-flutuante">
                                    <input type="password" name="text_senha" class="form-control" id="senha" placeholder="Senha" required minlength="6">
                                    <label for="senha"><i class="fas fa-lock icone-campo"></i>Senha</label>
                                    <div class="invalid-feedback">
                                        A senha deve ter pelo menos 6 caracteres.
                                    </div>
                                </div>
                                <div class="form-text text-muted texto-ajuda">
                                    <i class="fas fa-info-circle icone-campo"></i>A senha deve ter pelo menos 6 caracteres.
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-floating campo-flutuante">
                                    <input type="password" name="text_repetir_senha" class="form-control" id="repetir_senha" placeholder="Repetir senha" required>
                                    <label for="repetir_senha"><i class="fas fa-lock icone-campo"></i>Repetir senha</label>
                                    <div class="invalid-feedback">
                                        As senhas devem ser iguais.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end botoes-acao mt-4">
                            <a href="?a=lista_admins" class="btn btn-secondary botao">
                                <i class="fas fa-times icone-campo"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary botao">
                                <i class="fas fa-user-plus icone-campo"></i>Adicionar administrador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script para validação de formulário personalizada
    document.addEventListener('DOMContentLoaded', function() {
        const formulario = document.getElementById('formAdicionarAdmin');
        const senha = document.getElementById('senha');
        const repetirSenha = document.getElementById('repetir_senha');
        
        // Inputs e elementos de erro para validação personalizada
        const inputs = {
            email: document.getElementById('email'),
            nome: document.getElementById('nome')
        };

        const errorElements = {
            email: document.getElementById('emailError'),
            nome: document.getElementById('nomeError')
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

        // Limpar erros quando o usuário começar a digitar
        Object.keys(inputs).forEach(key => {
            inputs[key].addEventListener('input', function() {
                if (this.parentElement.classList.contains('error')) {
                    this.parentElement.classList.remove('error');
                    errorElements[key].textContent = '';
                }
            });
        });
        
        // Verificar se as senhas coincidem
        repetirSenha.addEventListener('input', function() {
            if (senha.value !== repetirSenha.value) {
                repetirSenha.setCustomValidity('As senhas não coincidem');
            } else {
                repetirSenha.setCustomValidity('');
            }
        });
        
        // Validação do Bootstrap combinada com validação personalizada
        formulario.addEventListener('submit', function(event) {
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

            // Verificar validação padrão do Bootstrap
            if (!formulario.checkValidity() || (senha.value !== repetirSenha.value) || !isValid) {
                event.preventDefault();
                event.stopPropagation();
                
                // Focar no primeiro campo com erro
                const firstError = formulario.querySelector('.campo-flutuante.error .form-control');
                if (firstError) {
                    firstError.focus();
                }
            }
            
            formulario.classList.add('was-validated');
        });
        
        // Adaptações responsivas
        function ajustarLayout() {
            const larguraTela = window.innerWidth;
            const botoesAcao = document.querySelector('.botoes-acao');
            
            if (larguraTela < 768) {
                botoesAcao.classList.remove('justify-content-end');
                botoesAcao.classList.add('justify-content-center');
            } else {
                botoesAcao.classList.remove('justify-content-center');
                botoesAcao.classList.add('justify-content-end');
            }
        }
        
        // Executa quando a página carrega
        ajustarLayout();
        
        // Executa quando redimensiona a janela
        window.addEventListener('resize', ajustarLayout);
    });
</script>