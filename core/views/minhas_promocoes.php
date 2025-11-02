<?php
use core\classes\Store;

// Verificar se o cliente está logado
if (!Store::clienteLogado()) {
    Store::redirect('login');
    return;
}
?>

<body>
    <div class="conteudo-pagina">
        <div class="painel-conta">
            <!-- MENU LATERAL COM INFORMAÇÕES DO USUÁRIO -->
            <div class="buttons">
                <?php include(__DIR__ . '/perfil_navegacao.php')?>           
            </div>
            
            <!-- ÁREA DE CONTEÚDO PRINCIPAL -->
            <div class="conteudo-principal">
                <div class="topo-conteudo">
                    <h2 class="titulo-secao">Minhas Promoções</h2>
                    <a href="?a=loja" class="botao-editar">
                        <i class="icon-perfil fas fa-store"></i>
                        <span class="texto-botao">Ver Promoções</span>
                    </a>
                </div>
                
                <!-- SEÇÃO DE ESTATÍSTICAS -->
                <div class="grade-informacoes">
                    <div class="bloco-info">
                        <div class="icone-bloco">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <div class="conteudo-bloco">
                            <div class="rotulo-bloco">Total Economizado</div>
                            <div class="dados-bloco"><?= number_format($economia_total->economia_total ?? 0, 2, ',', '.') ?> Akz</div>
                        </div>
                    </div>
                    
                    <div class="bloco-info">
                        <div class="icone-bloco">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="conteudo-bloco">
                            <div class="rotulo-bloco">Compras Promocionais</div>
                            <div class="dados-bloco"><?= $total_compras_promocionais ?> compras</div>
                        </div>
                    </div>
                    
                    <div class="bloco-info">
                        <div class="icone-bloco">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="conteudo-bloco">
                            <div class="rotulo-bloco">Produtos Diferentes</div>
                            <div class="dados-bloco"><?= $produtos_unicos_promocao ?> produtos</div>
                        </div>
                    </div>
                    
                    <div class="bloco-info">
                        <div class="icone-bloco">
                            <i class="fas fa-percent"></i>
                        </div>
                        <div class="conteudo-bloco">
                            <div class="rotulo-bloco">Desconto Médio</div>
                            <div class="dados-bloco"><?= number_format($economia_total->desconto_medio ?? 0, 1, ',', '.') ?>%</div>
                        </div>
                    </div>
                </div>
                
                <!-- FILTROS POR PERÍODO -->
                <div class="bloco-filtros">
                    <div class="filtro-container">
                        <span class="filtro-label">
                            <i class="fas fa-filter"></i> Filtrar por período:
                        </span>
                        <div class="filtro-botoes">
                            <?php 
                            $filtro_periodo = isset($_GET['periodo']) ? $_GET['periodo'] : 'todos';
                            $ano_atual = date('Y');
                            ?>
                            <a href="?a=minhas_promocoes&periodo=todos" 
                               class="btn-filtro <?= $filtro_periodo == 'todos' ? 'ativo' : '' ?>">
                                Todos
                            </a>
                            <a href="?a=minhas_promocoes&periodo=mes_atual" 
                               class="btn-filtro <?= $filtro_periodo == 'mes_atual' ? 'ativo' : '' ?>">
                                Este Mês
                            </a>
                            <a href="?a=minhas_promocoes&periodo=ultimos_3_meses" 
                               class="btn-filtro <?= $filtro_periodo == 'ultimos_3_meses' ? 'ativo' : '' ?>">
                                Últimos 3 Meses
                            </a>
                            <a href="?a=minhas_promocoes&periodo=ano_atual" 
                               class="btn-filtro <?= $filtro_periodo == 'ano_atual' ? 'ativo' : '' ?>">
                                <?= $ano_atual ?>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- SEÇÃO DE HISTÓRICO DE PROMOÇÕES -->
                <div class="secao-historico">
                    <div class="cabecalho-historico">
                        <h3 class="titulo-historico">Histórico de Compras Promocionais</h3>
                    </div>
                    
                    <?php if (empty($historico_promocoes)) : ?>
                        <div class="empty-state-promocoes">
                            <i class="fas fa-tags"></i>
                            <h4>Nenhuma compra promocional ainda</h4>
                            <p>Comece a economizar comprando produtos em promoção!</p>
                            <a href="?a=loja" class="botao-editar">
                                <i class="fas fa-store"></i>
                                <span>Ver Produtos em Promoção</span>
                            </a>
                        </div>
                    <?php else : ?>
                        <div class="tabela-responsiva">
                            <table class="tabela-historico table table-secondary">
                                <thead class="table-dark">
                                    <tr>
                                        
                                        <th>Produto</th>
                                        <th class="text-center">Qtd</th>
                                        <th class="text-center">Desconto</th>
                                        <th class="text-end">Preço Pago</th>
                                        <th class="text-end">Economizado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($historico_promocoes as $promo): ?>
                                        <tr>
                                           
                                            <td data-label="Produto">
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <?php if($promo->imagem): ?>
                                                        <img src="assets/images/produtos/<?= $promo->imagem ?>" 
                                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"
                                                             alt="<?= $promo->nome_produto ?>">
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="dados-bloco"><?= $promo->nome_produto ?></div>
                                                        <small style="color: #666;"><?= $promo->categoria ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Quantidade" class="text-center">
                                                <span class="etiqueta-pedido etiqueta-pendente"><?= $promo->quantidade ?>x</span>
                                            </td>
                                            <td data-label="Desconto" class="text-center">
                                                <span class="etiqueta-pedido etiqueta-cancelado">
                                                    -<?= number_format($promo->desconto_percentual, 0) ?>%
                                                </span>
                                            </td>
                                            <td data-label="Preço Pago" class="text-end">
                                                <div class="dados-bloco">
                                                    <?= number_format($promo->preco_com_desconto * $promo->quantidade, 2, ',', '.') ?> Akz
                                                </div>
                                            </td>
                                            <td data-label="Economizado" class="text-end">
                                                <div class="dados-bloco" style="color: #28a745; font-weight: 600;">
                                                    <i class="fas fa-arrow-down"></i>
                                                    <?= number_format($promo->valor_economizado, 2, ',', '.') ?> Akz
                                                </div>
                                            </td> 
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <p class="text-end mt-3">
                            Total de compras promocionais: <strong><?= count($historico_promocoes) ?></strong>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

