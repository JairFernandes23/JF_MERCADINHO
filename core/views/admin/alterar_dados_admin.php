<style>
    /* Estilos para validação de formulário */
    .error-message {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        min-height: 16px;
    }

    .form-group.error .form-control {
        border: 1px solid #d32f2f;
        background-color: #fff5f5;
    }

    .form-group.success .form-control {
        border: 1px solid #2e7d32;
        background-color: #f1f8e9;
    }

    .form-group .form-control {
        transition: border-color 0.3s ease, background-color 0.3s ease;
    }
</style>

<div class="container-fluid">
    <div class="row mt-3">
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>
        
        <div class="col-md-9 mt-5">
            <div class="col-md-6 mt-5 offset-md-3 col-sm-8 offset-sm-2 col-10 offset-1">
                
                <form action="?a=alterar_dados_admin_submit" method="post" id="formAlterarDados">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" 
                               maxlength="50" 
                               name="text_email" 
                               id="usuario"
                               class="form-control" 
                               required 
                               value="<?= $dados_admin->usuario ?>">
                        <span class="error-message" id="emailError"></span>
                    </div>
                    
                    <div class="form-group my-4">
                        <label>Nome Administrador:</label>
                        <input type="text" 
                               maxlength="50" 
                               name="text_nome_admin" 
                               id="nome_admin"
                               class="form-control" 
                               required 
                               value="<?= $dados_admin->nome_admin ?>">
                        <span class="error-message" id="nomeError"></span>
                    </div>
                    
                    <div class="text-center my-4">
                        <a href="?a=perfil_admin" class="btn btn-primary btn-100">Cancelar</a>
                        <input type="submit" value="Salvar" class="btn btn-success btn-100">
                    </div>
                </form>
                
                <?php if(isset($_SESSION['erro'])):?>
                    <div class="alert alert-danger text-center p-2">
                        <?= $_SESSION['erro'] ?>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formAlterarDados');
        const inputs = {
            email: document.getElementById('usuario'),
            nome: document.getElementById('nome_admin')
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

            if (!isValid) {
                e.preventDefault();
                // Focar no primeiro campo com erro
                const firstError = form.querySelector('.form-group.error .form-control');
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