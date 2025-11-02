
<?php
    // Código para exibir modal de boas-vindas para administradores
    // Adicionar no topo do arquivo dashboard.php

    // Obter informações do administrador da sessão
    $usuario = $_SESSION['usuario'] ?? 'Administrador';
    $usuario = explode(' ', $usuario)[0]; // Pegar apenas o primeiro nome

    // Verificar a hora do dia para personalizar a saudação
    $hora = date('H');
    if ($hora >= 5 && $hora < 12) {
        $saudacao = "Bom dia";
        $icone_periodo = "fas fa-sun";
        $cor_periodo = "text-warning";
    } elseif ($hora >= 12 && $hora < 18) {
        $saudacao = "Boa tarde";
        $icone_periodo = "fas fa-sun";
        $cor_periodo = "text-orange";
    } else {
        $saudacao = "Boa noite";
        $icone_periodo = "fas fa-moon";
        $cor_periodo = "text-info";
    }

    // Verificar se é o primeiro login do dia
    $ultimo_login = $_SESSION['ultimo_login'] ?? '';
    $hoje =date('Y-m-d');
    $primeiro_login_do_dia = ($ultimo_login != $hoje);

    // Atualizar a data do último login
    $_SESSION['ultimo_login'] = $hoje;

    // Obter data e hora atual formatada
    $data_atual = date('d/m/Y');
    $hora_atual = date('H:i');
    $dia_semana = [
        'Sunday' => 'Domingo',
        'Monday' => 'Segunda-feira',
        'Tuesday' => 'Terça-feira',
        'Wednesday' => 'Quarta-feira',
        'Thursday' => 'Quinta-feira',
        'Friday' => 'Sexta-feira',
        'Saturday' => 'Sábado'
    ][date('l')];

    // Gerar ID único para esta sessão de login
    $session_login_time = time();
    $_SESSION['session_start_time'] = $session_login_time;
    $_SESSION['welcome_modal_session_id'] = 'login_' . $session_login_time . '_' . uniqid();
    $session_id = $_SESSION['welcome_modal_session_id'];

    // Definir que o modal DEVE ser exibido sempre
    $should_show_modal = true;

    // Mensagens motivacionais aleatórias
    $mensagens_motivacionais = [
        "Que você tenha um dia produtivo e cheio de conquistas!",
        "Esperamos que este seja um dia de muito sucesso para você!",
        "Desejamos um excelente dia de trabalho!",
        "Que todas as suas metas hoje sejam alcançadas!",
        "Tenha um dia incrível gerenciando o sistema!"
    ];
    $mensagem_aleatoria = $mensagens_motivacionais[array_rand($mensagens_motivacionais)];
?>

<!-- Modal de Boas-Vindas -->
<div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header do Modal -->
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title d-flex align-items-center" id="welcomeModalLabel">
                    <i class="<?= $icone_periodo ?> <?= $cor_periodo ?> me-2"></i>
                    <?= $saudacao ?>, <?= htmlspecialchars($usuario) ?>!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            
            <!-- Corpo do Modal -->
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <!-- Ícone animado de boas-vindas -->
                    <div class="welcome-icon-container mb-3">
                        <div class="welcome-icon">
                            <i class="fas fa-tachometer-alt fa-3x text-primary"></i>
                            <div class="welcome-pulse"></div>
                        </div>
                    </div>
                    
                    <!-- Título principal -->
                    <h4 class="mb-2 text-dark">
                        <?= $primeiro_login_do_dia ? 'Bem-vindo ao Dashboard!' : 'Bem-vindo de volta!' ?>
                    </h4>
                    
                    <!-- Informações de data/hora -->
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-calendar-day me-1"></i>
                            <?= $dia_semana ?>
                        </span>
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-calendar me-1"></i>
                            <?= $data_atual ?>
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-clock me-1"></i>
                            <?= $hora_atual ?>
                        </span>
                    </div>
                </div>
                
                <!-- Mensagem personalizada -->
                <div class="welcome-message p-3 rounded mb-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="fas fa-info-circle text-primary fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <?php if ($primeiro_login_do_dia): ?>
                                <h6 class="mb-2 text-primary">
                                    <i class="fas fa-sun me-1"></i> Primeiro acesso do dia
                                </h6>
                                <p class="mb-1">Bem-vindo ao seu painel administrativo! <?= $mensagem_aleatoria ?></p>
                            <?php else: ?>
                                <h6 class="mb-2 text-success">
                                    <i class="fas fa-sign-in-alt me-1"></i> Nova sessão iniciada
                                </h6>
                                <p class="mb-1">Bem-vindo novamente ao sistema! <?= $mensagem_aleatoria ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer do Modal -->
            <div class="modal-footer border-0 bg-light">
                <div class="d-flex justify-content-between w-100 align-items-center">
                    <small class="text-muted">
                        <i class="fas fa-user-shield me-1"></i>
                        Admin: <?= htmlspecialchars($usuario) ?>
                    </small>
                    <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i> Continuar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos CSS para o Modal -->
