
<?php use core\classes\Store;?>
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
                    <h2 class="titulo-secao">Informações Pessoais</h2>
                    <a href="?a=alterar_dados_pessoais" class="botao-editar">
                        <i class="icon-perfil fas fa-edit"></i>
                        <span class="texto-botao">Editar Perfil</span>
                    </a>
                </div>
                
                 <!--SEÇÃO DE DADOS DO USUÁRIO -->
                <div class="grade-informacoes">
                    <?php foreach($dados_cliente as $key=>$value): ?>
                    <div class="bloco-info">
                        <div class="icone-bloco">
                            <?php 
                            $icon = 'fa-user';
                            switch(strtolower($key)) {
                                case 'email': $icon = 'fa-envelope'; break;
                                case 'telefone': $icon = 'fa-phone'; break;
                                case 'endereço': $icon = 'fa-home'; break;
                                case 'cpf': $icon = 'fa-id-card'; break;
                                case 'data de nascimento': $icon = 'fa-birthday-cake'; break;
                                case 'membro desde': $icon = 'fa-calendar-check'; break;
                            }
                            ?>
                            <i class="fas <?= $icon ?>"></i>
                        </div>
                        <div class="conteudo-bloco">
                            <div class="rotulo-bloco"><?= $key ?></div>
                            <div class="dados-bloco"><?= $value ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                 <!-- SEÇÃO DE ENCOMENDAS REECENTES -->
                <div class="secao-historico">
                    <div class="cabecalho-historico">
                        <h3 class="titulo-historico">Encomendas Recentes</h3>
                        <a href="?a=historico_encomendas" class="link-todos">
                            Ver todas encomendas
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                    
                    <?php if (count($historico_encomendas) == 0) : ?>
                        <p class="empty-orders">Não existem encomendas registradas.</p>
                    <?php else : ?>
                        <div class="tabela-responsiva">
                            <table class="tabela-historico table table-secondary">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Código</th>
                                        <th class="text-center">Data</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Mostrar apenas os 3 pedidos mais recentes
                                    $pedidos_recentes = array_slice($historico_encomendas, 0, 3);
                                    foreach ($pedidos_recentes as $encomenda) : 
                                    ?>
                                        <tr>
                                            <td data-label="Código" class="dados-bloco text-center"><?= $encomenda->codigo_encomenda ?></td>
                                            <td data-label="Data" class="dados-bloco text-center"><?= $encomenda->data_encomenda ?></td>
                                            <td data-label="Estado" class="text-center">
                                                <?php
                                                $classe_status = 'etiqueta-pendente';
                                                if (strtolower($encomenda->estado) == 'concluida') {
                                                    $classe_status = 'etiqueta-concluido';
                                                } elseif (strtolower($encomenda->estado) == 'em processamento') {
                                                    $classe_status = 'etiqueta-em-processamento';
                                                } elseif (strtolower($encomenda->estado) == 'cancelada') {
                                                    $classe_status = 'etiqueta-cancelado';
                                                } elseif (strtolower($encomenda->estado) == 'enviada') {
                                                    $classe_status = 'etiqueta-enviado';
                                                }
                                                ?>
                                                <span class="etiqueta-pedido <?= $classe_status ?>"><?= $encomenda->estado ?></span>
                                            </td>
                                            <td data-label="Ações">
                                                <div class="grupo-acoes">
                                                    <a href="?a=detalhe_encomenda&id=<?= Store::aesEncriptar($encomenda->id_encomenda) ?>" class="botao-acao-ver" title="Ver Detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if (strtolower($encomenda->estado) == 'pendente'): ?>
                                                    <button class="botao-acao" title="Encomenda para ser paga">
                                                        <i class="fas fa-clock"></i>
                                                    </button>
                                                    
                                                    <?php elseif (strtolower($encomenda->estado) == 'em processamento'): ?>
                                                    <button class="botao-acao" title="Preparando à encomenda">
                                                        <i class="fas fa-clock-rotate-left"></i>
                                                    </button>
                                                    
                                                    <?php elseif (strtolower($encomenda->estado) == 'cancelada'): ?>
                                                    <button class="botao-acao" title="Comprar Novamente">
                                                        <i class="fas fa-redo"></i>
                                                    </button>

                                                    <?php elseif (strtolower($encomenda->estado) == 'enviada'): ?>
                                                    <button class="botao-acao" title="Rastrear Pedido">
                                                        <i class="fas fa-truck"></i>
                                                    </button>

                                                    <?php elseif (strtolower($encomenda->estado) == 'concluida'): ?>
                                                    <button class="botao-acao" title="Encomenda concluída">
                                                        <i class="fas fa-check"></i>
                                                    </button> 
  
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <p class="text-end mt-3">Total de encomendas: <strong><?= count($historico_encomendas) ?></strong></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


</body>
