<?php use core\classes\Store;    ?>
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
        
        .alerta {
            border-radius: 10px;
            border: none;
        }
        
        .container-tabela {
            background-color: white;
            border-radius: 10px;
            padding: 0;
            overflow: hidden;
        }
        
        .tabela-admin {
            margin-bottom: 0;
        }
        
        .tabela-admin thead {
            background-color: #f8f9fa;
        }
        
        .tabela-admin th {
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 9px;
        }
        
        .tabela-admin td {
            padding: 9px;
            vertical-align: middle;
        }
        
        .tabela-admin tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .badge-status {
            padding: 8px 12px;
            border-radius: 30px;
            font-weight: 500;
        }
        
        .titulo-cabecalho {
            font-weight: 600;
            color: #333;
        }
        
        .mensagem-vazia {
            padding: 50px 0;
            text-align: center;
            color: #6c757d;
        }
        
        .mensagem-vazia i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        /* Estilização de avatar */
        .avatar-pequeno {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Estilização personalizada do DataTables */
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }
        
        .dataTables_wrapper .dataTables_info {
            padding-top: 1rem;
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        /* Linha de pesquisa e filtros */
        .linha-filtros {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- MENU LATERAL -->
            <div class="col-md-2 px-0 ">
                <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
            </div>
            
            <!-- CONTEÚDO PRINCIPAL -->
            <div class="col-md-10 conteudo-principal">

                <!-- Cabeçalho da Página -->
                <div class="cartao cartao-cabecalho mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="titulo-cabecalho mb-0">Gerenciar Administradores</h4>
                            <p class="text-muted mb-0">Gerencie todos os usuários administrativos</p>
                        </div>
                        <div>
                            <a href="?a=adicionar_admin" class="btn botao-primario">
                                <i class="fas fa-plus"></i> Adicionar Administrador
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- MENSAGEM DE ALERTAS -->
                <?php if(isset($_SESSION['erro'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= $_SESSION['erro'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['sucesso'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['sucesso'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <?php unset($_SESSION['sucesso']) ?>
                    </div>
                <?php endif; ?>
                
                <!-- TABELA DE ADMINISTRADORES -->
                <div class="cartao">
                    <?php if(count($admins) == 0): ?>
                        <div class="cartao-body">
                            <div class="mensagem-vazia">
                                <i class="fas fa-users"></i>
                                <p>Não existem administradores registrados.</p>
                                <a href="?a=adicionar_admin" class="btn btn-sm botao-primario">
                                    <i class="fas fa-plus"></i> Adicionar o primeiro administrador
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- CONTROLES DE PESQUISA E FILTRO -->
                        <div class="cartao-body pb-0">
                            <div class="row mb-4 linha-filtros align-items-end">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" id="pesquisa-personalizada" class="form-control" placeholder="Pesquisar administrador...">
                                    </div>
                                </div>
                               
                                <div class="col-md-2 text-end">
                                    <button class="btn btn-outline-secondary" id="resetar-filtros">
                                        <i class="fas fa-redo-alt me-1"></i> Limpar
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- TABELA DE ADMINISTRADORES -->
                        <div class="cartao-body p-0">
                            <div class="container-tabela">
                                <table class="table tabela-admin table-hover" id="tabela-admins">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-id-card me-2"></i>ID</th>
                                            <th><i class="fas fa-user me-2"></i>Nome</th>
                                            <th><i class="fas fa-envelope me-2"></i>Email</th>
                                            <th><i class="fas fa-eye me-2"></i>Estado</th>
                                            <th><i class="fas fa-calendar me-2"></i>Data de Cadastro</th>

                                            <th class="text-center"><i class="fas fa-cogs me-2"></i>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($admins as $admin): ?>
                                            <tr>
                                                <td><?= $admin->id_admin ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-pequeno me-2 bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                            <i class="fas fa-user text-light"></i>
                                                        </div>
                                                        <div>
                                                            <?= $admin->nome_admin ?>
                                                            <?php if($admin->id_admin == $_SESSION['admin']): ?>
                                                                <span class="badge bg-primary ms-2">Você</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td><?= $admin->usuario ?></td>

                                                <td class="text-center">
                                                    <?php if($admin->status == 'Ativo'): ?>
                                                        <span class="badge bg-success rounded-pill">Ativo</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark rounded-pill">Desativado</span>
                                                    <?php endif; ?>
                                                </td>

                                                <td><?= date('d/m/Y H:i', strtotime($admin->criado_em)) ?></td>
                                             
                                              
                                                <td class="text-center">
                                                    <?php if($admin->id_admin != $_SESSION['admin']): ?>
                                                        <!-- Botão Editar (apenas para outros administradores) -->
                                                        <a href="?a=editar_admin&id=<?= Store::aesEncriptar($admin->id_admin) ?>"
                                                            class="btn btn-sm btn-primary " title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        
                                                        <?php if($admin->status == 'Ativo'): ?>
                                                            <!-- Botão Desativar -->
                                                            <a href="?a=desativar_admin&id=<?= Store::aesEncriptar($admin->id_admin) ?>"
                                                            class="btn btn-warning btn-sm"
                                                            title="Desativar"
                                                            onclick="return confirm('Tem certeza que deseja desativar este administrador?')">
                                                                <i class="fas fa-user-slash"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <!-- Botão Ativar -->
                                                            <a href="?a=ativar_admin&id=<?= Store::aesEncriptar($admin->id_admin) ?>"
                                                            class="btn btn-success btn-sm"
                                                            title="Ativar"
                                                            onclick="return confirm('Tem certeza que deseja ativar este administrador?')">
                                                                <i class="fas fa-user-check"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        
                                                        <!-- Botão Apagar (apenas para admins desativados) -->
                                                        <?php if($admin->status == 'Desativado'): ?>
                                                            <a href="?a=apagar_admin&id=<?= Store::aesEncriptar($admin->id_admin) ?>"
                                                            class="btn btn-danger btn-sm"
                                                            title="Apagar Definitivamente"
                                                            onclick="return confirm('ATENÇÃO: Esta ação irá apagar definitivamente o administrador. Tem certeza?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <!-- Indicação de conta atual -->
                                                        <span class="text-muted"><i class="fas fa-lock me-1"></i> Sua conta </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
<!-- Modal de confirmação para exclusão -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Confirmar exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="corpoModal">
                Tem certeza que deseja excluir este administrador?
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="botao-confirmar-exclusao" class="btn btn-danger">Confirmar</a>
            </div>
        </div>
    </div>
</div>

    
<script>
    $(document).ready(function() {
        // Inicializa o DataTable com opções aprimoradas
        const tabelaDados = $('#tabela-admins').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Nenhum dado disponível na tabela",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ administradores",
                "infoEmpty": "Não existem administradores para mostrar",
                "infoFiltered": "(Filtrado de um total de _MAX_ administradores)",
                "infoPostFix": "",
                "thousands": ".",
                "lengthMenu": "Mostrar _MENU_ administradores por página",
                "loadingRecords": "A carregar...",
                "processing": "A processar...",
                "search": "Procurar:",
                "zeroRecords": "Não foi encontrado nenhum administrador",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"top"l>rt<"bottom"ip>',
            pageLength: 5,
            lengthMenu: [[5, 8, 15, 25, -1], [5, 8, 15, 25, "Todos"]],
            ordering: true,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [4] } // Desativa a ordenação na coluna de ações
            ]
        });
        
        // Função personalizada de pesquisa
        $('#pesquisa-personalizada').on('keyup', function() {
            tabelaDados.search(this.value).draw();
        });
        
        // Resetar filtros
        $('#resetar-filtros').click(function() {
            $('#pesquisa-personalizada').val('');
            tabelaDados.search('').columns().search('').draw();
        });
        
        // Atualiza a contagem de itens mostrados
        tabelaDados.on('draw', function() {
            const info = tabelaDados.page.info();
            if ($('#contagem-exibicao').length) {
                $('#contagem-exibicao').text(`${info.start + 1}-${info.end}`);
                $('#contagem-total').text(info.recordsDisplay);
            }
        });
    });
    
    // Função para confirmação de exclusão
    function confirmarExclusao(id, nome) {
        $('#corpoModal').html(`
            <div class="text-center mb-3">
                <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                <h5>Excluir administrador</h5>
            </div>
            <p>Tem certeza que deseja excluir o administrador <strong>${nome}</strong>?</p>
            <p class="small text-muted mb-0">Esta ação não pode ser revertida.</p>
        `);
        $('#botao-confirmar-exclusao').attr('href', '?a=apagar_admin&id=' + id);
        const meuModal = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
        meuModal.show();
    }
</script>
</body>