<style>
    /* Gradiente no header */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    /* Container do ícone animado */
    .welcome-icon-container {
        position: relative;
        display: inline-block;
    }
    
    /* Ícone principal */
    .welcome-icon {
        position: relative;
        height: 100px;
        width: 100px;
        line-height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.1) 0%, rgba(78, 115, 223, 0.05) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 3px solid rgba(78, 115, 223, 0.2);
    }
    
    /* Animação de pulso */
    .welcome-pulse {
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        border-radius: 50%;
        border: 2px solid rgba(78, 115, 223, 0.3);
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        100% {
            transform: scale(1.2);
            opacity: 0;
        }
    }
    
    /* Estilo da mensagem */
    .welcome-message {
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.08) 0%, rgba(78, 115, 223, 0.04) 100%);
        border: 1px solid rgba(78, 115, 223, 0.15);
        transition: all 0.3s ease;
    }
    
    .welcome-message:hover {
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.12) 0%, rgba(78, 115, 223, 0.06) 100%);
        border-color: rgba(78, 115, 223, 0.25);
    }
    
    /* Estilo do modal */
    #welcomeModal .modal-content {
        border-radius: 1rem;
        overflow: hidden;
        animation: slideInUp 0.5s ease-out;
    }
    
    @keyframes slideInUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    /* Badges personalizados */
    .badge.bg-light {
        color: #495057 !important;
        border: 1px solid #dee2e6;
    }
    
    /* Botões no modal */
    .modal-body .btn-outline-primary:hover,
    .modal-body .btn-outline-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    /* Responsividade */
    @media (max-width: 768px) {
        .modal-lg {
            max-width: 95%;
        }
        
        .welcome-icon {
            height: 80px;
            width: 80px;
        }
        
        .welcome-icon i {
            font-size: 2rem !important;
        }
    }
</style>

<!-- Script JavaScript para controlar o modal a cada login -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Verificando modal de boas-vindas...');
        
        // Verificar se o modal já foi mostrado nesta sessão
        const modalShown = sessionStorage.getItem('welcomeModalShown');
        
        if (!modalShown) {
            // Mostrar modal apenas se não foi mostrado ainda
            setTimeout(function() {
                const welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'), {
                    backdrop: 'static', // Não fechar clicando fora
                    keyboard: true,     // Fechar com ESC
                    focus: true         // Focar no modal ao abrir
                });
                
                console.log('Exibindo modal de boas-vindas...');
                welcomeModal.show();
                
                // Marcar que o modal foi mostrado nesta sessão
                sessionStorage.setItem('welcomeModalShown', 'true');
                
                // Eventos do modal
                document.getElementById('welcomeModal').addEventListener('shown.bs.modal', function() {
                    console.log('Modal de boas-vindas aberto');
                    // Focar no botão de fechar para acessibilidade
                    this.querySelector('.btn-primary').focus();
                });
                
                document.getElementById('welcomeModal').addEventListener('hidden.bs.modal', function() {
                    console.log('Modal de boas-vindas fechado');
                });
                
            }, 250); // Delay de 750ms para garantir carregamento completo
        } else {
            console.log('Modal já foi mostrado nesta sessão');
        }
    });

    // Função para mostrar o modal manualmente (útil para testes)
    function showWelcomeModal() {
        const welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'));
        welcomeModal.show();
        console.log('Modal exibido manualmente');
    }

    // Função para resetar o controle do modal (útil para testes)
    function resetWelcomeModal() {
        sessionStorage.removeItem('welcomeModalShown');
        console.log('Controle do modal resetado');
    }
