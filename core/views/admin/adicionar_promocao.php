<?php use core\classes\Store; ?>

<div class="container-fluid">
    <div class="row mt-4">
        <!-- MENU LATERAL -->
        <div class="col-md-2">
            <?php include(__DIR__ . '/layouts/admin_menu.php')?>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="col-md-10">
            
            <!-- MENSAGENS DE ALERTAS -->
            <?php if(isset($_SESSION['erro'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['erro'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <?php unset($_SESSION['erro']) ?>
                </div>
            <?php endif; ?>

            <!-- CABEÇALHO -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Nova Promoção</h4>
                <a href="?a=lista_promocoes" class="btn btn-secondary">Voltar</a>
            </div>

            <!-- FORMULÁRIO -->
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="?a=adicionar_promocao_submit" id="formPromocao">
                        
                        <!-- Seleção de Produto com Imagens -->
                        <div class="mb-3">
                            <label for="id_produto" class="form-label">Produto *</label>
                            <select class="form-select" name="id_produto" id="id_produto" required>
                                <option value="">Selecione um produto...</option>
                                <?php foreach($produtos as $produto): ?>
                                    <option value="<?= $produto->id_produto ?>" 
                                            data-preco="<?= $produto->preco ?>"
                                            data-imagem="<?= BASE_URL ?>assets/images/produtos/<?= $produto->imagem ?? 'assets/images/no-image.png' ?>"
                                            data-nome="<?= $produto->nome_produto ?>">
                                        <?= $produto->nome_produto ?> - <?= number_format($produto->preco, 2, ',', '.') ?> Akz
                                        <?php if($produto->stock <= 0): ?> (Sem estoque)<?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Preview do Produto Selecionado -->
                        <div id="produtoPreview" class="mb-3" style="display: none;">
                            <div class="card bg-light">
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <img id="produtoImagem" src="" alt="" style="width: 95px; height: 95px; object-fit: cover; border-radius: 5px;">
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-1" id="produtoNome"></h6>
                                            <p class="mb-0 text-muted">Preço: <strong id="produtoPreco"></strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Desconto -->
                        <div class="mb-3">
                            <label for="desconto_percentual" class="form-label">Desconto (%) *</label>
                            <input type="number" 
                                   class="form-control" 
                                   name="desconto_percentual" 
                                   id="desconto_percentual" 
                                   min="1" 
                                   max="100" 
                                   step="0.01"
                                   placeholder="Ex: 15.50"
                                   required>
                        </div>

                        <!-- Prévia da Promoção -->
                        <div id="previa" class="mb-3" style="display: none;">
                            <div class="alert alert-info mb-0">
                                <strong>Prévia da Promoção:</strong>
                                <div class="row mt-2">
                                    <div class="col-4">
                                        <small class="text-muted">Original</small><br>
                                        <strong id="preco_original">0,00 Akz</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Desconto</small><br>
                                        <strong class="text-danger" id="valor_desconto">0,00 Akz</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Final</small><br>
                                        <strong class="text-success" id="preco_final">0,00 Akz</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Datas Lado a Lado -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="data_inicio" class="form-label">Data de Início *</label>
                                <input type="date" 
                                       class="form-control" 
                                       name="data_inicio" 
                                       id="data_inicio" 
                                       min="<?= date('Y-m-d') ?>"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="data_fim" class="form-label">Data de Fim *</label>
                                <input type="date" 
                                       class="form-control" 
                                       name="data_fim" 
                                       id="data_fim" 
                                       min="<?= date('Y-m-d') ?>"
                                       required>
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?a=lista_promocoes" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-danger">Criar Promoção</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: 1px solid #ddd;
        border-radius: 8px;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
    
    .gap-2 {
        gap: 0.5rem !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const produtoSelect = document.getElementById('id_produto');
    const descontoInput = document.getElementById('desconto_percentual');
    const dataInicioInput = document.getElementById('data_inicio');
    const dataFimInput = document.getElementById('data_fim');
    const previa = document.getElementById('previa');
    const produtoPreview = document.getElementById('produtoPreview');
    
    // Atualizar data mínima de fim
    dataInicioInput.addEventListener('change', function() {
        dataFimInput.min = this.value;
        if(dataFimInput.value && dataFimInput.value < this.value) {
            dataFimInput.value = this.value;
        }
    });
    
    // Mostrar preview do produto
    produtoSelect.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if(this.value) {
            document.getElementById('produtoImagem').src = option.dataset.imagem;
            document.getElementById('produtoNome').textContent = option.dataset.nome;
            document.getElementById('produtoPreco').textContent = 
                parseFloat(option.dataset.preco).toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
            produtoPreview.style.display = 'block';
        } else {
            produtoPreview.style.display = 'none';
        }
        atualizarPrevia();
    });
    
    // Atualizar prévia da promoção
    function atualizarPrevia() {
        const option = produtoSelect.options[produtoSelect.selectedIndex];
        const preco = parseFloat(option.dataset.preco || 0);
        const desconto = parseFloat(descontoInput.value || 0);
        
        if(preco > 0 && desconto > 0) {
            const valorDesconto = (preco * desconto) / 100;
            const precoFinal = preco - valorDesconto;
            
            document.getElementById('preco_original').textContent = 
                preco.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
            document.getElementById('valor_desconto').textContent = 
                valorDesconto.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
            document.getElementById('preco_final').textContent = 
                precoFinal.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
            
            previa.style.display = 'block';
        } else {
            previa.style.display = 'none';
        }
    }
    
    descontoInput.addEventListener('input', atualizarPrevia);
    
    // Validação do formulário
    document.getElementById('formPromocao').addEventListener('submit', function(e) {
        const dataInicio = new Date(dataInicioInput.value);
        const dataFim = new Date(dataFimInput.value);
        
        if(dataFim < dataInicio) {
            e.preventDefault();
            alert('A data de fim deve ser posterior à data de início!');
            return false;
        }
        
        const desconto = parseFloat(descontoInput.value);
        if(desconto <= 0 || desconto > 100) {
            e.preventDefault();
            alert('O desconto deve estar entre 1% e 100%!');
            return false;
        }
    });
});
</script>