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
                <h4>Editar Promoção</h4>
                <a href="?a=lista_promocoes" class="btn btn-secondary">Voltar</a>
            </div>

            <!-- FORMULÁRIO -->
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="?a=editar_promocao_submit" id="formPromocao">
                        <input type="hidden" name="id_promocao" value="<?= $promocao->id_promocao ?>">
                        
                        <!-- Produto com Imagem -->
                        <div class="mb-3">
                            <label class="form-label">Produto da Promoção</label>
                            <div class="card bg-light">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <img src="assets/images/produtos/<?= $promocao->imagem ?? 'assets/images/no-image.png' ?>" 
                                                 alt="<?= $promocao->nome_produto ?>" 
                                                 style="width: 95px; height: 95px; object-fit: cover; border-radius: 5px;">
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-1"><?= $promocao->nome_produto ?></h6>
                                            <p class="mb-0 text-muted">Preço: <strong><?= number_format($promocao->preco, 2, ',', '.') ?> Akz</strong></p>
                                            <small class="text-muted">O produto não pode ser alterado</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Desconto e Status -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="desconto_percentual" class="form-label">Desconto (%) *</label>
                                <input type="number" 
                                       class="form-control" 
                                       name="desconto_percentual" 
                                       id="desconto_percentual" 
                                       min="1" 
                                       max="100" 
                                       step="0.01"
                                       value="<?= $promocao->desconto_percentual ?>"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status da Promoção</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="ativo" 
                                           id="ativo"
                                           style="width: 3rem; height: 1.5rem;"
                                           <?= $promocao->ativo == 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label ms-2" for="ativo">
                                        <span class="badge <?= $promocao->ativo == 1 ? 'bg-success' : 'bg-secondary' ?>" id="status-badge">
                                            <?= $promocao->ativo == 1 ? 'Ativa' : 'Inativa' ?>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Prévia da Promoção -->
                        <div class="mb-3">
                            <div class="alert alert-info mb-0">
                                <strong>Prévia da Promoção:</strong>
                                <div class="row mt-2">
                                    <div class="col-4">
                                        <small class="text-muted">Original</small><br>
                                        <strong id="preco_original"><?= number_format($promocao->preco, 2, ',', '.') ?> Akz</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Desconto</small><br>
                                        <strong class="text-danger" id="valor_desconto">
                                            -<?= number_format(($promocao->preco * $promocao->desconto_percentual) / 100, 2, ',', '.') ?> Akz
                                        </strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Final</small><br>
                                        <strong class="text-success" id="preco_final">
                                            <?= number_format($promocao->preco - (($promocao->preco * $promocao->desconto_percentual) / 100), 2, ',', '.') ?> Akz
                                        </strong>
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
                                       value="<?= $promocao->data_inicio ?>"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="data_fim" class="form-label">Data de Fim *</label>
                                <input type="date" 
                                       class="form-control" 
                                       name="data_fim" 
                                       id="data_fim" 
                                       value="<?= $promocao->data_fim ?>"
                                       required>
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?a=lista_promocoes" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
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
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    
    .gap-2 {
        gap: 0.5rem !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const descontoInput = document.getElementById('desconto_percentual');
    const dataInicioInput = document.getElementById('data_inicio');
    const dataFimInput = document.getElementById('data_fim');
    const ativoCheckbox = document.getElementById('ativo');
    const statusBadge = document.getElementById('status-badge');
    const precoOriginal = <?= $promocao->preco ?>;
    
    // Atualizar badge de status
    ativoCheckbox.addEventListener('change', function() {
        if(this.checked) {
            statusBadge.className = 'badge bg-success';
            statusBadge.textContent = 'Ativa';
        } else {
            statusBadge.className = 'badge bg-secondary';
            statusBadge.textContent = 'Inativa';
        }
    });
    
    // Validação de datas
    dataInicioInput.addEventListener('change', function() {
        dataFimInput.min = this.value;
        if(dataFimInput.value && dataFimInput.value < this.value) {
            dataFimInput.value = this.value;
        }
    });
    
    // Atualizar prévia em tempo real
    descontoInput.addEventListener('input', function() {
        const desconto = parseFloat(this.value || 0);
        
        if(desconto > 0 && desconto <= 100) {
            const valorDesconto = (precoOriginal * desconto) / 100;
            const precoFinal = precoOriginal - valorDesconto;
            
            document.getElementById('valor_desconto').textContent = 
                '-' + valorDesconto.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
            document.getElementById('preco_final').textContent = 
                precoFinal.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' Akz';
        }
    });
    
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