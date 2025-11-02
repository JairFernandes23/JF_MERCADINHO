<div class="container-fluid">
    <div class="row mt-3">

     <!-- Menu lateral -->
        <div class="col-md-2 menu-lateral">
                <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
            </div>
        <div class="col offset-md-0">
            <div class="card p-4">
                <h4 class="mb-3">Adicionar Novo Produto</h4>
                
                <?php if(isset($_SESSION['erro'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['erro'] ?>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>

                <!-- Formulário para adicionar novo produto -->
                <form method="POST" action="?a=adicionar_produtos_submit" enctype="multipart/form-data" id="produtoForm" novalidate>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="text_categoria" class="form-label">Categoria:</label>
                            <input type="text" name="text_categoria" id="text_categoria" class="form-control" required>
                            <div class="invalid-feedback" id="categoria-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="text_nome_produto" class="form-label">Nome do Produto:</label>
                            <input type="text" name="text_nome_produto" id="text_nome_produto" class="form-control" required>
                            <div class="invalid-feedback" id="nome-error"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="text_descricao" class="form-label">Descrição:</label>
                        <textarea name="text_descricao" id="text_descricao" class="form-control" rows="3"></textarea>
                        <div class="invalid-feedback" id="descricao-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="text_imagem" class="form-label">Imagem do Produto:</label>
                        <div class="row">
                            <div class="col-md-8">
                                <input type="file" name="text_imagem" id="text_imagem" class="form-control" accept="image/*" onchange="previewImage(this)">
                                <small class="text-muted">Selecione uma imagem do seu computador (JPG, PNG, GIF, WebP - máx. 5MB)</small>
                                <div class="invalid-feedback" id="imagem-error"></div>
                            </div>
                            <div class="col-md-4">
                                <!-- Área para prévia da imagem - agora ao lado do input -->
                                <div id="imagePreviewContainer" class="image-preview-container" style="display: none;">
                                    <div class="image-preview-card">
                                        <img id="imagePreview" src="" alt="Prévia da imagem" class="preview-image">
                                        <div class="image-controls">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeImage()" title="Remover imagem">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block text-center mt-1">Prévia</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="text_preco" class="form-label">Preço:</label>
                            <input type="text" name="text_preco" id="text_preco" class="form-control">
                            <div class="invalid-feedback" id="preco-error"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="text_stock" class="form-label">Stock:</label>
                            <input type="number" name="text_stock" id="text_stock" class="form-control" value="0" min="0">
                            <div class="invalid-feedback" id="stock-error"></div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="text_visivel" id="text_visivel" value="1" checked>
                                <label class="form-check-label" for="text_visivel">Produto Visível</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="text_destaque" id="text_destaque" value="1">
                                <label class="form-check-label" for="text_destaque">Produto em Destaque</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 text-center">
                        <a href="?a=perfil_produtos" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fas fa-save me-2"></i>Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos para a prévia da imagem */
    .image-preview-container {
        position: relative;
        max-width: 120px;
        margin: 0 auto;
    }

    .image-preview-card {
        position: relative;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    .image-preview-card:hover {
        border-color: #007bff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.15);
    }

    .preview-image {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .preview-image:hover {
        transform: scale(1.05);
    }

    .image-controls {
        position: absolute;
        top: 5px;
        right: 5px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-preview-card:hover .image-controls {
        opacity: 1;
    }

    .image-controls .btn {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 24px;
        height: 24px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        backdrop-filter: blur(5px);
    }

    .image-controls .btn:hover {
        background: rgba(220, 53, 69, 0.9);
        color: white;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .image-preview-container {
            margin-top: 10px;
            max-width: 100px;
        }
        
        .preview-image {
            height: 100px;
        }
        
        .image-controls {
            opacity: 1; /* Sempre visível em dispositivos móveis */
        }
    }

    /* Animação suave para mostrar/ocultar */
    .image-preview-container {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }

    /* Estilos para validação */
    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-control.is-valid {
        border-color: #198754;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .valid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #198754;
    }
</style>

<script>
    // Variáveis de controle
    let isFormValidated = false;

    // Função para validar categoria
    function validateCategoria() {
        const campo = document.getElementById('text_categoria');
        const erro = document.getElementById('categoria-error');
        const valor = campo.value.trim();

        if (valor === '') {
            showError(campo, erro, 'A categoria é obrigatória.');
            return false;
        } else if (valor.length < 2) {
            showError(campo, erro, 'A categoria deve ter pelo menos 2 caracteres.');
            return false;
        } else if (valor.length > 50) {
            showError(campo, erro, 'A categoria não pode ter mais de 50 caracteres.');
            return false;
        } else if (!/^[a-zA-ZÀ-ÿ0-9\s-]+$/.test(valor)) {
            showError(campo, erro, 'A categoria contém caracteres inválidos.');
            return false;
        } else {
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para validar nome do produto
    function validateNomeProduto() {
        const campo = document.getElementById('text_nome_produto');
        const erro = document.getElementById('nome-error');
        const valor = campo.value.trim();

        if (valor === '') {
            showError(campo, erro, 'O nome do produto é obrigatório.');
            return false;
        } else if (valor.length < 3) {
            showError(campo, erro, 'O nome do produto deve ter pelo menos 3 caracteres.');
            return false;
        } else if (valor.length > 100) {
            showError(campo, erro, 'O nome do produto não pode ter mais de 100 caracteres.');
            return false;
        } else {
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para validar descrição
    function validateDescricao() {
        const campo = document.getElementById('text_descricao');
        const erro = document.getElementById('descricao-error');
        const valor = campo.value.trim();

        if (valor.length > 500) {
            showError(campo, erro, 'A descrição não pode ter mais de 500 caracteres.');
            return false;
        } else {
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para validar preço
    function validatePreco() {
        const campo = document.getElementById('text_preco');
        const erro = document.getElementById('preco-error');
        const valor = campo.value.trim();

        if (valor === '') {
            showError(campo, erro, 'O preço é obrigatório.');
            return false;
        }

        // Remover espaços e substituir vírgula por ponto
        const precoLimpo = valor.replace(/\s/g, '').replace(',', '.');
        const precoNumerico = parseFloat(precoLimpo);

        if (isNaN(precoNumerico)) {
            showError(campo, erro, 'O preço deve ser um número válido.');
            return false;
        } else if (precoNumerico < 0) {
            showError(campo, erro, 'O preço não pode ser negativo.');
            return false;
        } else if (precoNumerico > 999999.99) {
            showError(campo, erro, 'O preço não pode ser superior a 999.999,99.');
            return false;
        } else {
            // Formatar o preço no campo
            campo.value = precoNumerico.toFixed(2).replace('.', ',');
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para validar stock
    function validateStock() {
        const campo = document.getElementById('text_stock');
        const erro = document.getElementById('stock-error');
        const valor = parseInt(campo.value);

        if (isNaN(valor) || valor < 0) {
            showError(campo, erro, 'O stock deve ser um número maior ou igual a 0.');
            return false;
        } else if (valor > 999999) {
            showError(campo, erro, 'O stock não pode ser superior a 999.999.');
            return false;
        } else {
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para validar imagem
    function validateImagem() {
        const campo = document.getElementById('text_imagem');
        const erro = document.getElementById('imagem-error');
        const file = campo.files[0];

        if (file) {
            // Verificar tipo de arquivo
            const tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!tiposPermitidos.includes(file.type)) {
                showError(campo, erro, 'Formato de imagem inválido. Use JPG, PNG, GIF ou WebP.');
                return false;
            }

            // Verificar tamanho (5MB)
            if (file.size > 5 * 1024 * 1024) {
                showError(campo, erro, 'A imagem é muito grande. Tamanho máximo: 5MB.');
                return false;
            }

            showSuccess(campo, erro);
            return true;
        } else {
            // Imagem não é obrigatória
            showSuccess(campo, erro);
            return true;
        }
    }

    // Função para mostrar erro
    function showError(campo, errorDiv, mensagem) {
        campo.classList.remove('is-valid');
        campo.classList.add('is-invalid');
        errorDiv.textContent = mensagem;
        errorDiv.style.display = 'block';
    }

    // Função para mostrar sucesso
    function showSuccess(campo, errorDiv) {
        campo.classList.remove('is-invalid');
        campo.classList.add('is-valid');
        errorDiv.textContent = '';
        errorDiv.style.display = 'none';
    }

    // Função para validar todo o formulário
    function validateForm() {
        const categoriaValid = validateCategoria();
        const nomeValid = validateNomeProduto();
        const descricaoValid = validateDescricao();
        const precoValid = validatePreco();
        const stockValid = validateStock();
        const imagemValid = validateImagem();

        return categoriaValid && nomeValid && descricaoValid && precoValid && stockValid && imagemValid;
    }

    // Função para preview da imagem (atualizada com validação)
    function previewImage(input) {
        const file = input.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        
        if (file) {
            // Validar imagem
            if (!validateImagem()) {
                input.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
                
                // Adicionar informações do arquivo
                const fileInfo = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                preview.setAttribute('title', fileInfo);
            };
            
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
            validateImagem(); // Validar mesmo sem arquivo
        }
    }

    function removeImage() {
        const input = document.getElementById('text_imagem');
        const previewContainer = document.getElementById('imagePreviewContainer');
        
        // Animação suave para esconder
        previewContainer.style.animation = 'fadeOut 0.3s ease-in-out';
        
        setTimeout(() => {
            input.value = '';
            previewContainer.style.display = 'none';
            previewContainer.style.animation = '';
            validateImagem(); // Revalidar após remoção
        }, 300);
    }

    // Event listeners para validação em tempo real
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('produtoForm');
        
        // Validação em tempo real
        document.getElementById('text_categoria').addEventListener('blur', validateCategoria);
        document.getElementById('text_categoria').addEventListener('input', function() {
            if (isFormValidated) validateCategoria();
        });

        document.getElementById('text_nome_produto').addEventListener('blur', validateNomeProduto);
        document.getElementById('text_nome_produto').addEventListener('input', function() {
            if (isFormValidated) validateNomeProduto();
        });

        document.getElementById('text_descricao').addEventListener('blur', validateDescricao);
        document.getElementById('text_descricao').addEventListener('input', function() {
            if (isFormValidated) validateDescricao();
        });

        document.getElementById('text_preco').addEventListener('blur', validatePreco);
        document.getElementById('text_preco').addEventListener('input', function() {
            if (isFormValidated) validatePreco();
        });

        document.getElementById('text_stock').addEventListener('blur', validateStock);
        document.getElementById('text_stock').addEventListener('input', function() {
            if (isFormValidated) validateStock();
        });

        document.getElementById('text_imagem').addEventListener('change', validateImagem);

        // Formatação automática do preço
        document.getElementById('text_preco').addEventListener('input', function() {
            let valor = this.value.replace(/[^\d,.-]/g, '');
            this.value = valor;
        });

        // Validação no submit
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            isFormValidated = true;

            if (validateForm()) {
                // Desabilitar botão para evitar duplo submit
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';
                
                // Submeter formulário
                form.submit();
            } else {
                // Scroll para o primeiro campo com erro
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });

        // Limpar validação ao resetar
        form.addEventListener('reset', function() {
            isFormValidated = false;
            const campos = form.querySelectorAll('.form-control');
            campos.forEach(campo => {
                campo.classList.remove('is-invalid', 'is-valid');
            });
            
            const erros = form.querySelectorAll('.invalid-feedback');
            erros.forEach(erro => {
                erro.textContent = '';
                erro.style.display = 'none';
            });
        });
    });
</script>