<body>
    <div class="conteudo">
        <div class="cartao-confirmacao">
            <div class="icone-status">
                <svg viewBox="0 0 24 24">
                    <path d="M9,16.17L4.83,12l-1.42,1.41L9,19 21,7l-1.41-1.41L9,16.17z"/>
                </svg>
            </div>
            
            <h1 class="titulo-principal">Encomenda Confirmada!</h1>
            <p class="subtitulo">Obrigado pela sua confiança. O seu pedido foi recebido com sucesso.</p>
            
            <div class="badge-status">Aguardando Pagamento</div>
            
            <!-- SECÇÃO DO RESUMO DO PEDIDO -->
            <div class="secao-dados">
                <h2 class="titulo-secao">
                    <svg viewBox="0 0 24 24">
                        <path d="M19,3H5C3.89,3,3,3.9,3,5v14c0,1.1,0.9,2,2,2h14c1.1,0,2-0.9,2-2V5C21,3.9,20.1,3,19,3z M19,19H5V5h14V19z M17,12H7v-2h10V12z M13,16H7v-2h6V16z"/>
                    </svg>
                    Resumo do Pedido
                </h2>
                
                <div class="grid-dados">
                    <div class="item-dado">
                        <div class="rotulo">Código da Encomenda</div>
                        <div class="valor"><?= $codigo_encomenda ?></div>
                    </div>

                    <div class="item-dado">
                        <div class="rotulo">Horário de entrega</div>
                        <div class="valor"><?= $horario_entrega ?></div>
                    </div>
                    
                    <div class="item-dado">
                        <div class="rotulo">Método de Pagamento</div>
                        <div class="valor">Pagamento por referência</div>
                    </div>
                </div>
            </div>

            <!-- SECÇÃO DO RESUMO FINANCEIRO -->
            <div class="secao-dados">
                <h2 class="titulo-secao">
                    <svg viewBox="0 0 24 24">
                        <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M17,13H13V17H11V13H7V11H11V7H13V11H17V13Z"/>
                    </svg>
                    Resumo Financeiro
                </h2>
                
                <div class="grid-dados">
                    <div class="item-dado">
                        <div class="rotulo">Subtotal</div>
                        <div class="valor"><?= number_format($subtotal_encomenda, 2, ',', '.') ?> Akz</div>
                    </div>
                    
                    <?php if(isset($economia_total) && $economia_total > 0): ?>
                    <div class="item-dado">
                        <div class="rotulo economia">
                            <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: #28a745;">
                                <path d="M21.41,11.58L12.41,2.58C12.04,2.21,11.53,2,11,2H4A2,2 0 0,0 2,4V11C2,11.53 2.21,12.04 2.59,12.41L11.58,21.41C11.95,21.78 12.47,22 13,22C13.53,22 14.04,21.79 14.41,21.41L21.41,14.41C21.79,14.04 22,13.53 22,13C22,12.47 21.79,11.96 21.41,11.58M13,20L4,11V4H11L20,13M6.5,5A1.5,1.5 0 0,1 8,6.5A1.5,1.5 0 0,1 6.5,8A1.5,1.5 0 0,1 5,6.5A1.5,1.5 0 0,1 6.5,5Z"/>
                            </svg>
                            Economia com Promoções
                        </div>
                        <div class="valor economia">-<?= number_format($economia_total, 2, ',', '.') ?> Akz</div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="item-dado">
                        <div class="rotulo">Taxa de Entrega</div>
                        <div class="valor"><?= number_format($taxa_entrega, 2, ',', '.') ?> Akz</div>
                    </div>
                    
                    <div class="item-dado">
                        <div class="rotulo">Total</div>
                        <div class="valor destaque"><?= number_format($total_encomenda, 2, ',', '.') ?> Akz</div>
                    </div>
                </div>
            </div>
            
            <!-- SECÇÃO DO DADOS DE PAGAMENTO -->
            <div class="secao-dados">
                <h2 class="titulo-secao">
                    <svg viewBox="0 0 24 24">
                        <path d="M20,4H4C2.89,4,2.01,4.89,2.01,6L2,18c0,1.11,0.89,2,2,2h16c1.11,0,2-0.89,2-2V6C22,4.89,21.11,4,20,4z M20,18H4v-6h16V18z M20,8H4V6h16V8z"/>
                    </svg>
                    Dados de Pagamento
                </h2>
                
                <div class="grid-dados">
                    <div class="item-dado">
                        <div class="rotulo">Banco</div>
                        <div class="valor">Banco Nacional de Angola</div>
                    </div>
                    
                    <div class="item-dado">
                        <div class="rotulo">Conta Bancária</div>
                        <div class="valor destaque">123456789</div>
                    </div>
                    
                    <div class="item-dado">
                        <div class="rotulo">Valor Total</div>
                        <div class="valor destaque"><?= number_format($total_encomenda, 2, ',', '.') ?> Akz</div>
                    </div>
                    
                    <div class="item-dado">
                        <div class="rotulo">Prazo de Pagamento</div>
                        <div class="valor">48 horas</div>
                    </div>
                </div>
            </div>

            <!-- SECÇÃO DA SMS DO PAGAMENTO -->
            <div class="info-adicional">
                <svg viewBox="0 0 24 24">
                    <path d="M11,9H13V7H11M12,20C7.59,20 4,16.41 4,12C4,7.59 7.59,4 12,4C16.41,4 20,7.59 20,12C20,16.41 16.41,20 12,20M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M11,17H13V11H11V17Z"/>
                </svg>
                <p>Vai receber um email com a confirmação da encomenda e os dados de pagamento.
                A sua encomenda só será processada após confirmação do pagamento.</p>
            </div>
            
            <div class="linha-divisora"></div>
            
            <!-- SECÇÃO DOS BOTÕES -->
            <div class="botoes">
                <a href="?a=historico_encomendas" class="botao-primario">Acompanhar Pedido</a>
                <a href="?a=inicio" class="botao-secundario">Voltar à Página Inicial</a>
            </div>
            
            <p class="nota-pequena">Por favor verifique se o email aparece na sua conta ou se foi para a pasta do SPAM.</p>
        </div>
    </div>

    <style>
        /* Estilos para lista de produtos */
        .lista-produtos-confirmacao {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 20px;
        }

        .item-produto-confirmacao {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .item-produto-confirmacao:hover {
            border-color: #dee2e6;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .produto-info {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .produto-imagem {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .produto-detalhes {
            flex: 1;
        }

        .produto-nome {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 4px 0;
        }

        .produto-quantidade {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 8px 0;
        }

        .produto-preco-promocao {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .preco-original {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .preco-promocional {
            font-size: 15px;
            font-weight: 700;
            color: #dc3545;
        }

        .badge-desconto {
            display: inline-block;
            padding: 2px 8px;
            background: #dc3545;
            color: white;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .produto-preco-normal {
            display: flex;
            align-items: center;
        }

        .preco-unitario {
            font-size: 15px;
            font-weight: 600;
            color: #059669;
        }

        .produto-total {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            min-width: 120px;
        }

        .rotulo-total {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 600;
        }

        .valor-total {
            font-size: 18px;
            font-weight: 700;
            color: #059669;
        }

        .valor-total.com-desconto {
            color: #dc3545;
        }

        /* Estilo para linha de economia */
        .rotulo.economia {
            color: #28a745;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .valor.economia {
            color: #28a745;
            font-weight: 700;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .item-produto-confirmacao {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .produto-info {
                width: 100%;
            }

            .produto-total {
                width: 100%;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding-top: 12px;
                border-top: 1px solid #e9ecef;
            }

            .produto-imagem {
                width: 60px;
                height: 60px;
            }

            .produto-nome {
                font-size: 15px;
            }

            .valor-total {
                font-size: 16px;
            }
        }
    </style>
</body>