<style>
/* Bloco de Filtros */
.bloco-filtros {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
}

.filtro-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.filtro-label {
    font-weight: 500;
    color: #495057;
    font-size: 0.95rem;
}

.filtro-label i {
    color: #007bff;
    margin-right: 5px;
}

.filtro-botoes {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-filtro {
    padding: 8px 20px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    background: #fff;
    color: #495057;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-filtro:hover {
    border-color: #007bff;
    color: #007bff;
    background: #f8f9fa;
}

.btn-filtro.ativo {
    background: #007bff;
    color: #fff;
    border-color: #007bff;
}

@media (max-width: 768px) {
    .filtro-container {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .filtro-botoes {
        width: 100%;
    }
    
    .btn-filtro {
        flex: 1;
        text-align: center;
        min-width: calc(50% - 4px);
    }
}

/* Estilo para estado vazio */
.empty-state-promocoes {
    text-align: center;
    padding: 60px 20px;
}

.empty-state-promocoes i {
    font-size: 80px;
    color: #e9ecef;
    margin-bottom: 20px;
}

.empty-state-promocoes h4 {
    color: #495057;
    margin-bottom: 10px;
    font-size: 1.5rem;
}

.empty-state-promocoes p {
    color: #6c757d;
    margin-bottom: 30px;
    font-size: 1rem;
}

/* Responsividade para imagens de produtos */
@media (max-width: 768px) {
    .tabela-historico img {
        width: 40px !important;
        height: 40px !important;
    }
}

/* Melhorias visuais para a tabela */
.tabela-historico tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.tabela-historico small {
    display: block;
    margin-top: 2px;
}
</style>