<body>
    <div class="overlay" id="overlay"></div>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="?a=inicio"><img class="logo" src="../../public/assets/images/sistema/Logo_0.png" alt="Logo"></a>
            <button class="toggle-btn" id="toggle-btn">
                <i class="fas fa-chevron-left" id="toggle-icon"></i>
            </button>
        </div>
        
        <ul class="menu-items">
            <li><a href="?a=inicio" class="nav-link <?= (isset($_GET['a']) && $_GET['a'] == 'inicio') || !isset($_GET['a']) ? 'active' : '' ?>"><i class="fas fa-home"></i> <span>Início</span></a></li>
            <li><a href="?a=perfil_admin" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['perfil_admin', 'alterar_dados_admin', 'alterar_password_admin']) ? 'active' : '' ?>"><i class="fas fa-user-edit"></i> <span>Editar perfil</span></a></li>
            <li><a href="?a=lista_admins" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_admins', 'adicionar_admin', 'editar_admin']) ? 'active' : '' ?>"><i class="fas fa-users"></i> <span>Administradores</span></a></li>
            <li><a href="?a=perfil_produtos" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['perfil_produtos', 'adicionar_produtos', 'editar_produtos']) ? 'active' : '' ?>"><i class="fas fa-box"></i> <span>Produtos</span></a></li>
            
            <!-- DROPDOWN DE PROMOÇÕES -->
            <li>
                <a class="nav-link link_novo <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_promocoes', 'adicionar_promocao', 'editar_promocao', 'compras_promocionais', 'graficos_compras_promocionais']) ? 'active' : '' ?>" 
                   href="##" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#collapsePromocoes" 
                   aria-expanded="<?= isset($_GET['a']) && in_array($_GET['a'], ['lista_promocoes', 'adicionar_promocao', 'editar_promocao', 'compras_promocionais', 'graficos_compras_promocionais']) ? 'true' : 'false' ?>" 
                   aria-controls="collapsePromocoes">
                    <i class="fas fa-tags"></i>
                    <span>Promoções</span>
                    <?php 
                    // Mostrar badge com total de promoções ativas
                    $ADMIN = new \core\models\AdminModel();
                    $total_promo = $ADMIN->total_promocoes_ativas();
                    if($total_promo > 0): 
                    ?>
                        <span class="badge bg-danger ms-2"><?= $total_promo ?></span>
                    <?php endif; ?>
                </a>
                <div id="collapsePromocoes" 
                     class="collapse <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_promocoes', 'adicionar_promocao', 'editar_promocao', 'compras_promocionais', 'graficos_compras_promocionais']) ? 'show' : '' ?>" 
                     aria-labelledby="headingPromocoes" 
                     data-bs-parent="#accordionSidebar">
                    <div class="bg-black py-2 collapse-inner ">
                        <a class="collapse-item nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_promocoes', 'adicionar_promocao', 'editar_promocao']) ? 'active' : '' ?>" href="?a=lista_promocoes">
                            <i class="fas fa-list"></i> Lista de Promoções
                        </a>
                        <a class="collapse-item nav-link <?= isset($_GET['a']) && $_GET['a'] == 'compras_promocionais' ? 'active' : '' ?>" href="?a=compras_promocionais">
                            <i class="fas fa-shopping-bag"></i> Compras Promocionais
                        </a>
                    </div>
                </div>
            </li>
            
            <li><a href="?a=lista_clientes" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_clientes', 'detalhe_cliente', 'editar_cliente', 'cliente_historico_encomendas']) ? 'active' : '' ?>"><i class="fas fa-user-friends"></i> <span>Clientes</span></a></li>
            <li><a href="?a=lista_encomendas" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_encomendas', 'detalhe_encomenda']) ? 'active' : '' ?>"><i class="fas fa-shopping-cart"></i> <span>Encomendas</span></a></li>
            <li><a href="?a=lista_favoritos" class="nav-link <?= isset($_GET['a']) && in_array($_GET['a'], ['lista_favoritos','detalhe_favorito', 'favoritos_por_cliente']) ? 'active' : '' ?>"><i class="fas fa-heart"></i> <span>Favoritos</span></a></li>
            
            <!-- DROPDOWN DE ESTATÍSTICAS -->
            <li>
                <a class="nav-link link_novo <?= isset($_GET['a']) && in_array($_GET['a'], ['estatisticas_encomendas', 'estatisticas_promocoes', 'graficos']) ? 'active' : '' ?>" 
                   href="##" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#collapseStats" 
                   aria-expanded="<?= isset($_GET['a']) && in_array($_GET['a'], ['estatisticas_encomendas', 'estatisticas_promocoes', 'graficos']) ? 'true' : 'false' ?>" 
                   aria-controls="collapseStats">
                    <i class="fas fa-chart-bar"></i>
                    <span>Estatísticas</span>
                </a>
                <div id="collapseStats" 
                     class="collapse <?= isset($_GET['a']) && in_array($_GET['a'], ['estatisticas_encomendas', 'estatisticas_promocoes', 'graficos']) ? 'show' : '' ?>" 
                     aria-labelledby="headingStats" 
                     data-bs-parent="#accordionSidebar">
                    <div class="bg-black py-2 collapse-inner">
                        <a class="collapse-item nav-link <?= isset($_GET['a']) && $_GET['a'] == 'estatisticas_encomendas' ? 'active' : '' ?>" href="?a=estatisticas_encomendas">
                            <i class="fas fa-chart-line"></i> Encomendas
                        </a>
                        <a class="collapse-item nav-link <?= isset($_GET['a']) && $_GET['a'] == 'estatisticas_promocoes' ? 'active' : '' ?>" href="?a=estatisticas_promocoes">
                            <i class="fas fa-tags"></i> Promoções
                        </a>
                        <a class="collapse-item nav-link <?= isset($_GET['a']) && $_GET['a'] == 'graficos' ? 'active' : '' ?>" href="?a=graficos">
                            <i class="fas fa-chart-pie"></i> Gráficos Gerais
                        </a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    
    <div class="content" id="content">
        <div class="header">
            <button class="mobile-menu" id="mobile-menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const toggleBtn = document.getElementById('toggle-btn');
            const toggleIcon = document.getElementById('toggle-icon');
            const mobileMenu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('overlay');
            
            // Toggle sidebar on desktop
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                content.classList.toggle('content-expanded');
                
                if (sidebar.classList.contains('sidebar-collapsed')) {
                    toggleIcon.classList.remove('fa-chevron-left');
                    toggleIcon.classList.add('fa-chevron-right');
                } else {
                    toggleIcon.classList.remove('fa-chevron-right');
                    toggleIcon.classList.add('fa-chevron-left');
                }
            });
            
            // Toggle sidebar on mobile
            mobileMenu.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
            
            // Close sidebar when clicking overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    overlay.classList.remove('active');
                    sidebar.classList.remove('active');
                }
            });
        });
    </script>
</body>