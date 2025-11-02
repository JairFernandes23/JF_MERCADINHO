<?php 
    use core\classes\Store;  // calcula o numero de produtos no carrinho 
    $total_produtos = 0; 
    if(isset($_SESSION['carrinho'])){
        foreach($_SESSION['carrinho'] as $quantidade){
            $total_produtos += $quantidade;
        } 
    } 
?>

<header class="site-header">
    <div class="container">
        <nav class="main-navigation">
            <!-- LOGO DA LOJA -->
            <div class="logo-container">
                <a href="?a=inicio">
                    <img class="site-logo" src="assets/images/sistema/Logo_0.png" alt="Logo da Loja">
                </a>
            </div>
            
            <!-- LINKS DE NAVEGAÇÃO -->
            <ul class="nav-menu">
                <li><a href="?a=inicio" class="nav-link <?= isset($_GET['a']) && $_GET['a'] == 'inicio' ? 'active' : '' ?>">Início</a></li>
                <li><a href="?a=loja" class="nav-link <?= isset($_GET['a']) && $_GET['a'] == 'loja' ? 'active' : '' ?>">Loja</a></li>
                <li><a href="?a=contactos" class="nav-link <?= isset($_GET['a']) && $_GET['a'] == 'contactos' ? 'active' : '' ?>">Contatos</a></li>
            </ul>
                                    
            <!-- ACÇÕES DO USUÁRIOS -->
            <div class="user-actions">

                <!-- BOTÃO DO CARRINHO -->
                <a href="?a=carrinho" class="cart-link">
                    <div class="cart-icone">  
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-cart4" viewBox="0 0 576 512"><path d="M0 24C0 10.7 10.7 0 24 0L69.5 
                             0c22 0 41.5 12.8 50.6 32l411 0c26.3 0 45.5 25 38.6 50.4l-41 152.3c-8.5 31.4-37 53.3-69.5 53.3l-288.5 0 5.4 28.5c2.2 11.3 12.1 19.5 23.6 19.5L488 336c13.3 0 24 10.7 
                            24 24s-10.7 24-24 24l-288.3 0c-34.6 0-64.3-24.6-70.7-58.5L77.4 54.5c-.7-3.8-4-6.5-7.9-6.5L24 48C10.7 48 0 37.3 0 24zM128 464a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm336-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                        </svg>
                        <span class="cart-badge" id="carrinho"><?= $total_produtos == 1 ? '' : $total_produtos ?></span>
                    </div>
                </a>
                
                
                <!-- BOTÃO DE FAVORITOS -->
                <?php if(Store::clienteLogado()): ?>
                    <?php 
                        // Contar favoritos
                        $produtos_model = new core\models\Produtos();
                        $total_favoritos = $produtos_model->contar_favoritos($_SESSION['cliente']);
                    ?>
                    
                    <a href="?a=favoritos" class="nav-link-favoritos">
                        <div class="favoritos-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z"/>
                            </svg>
                            <span class="favoritos-badge" id="badge-favoritos" style="<?= $total_favoritos > 0 ? '' : 'display: none;' ?>">
                                <?= $total_favoritos > 99 ? '99+' : $total_favoritos ?>
                            </span>
                        </div>
                        <span class="nav-link-text"></span>
                    </a>
                <?php endif; ?>

                <!-- CAIXA DO USUÁRIO -->
                <?php if(Store::clienteLogado()): ?>
                    <div class="user-dropdown">
                        <button class="user-dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="user-avatar" src="assets/images/sistema/utilizador.png" alt="Avatar do utilizador">
                            <span class="user-name"><?= $_SESSION['nome_cliente'] ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu user-dropdown-menu" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="?a=perfil">Meu Perfil</a></li>
                            <li><a class="dropdown-item" href="?a=minhas_promocoes">Promoções</a></li>
                            <li><a class="dropdown-item" href="?a=historico_encomendas">Historico de Encomendas</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item logout" href="?a=logout">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                <span>Terminar Sessão</span>
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="?a=login" class="login-button">Iniciar Sessão</a>
                <?php endif; ?>
            </div>


            <!-- MENU HAMBURGER -->
            <button class="mobile-menu-toggle" aria-label="Menu">
                <span class="hamburger-icon"></span>
            </button>

        </nav>
    </div>
</header>

