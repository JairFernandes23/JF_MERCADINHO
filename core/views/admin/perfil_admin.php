<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Administrador</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(250, 250, 250);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-card {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .profile-header {
            background: linear-gradient(135deg,rgba(209, 209, 209, 0.7) 0%,rgb(218, 219, 219) 100%);
            border-radius: 12px 12px 0 0;
        }

        .profile-avatar {
            width: 70px;
            height: 70px;
            background: rgba(238, 91, 5, 0.45);
            border: 2px solid rgba(248, 74, 5, 0.3);
        }

        .info-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            transition: transform 0.2s ease;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .action-btn {
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .sidebar-bg {
            background-color: #f8f9fa;
            border-radius: 0 12px 12px 0;
        }

        .section-title {
            color: #000;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row g-4">
            <!-- MENU LATERAL -->
            <div class="col-md-2">
                <?php include(__DIR__ . '/layouts/admin_menu.php') ?>
            </div>
            
            
            <!-- Main content -->
            <div class="col-md-10">
                <div class="main-card card">
                    <!-- Header -->
                    <div class="profile-header text-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="profile-avatar rounded-circle d-flex align-items-center justify-content-center">
                                <i class="fas fa-user-shield fa-2x"></i>
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-1 text-black">Perfil do Administrador</h4>
                                <p class="mb-0 opacity-75 text-black">Gerencie suas informações e configurações</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-0">
                        <!-- Admin data section -->
                        <div class="col-lg-8">
                            <div class="p-4">
                                <h5 class="section-title mb-4">Informações Pessoais</h5>
                                
                                <!-- Dados do administrador - substituir pelo loop PHP -->
                                <div class="row g-3">                                   
                                    <?php foreach($dados_admin as $key => $value): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card h-100">
                                                <div class="card-body p-3">
                                                    <div class="small text-muted mb-1"><?= $key ?></div>
                                                    <div class="fw-semibold"><?= $value ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sidebar -->
                        <div class="col-lg-4 sidebar-bg">
                            <div class="p-4">
                                <h5 class="section-title mb-4">Ações Rápidas</h5>
                                
                                <div class="d-grid gap-3">
                                    <a href="?a=alterar_dados_admin" class="btn btn-primary action-btn d-flex align-items-center">
                                        <i class="fas fa-edit me-3"></i>
                                        <div class="text-start">
                                            <div class="fw-semibold">Alterar seus dados</div>
                                            <small class="opacity-75">Atualize suas informações</small>
                                        </div>
                                    </a>
                                    
                                    <a href="?a=alterar_password_admin" class="btn btn-success action-btn d-flex align-items-center">
                                        <i class="fas fa-key me-3"></i>
                                        <div class="text-start">
                                            <div class="fw-semibold">Alterar senha</div>
                                            <small class="opacity-75">Mantenha sua conta segura</small>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Footer info -->
                                <div class="mt-4 pt-3 border-top">
                                    <div class="bg-white rounded p-3">
                                        <div class="d-flex align-items-center text-muted mb-2">
                                            <i class="fas fa-shield-alt me-2 text-success"></i>
                                            <small>Último acesso:</small>
                                        </div>
                                        <div class="fw-semibold">
                                            <?php 
                                            date_default_timezone_set('Africa/Luanda');
                                            echo date('d/m/Y H:i');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</body>
</html>