</script>

    <style>
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --secondary: #858796;
            --light: #f8f9fc;
            --dark: #5a5c69;
        }
        
        body {
            background-color: #f8f9fc;
        }
        
        .dashboard-card {
            border-radius: 0.5rem;
            border-left: 0.25rem solid;
            box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.15);
            margin-bottom: 1.5rem;
            transition: transform 0.2s;
        }
        
        .dashboard-card:hover {
            transform: translateY(-3px);
        }
        
        .card-produtos { border-left-color: var(--primary); }
        .card-clientes { border-left-color: var(--success); }
        .card-admins { border-left-color: var(--info); }
        .card-sem-estoque { border-left-color: var(--danger); }
        .card-estoque-baixo { border-left-color: var(--warning); }
        
        .card-icon {
            font-size: 2rem;
            opacity: 0.3;
        }
        
        .card-produtos .card-icon { color: var(--primary); }
        .card-clientes .card-icon { color: var(--success); }
        .card-admins .card-icon { color: var(--info); }
        .card-sem-estoque .card-icon { color: var(--danger); }
        .card-estoque-baixo .card-icon { color: var(--warning); }
        
        .status-pendente { background-color: #fff3cd; border-left: 0.25rem solid var(--warning); }
        .status-processamento { background-color: #cfe2ff; border-left: 0.25rem solid var(--primary); }
        .status-enviada { background-color: #d1e7dd; border-left: 0.25rem solid var(--success); }
        .status-cancelada { background-color: #f8d7da; border-left: 0.25rem solid var(--danger); }
        
        .status-card {
            box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.15);
            border-radius: 0.5rem;
            transition: transform 0.2s;
        }
        
        .status-card:hover {
            transform: translateY(-3px);
        }
        
        .section-heading {
            font-weight: 700;
            color: #4e73df;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .section-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #4e73df;
        }
        
        .btn-view {
            border-radius: 0.35rem;
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
            transition: all 0.2s;
        }
    </style>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2">
                <?php include(__DIR__ . '/layouts/admin_menu.php')?>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 col-lg-10 py-4 px-4">
                <h2 class="mb-4">Dashboard</h2>
                
                <!-- Overview Cards -->
                <div class="row">

                    <!-- Total do Valor de encomendas concluídas -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-produtos h-100 border-left-success shadow">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto pe-3">
                                        <i class="fas fa-money-bill-wave fa-2x card-icon text-success"></i>
                                    </div>
                                    <div class="">
                                        <?php if($total_valor_encomendas_concluidas == 0): ?>
                                            <div class="text-secondary">Não existe nenhuma encomenda concluída</div>
                                        <?php else: ?>
                                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                                <?= number_format($total_valor_encomendas_concluidas, 2, ',', '.') ?> AOA
                                            </div>
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Valor total de encomendas concluídas
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total de Produtos -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-produtos h-100">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto">
                                        <i class="fas fa-box fa-2x card-icon"></i>
                                    </div>
                                    <div class="col mr-2">
                                        <?php if($total_de_produtos == 0): ?>
                                            <div class="text-secondary">Não existe nenhum produto cadastrado</div>
                                        <?php else: ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_de_produtos ?></div>
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total de Produtos</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=perfil_produtos" class="btn btn-sm btn-primary btn-view">Ver mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Total de Clientes -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-clientes h-100">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x card-icon"></i>
                                    </div>
                                    <div class="col mr-2">
                                        <?php if($total_de_clientes == 0): ?>
                                            <div class="text-secondary">Não existe clientes cadastrados</div>
                                        <?php else: ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_de_clientes ?></div>
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total de Clientes</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_clientes" class="btn btn-sm btn-success btn-view">Ver mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Total de Admins -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-admins h-100">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto">
                                        <i class="fas fa-user-shield fa-2x card-icon"></i>
                                    </div>
                                    <div class="col mr-2">
                                        <?php if($total_de_admins == 0): ?>
                                            <div class="text-secondary">Não existe admin cadastrados</div>
                                        <?php else: ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_de_admins ?></div>
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total de Administradores</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_admins" class="btn btn-sm btn-info btn-view text-white">Ver mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                   <!-- Produtos sem Estoque -->
                   <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-sem-estoque h-100">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto">
                                        <i class="fas fa-exclamation-triangle fa-2x card-icon"></i>
                                    </div>
                                    <div class="col mr-2">
                                        <?php if($total_de_produtos_sem_estoque == 0): ?>
                                            <div class="text-secondary">Não existe produtos sem estoques</div>
                                        <?php else: ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_de_produtos_sem_estoque ?></div>
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Produtos sem Estoque</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=perfil_produtos&filtro_estoque=esgotado" class="btn btn-sm btn-danger btn-view">Ver mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Produtos com Estoque Baixo -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card dashboard-card card-estoque-baixo h-100">
                            <div class="card-body">
                                <div class="row align-items-center no-gutters">
                                    <div class="col-auto">
                                        <i class="fas fa-battery-quarter fa-2x card-icon"></i>
                                    </div>
                                    <div class="col mr-2">
                                        <?php if($total_de_produtos_com_estoque_baixo == 0): ?>
                                            <div class="text-secondary">Não existe produtos com estoques baixo</div>
                                        <?php else: ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_de_produtos_com_estoque_baixo ?></div>
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Produtos com Estoque Baixo</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_produtos" class="btn btn-sm btn-warning btn-view">Ver mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Seção de Encomendas -->
                <h3 class="section-heading">Estados das Encomendas</h3>
                <div class="row">
                    <!-- Encomendas Pendentes -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card status-card status-pendente h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-clock text-warning fa-2x"></i>
                                    </div>
                                    <div>
                                        <?php if($total_encomendas_pendentes == 0): ?>
                                            <div class="text-secondary">Não existem encomendas pendentes</div>
                                        <?php else: ?>
                                            <div class="h4 mb-0"><?= $total_encomendas_pendentes ?></div>
                                            <div class="text-sm mb-0 text-uppercase">Pendentes</div>

                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_encomendas&f=pendente" class="btn btn-sm btn-outline-warning btn-view">Ver detalhes</a>
                            </div>
                        </div>
                    </div>

                    <!-- Encomendas em Processamento -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card status-card status-processamento h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-cogs text-primary fa-2x"></i>
                                    </div>
                                    <div>
                                        <?php if($total_encomendas_em_processamento == 0): ?>
                                            <div class="text-secondary">Não existem encomendas em processamento</div>
                                        <?php else: ?>
                                            <div class="h4 mb-0"><?= $total_encomendas_em_processamento ?></div>
                                            <div class="text-sm mb-0 text-uppercase">Em Processamento</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_encomendas&f=em_processamento" class="btn btn-sm btn-outline-primary btn-view">Ver detalhes</a>
                            </div>
                        </div>
                    </div>

                    <!-- Encomendas Enviadas -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card status-card status-enviada h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-truck text-success fa-2x"></i>
                                    </div>
                                    <div>
                                        <?php if($total_encomendas_enviadas == 0): ?>
                                            <div class="text-secondary">Não existem encomendas enviadas</div>
                                        <?php else: ?>
                                            <div class="h4 mb-0"><?= $total_encomendas_enviadas ?></div>
                                            <div class="text-sm mb-0 text-uppercase">Enviadas</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_encomendas&f=enviada" class="btn btn-sm btn-outline-success btn-view">Ver detalhes</a>
                            </div>
                        </div>
                    </div>

                    <!-- Encomendas Canceladas -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card status-card status-cancelada h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-ban text-danger fa-2x"></i>
                                    </div>
                                    <div>
                                        <?php if($total_encomendas_canceladas == 0): ?>
                                            <div class="text-secondary">Não existem encomendas canceladas</div>
                                        <?php else: ?>
                                            <div class="h4 mb-0"><?= $total_encomendas_canceladas ?></div>
                                            <div class="text-sm mb-0 text-uppercase">Canceladas</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_encomendas&f=cancelada" class="btn btn-sm btn-outline-danger btn-view">Ver detalhes</a>
                            </div>
                        </div>
                    </div>

                    <!-- Encomendas Concluídas -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card status-card status-concluida h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-check-circle text-success fa-2x"></i>
                                    </div>
                                    <div>
                                        <?php if($total_encomendas_concluidas == 0): ?>
                                            <div class="text-secondary">Não existem encomendas concluídas</div>
                                        <?php else: ?>
                                            <div class="h4 mb-0"><?= $total_encomendas_concluidas ?></div>
                                            <div class="text-sm mb-0 text-uppercase">Concluídas</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-end">
                                <a href="?a=lista_encomendas&f=concluida" class="btn btn-sm btn-outline-success btn-view">Ver detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
        </div>
    </div>

</body>