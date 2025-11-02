<div class="admin-container">
    <div class="admin-layout">
        <div class="sidebar">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>
        
        <div class="main-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="?a=admin_dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="?a=perfil_produtos">Produtos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar produto</li>
                </ol>
            </nav>
            <div class="edit-card">
                <div class="edit-card__header">
                    <h4 class="edit-card__title">Editar Produto</h4>
                </div>
                <div class="edit-card__body">
                    <form action="?a=editar_produtos_submit" method="post" enctype="multipart/form-data" class="product-form">
                        <!-- Campo oculto para o ID do produto -->
                        <input type="hidden" name="id_produto" value="<?= $produto->id_produto ?>">
                        
                        <div class="product-form__row">
                            <div class="product-form__group">
                                <label for="text_nome_produto" class="product-form__label">Nome do produto:</label>
                                <input type="text" maxlength="50" id="text_nome_produto" name="text_nome_produto" class="product-form__input" value="<?= htmlspecialchars($produto->nome_produto ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            
                            <div class="product-form__group">
                                <label for="text_categoria" class="product-form__label">Categoria:</label>
                                <input type="text" maxlength="50" id="text_categoria" name="text_categoria" class="product-form__input" value="<?= htmlspecialchars($produto->categoria ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        
                        <div class="product-form__row">
                            <div class="product-form__group">
                                <label for="text_preco" class="product-form__label">Preço:</label>
                                <div class="product-form__input-group">
                                    <span class="product-form__currency">Akz</span>
                                    <input type="text" maxlength="50" id="text_preco" name="text_preco" class="product-form__input" value="<?= htmlspecialchars($produto->preco ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                            
                            <div class="product-form__group">
                                <label for="text_stock" class="product-form__label">Stock:</label>
                                <input type="number" min="0" max="999" id="text_stock" name="text_stock" class="product-form__input" value="<?= htmlspecialchars($produto->stock ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            
                            <div class="product-form__group">
                                <label for="text_visivel" class="product-form__label">Visível:</label>
                                <select id="text_visivel" name="text_visivel" class="product-form__select">
                                    <option value="1" <?= ($produto->visivel ?? 0) == 1 ? 'selected' : '' ?>>Sim</option>
                                    <option value="0" <?= ($produto->visivel ?? 0) == 0 ? 'selected' : '' ?>>Não</option>
                                </select>
                            </div>
                        </div>

                        <!-- Nova seção para imagem do produto -->
                        <div class="product-form__group product-form__group--full">
                            <label for="text_imagem" class="product-form__label">Imagem do Produto:</label>
                            <div class="image-section">
                                <div class="image-section__upload">
                                    <input type="file" name="text_imagem_upload" id="text_imagem_upload" class="product-form__file-input" accept="image/*" onchange="previewImage(this)">
                                    <label for="text_imagem_upload" class="product-form__file-label">
                                        <i class="fas fa-upload"></i>
                                        <span>Escolher nova imagem</span>
                                    </label>
                                    <small class="product-form__helper">Selecione uma imagem do seu computador (JPG, PNG, GIF, WebP - máx. 5MB)</small>
                                    
                                    <!-- Campo hidden para manter a URL da imagem atual -->
                                    <input type="hidden" name="text_imagem_atual" value="<?= htmlspecialchars($produto->imagem ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    
                                    <!-- Campo opcional para URL manual -->
                                    <div class="url-input-group" style="margin-top: 15px;">
                                        <label for="text_imagem_url" class="product-form__label">Ou insira URL da imagem:</label>
                                        <input type="text" maxlength="250" id="text_imagem_url" name="text_imagem_url" class="product-form__input" placeholder="https://exemplo.com/imagem.jpg">
                                    </div>
                                </div>
                                
                                <div class="image-section__preview">
                                    <!-- Prévia da imagem atual -->
                                    <?php 
                                    // Lógica para determinar o caminho correto da imagem
                                    $imagemAtual = '';
                                    $temImagem = false;
                                    
                                    if (!empty($produto->imagem)) {
                                        // Se a imagem já contém um caminho completo (começando com http ou ../assets)
                                        if (strpos($produto->imagem, 'http') === 0 || strpos($produto->imagem, '../assets') === 0 || strpos($produto->imagem, 'assets/') === 0) {
                                            $imagemAtual = $produto->imagem;
                                        } else {
                                            // Se é apenas o nome do arquivo, adicionar o caminho
                                            $imagemAtual = '../assets/images/produtos/' . $produto->imagem;
                                        }
                                        $temImagem = true;
                                    }
                                    ?>
                                    
                                    <div id="currentImageContainer" class="image-preview-container" <?= !$temImagem ? 'style="display: none;"' : '' ?>>
                                        <div class="image-preview-card">
                                            <img id="currentImage" 
                                                 src="<?= $temImagem ? htmlspecialchars($imagemAtual, ENT_QUOTES, 'UTF-8') : '' ?>" 
                                                 alt="Imagem atual do produto" 
                                                 class="preview-image"
                                                 onerror="this.src='../assets/images/produtos/default.jpg'; this.onerror=null;"
                                                 <?= !$temImagem ? 'style="display: none;"' : '' ?>>
                                            <div class="image-info">
                                                <span class="image-label">Imagem Atual</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Prévia da nova imagem -->
                                    <div id="imagePreviewContainer" class="image-preview-container" style="display: none;">
                                        <div class="image-preview-card">
                                            <img id="imagePreview" src="" alt="Prévia da nova imagem" class="preview-image">
                                            <div class="image-controls">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeNewImage()" title="Remover nova imagem">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="image-info">
                                                <span class="image-label">Nova Imagem</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-form__actions">
                            <a href="?a=perfil_produtos" class="product-form__btn product-form__btn--secondary">Cancelar</a>
                            <button type="submit" class="product-form__btn product-form__btn--primary">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Base styling */
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }

    /* Admin layout */
    .admin-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
    }

    .admin-layout {
        display: flex;
        min-height: 100vh;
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
        color: #4361ee;
        text-decoration: none;
    }
    
    .breadcrumb-custom .breadcrumb-item a:hover {
        text-decoration: underline;
    }

    /* Main content area */
    .main-content {
        flex: 1;
        padding: 20px;
        margin-left: 250px;
        transition: all 0.3s ease;
    }

    /* Card styling */
    .edit-card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .edit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .edit-card__header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        background-color: #f8f9fa;
        border-radius: 12px 12px 0 0;
    }

    .edit-card__title {
        margin: 0;
        font-size: 1.5rem;
        color: #1e3a8a;
        font-weight: 600;
    }

    .edit-card__body {
        padding: 24px;
    }

    /* Form styling */
    .product-form {
        width: 100%;
    }

    .product-form__row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
    }

    .product-form__group {
        flex: 1;
        min-width: 200px;
        margin-bottom: 16px;
    }

    .product-form__group--full {
        flex-basis: 100%;
    }

    .product-form__label {
        display: block;
        font-weight: 500;
        color: #4b5563;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .product-form__input,
    .product-form__select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .product-form__input:focus,
    .product-form__select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
    }

    .product-form__input-group {
        display: flex;
        align-items: center;
    }

    .product-form__currency {
        background-color: #f3f4f6;
        border: 1px solid #d1d5db;
        border-right: none;
        padding: 10px 12px;
        border-radius: 8px 0 0 8px;
        color: #4b5563;
    }

    .product-form__input-group .product-form__input {
        border-radius: 0 8px 8px 0;
    }

    .product-form__helper {
        display: block;
        color: #6b7280;
        font-size: 0.8rem;
        margin-top: 4px;
    }

    /* Image section styling */
    .image-section {
        display: flex;
        gap: 30px;
        align-items: flex-start;
    }

    .image-section__upload {
        flex: 1;
        min-width: 300px;
    }

    .image-section__preview {
        flex: 0 0 300px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    /* File input styling */
    .product-form__file-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .product-form__file-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background-color: #f8f9fa;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        color: #4b5563;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .product-form__file-label:hover {
        background-color: #e5e7eb;
        border-color: #3b82f6;
        color: #3b82f6;
    }

    .product-form__file-label i {
        font-size: 1.1rem;
    }

    /* Image preview styling */
    .image-preview-container {
        position: relative;
        width: 140px;
        margin-bottom: 10px;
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
        height: 140px;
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
        border-radius: 4px;
    }

    .image-controls .btn:hover {
        background: rgba(220, 53, 69, 0.9);
        color: white;
    }

    .image-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        text-align: center;
    }

    .image-label {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .product-form__actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .product-form__btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .product-form__btn--primary {
        background-color: #2563eb;
        color: white;
        border: none;
    }

    .product-form__btn--primary:hover {
        background-color: #1d4ed8;
        transform: translateY(-1px);
    }

    .product-form__btn--secondary {
        background-color: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .product-form__btn--secondary:hover {
        background-color: #e5e7eb;
    }

    /* Required field styling */
    .product-form__input:required {
        border-left: 3px solid #2563eb;
    }

    /* Animations */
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

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .sidebar {
            width: 200px;
        }
        
        .main-content {
            margin-left: 200px;
        }

        .image-section {
            flex-direction: column;
            gap: 20px;
        }

        .image-section__preview {
            flex: none;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .admin-layout {
            flex-direction: column;
        }
        
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            padding: 15px;
        }
        
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
        
        .product-form__row {
            flex-direction: column;
            gap: 10px;
        }

        .image-section {
            flex-direction: column;
            gap: 15px;
        }

        .image-section__preview {
            flex: none;
            justify-content: center;
        }

        .image-preview-container {
            width: 120px;
        }

        .preview-image {
            height: 120px;
        }

        .image-controls {
            opacity: 1; /* Always visible on mobile */
        }
        
        .product-form__actions {
            flex-direction: column-reverse;
            width: 100%;
        }
        
        .product-form__btn {
            width: 100%;
        }
    }

    /* Button click effect */
    .product-form__btn--primary:active {
        transform: scale(0.98);
    }

    /* Improved form validation styling */
    .product-form__input:invalid:not(:placeholder-shown) {
        border-color: #ef4444;
    }

    .product-form__input:valid:not(:placeholder-shown) {
        border-color: #10b981;
    }

    /* Loading state for image */
    .preview-image[src=""] {
        background: #f8f9fa url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>') center/24px no-repeat;
    }
</style>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        
        if (file) {
            // Verificar se é uma imagem
            if (file.type.match('image.*')) {
                // Verificar tamanho do arquivo (5MB = 5 * 1024 * 1024 bytes)
                if (file.size > 5 * 1024 * 1024) {
                    alert('O arquivo é muito grande. Por favor, selecione uma imagem com menos de 5MB.');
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

                    // Limpar campo URL se houver nova imagem
                    document.getElementById('text_imagem_url').value = '';
                };
                
                reader.readAsDataURL(file);
            } else {
                alert('Por favor, selecione apenas arquivos de imagem (JPG, PNG, GIF, WebP).');
                input.value = '';
                previewContainer.style.display = 'none';
            }
        } else {
            previewContainer.style.display = 'none';
        }
    }

    function removeNewImage() {
        const input = document.getElementById('text_imagem_upload');
        const previewContainer = document.getElementById('imagePreviewContainer');
        
        // Animação suave para esconder
        previewContainer.style.animation = 'fadeOut 0.3s ease-in-out';
        
        setTimeout(() => {
            input.value = '';
            previewContainer.style.display = 'none';
            previewContainer.style.animation = '';
        }, 300);
    }

    // Função para lidar com URL de imagem
    document.getElementById('text_imagem_url').addEventListener('input', function() {
        const url = this.value.trim();
        if (url) {
            // Se há URL, limpar upload de arquivo
            document.getElementById('text_imagem_upload').value = '';
            document.getElementById('imagePreviewContainer').style.display = 'none';
        }
    });

    // Limpar URL quando selecionar arquivo
    document.getElementById('text_imagem_upload').addEventListener('change', function() {
        if (this.files.length > 0) {
            document.getElementById('text_imagem_url').value = '';
        }
    });

    // Função para verificar se a imagem carregou corretamente
    document.addEventListener('DOMContentLoaded', function() {
        const currentImage = document.getElementById('currentImage');
        if (currentImage && currentImage.src) {
            currentImage.addEventListener('load', function() {
                // Imagem carregou com sucesso
                this.style.display = 'block';
                this.closest('.image-preview-container').style.display = 'block';
            });
            
            currentImage.addEventListener('error', function() {
                // Se a imagem falhar ao carregar, tentar com o caminho alternativo
                if (this.src.indexOf('../assets/images/produtos/') === -1) {
                    this.src = '../assets/images/produtos/' + this.src.split('/').pop();
                } else if (this.src.indexOf('default.jpg') === -1) {
                    this.src = '../assets/images/produtos/default.jpg';
                } else {
                    // Se mesmo a imagem padrão falhar, esconder o container
                    this.style.display = 'none';
                    this.closest('.image-preview-container').style.display = 'none';
                }
            });
        }
    });
</script>