
<div class="lateral-usuario">
    <div class="container-foto">
        <img class="foto-usuario" src="assets/images/sistema/utilizador.png" alt="Foto do Perfil">
    </div>
    
    <h1 class="nome-completo"><?= $_SESSION['nome_cliente'] ?></h1>
    <div class="status-usuario">
        <i class="fas fa-circle" style="color:rgb(24, 160, 62); font-size: 13px;"></i>
        <span>Ativo agora</span>
    </div>
    
    <div class="emoji-container">
        <div class="emoji-card">
            <div class="emoji">💎</div>
            <div class="emoji-label">Qualidade</div>
        </div>
        
        <div class="emoji-card">
            <div class="emoji">🌟</div>
            <div class="emoji-label">Destaque</div>
        </div>
    </div>
    
    <div class="lista-menu">
        <a href="?a=perfil" class="item-menu nav-links <?= isset($_GET['a']) && $_GET['a'] == 'perfil' ? 'active' : '' ?>">
            <i class="icon-perfil fas fa-user"></i>
            Meu Perfil
        </a>
        <a href="?a=alterar_dados_pessoais" class="item-menu nav-links <?= isset($_GET['a']) && $_GET['a'] == 'alterar_dados_pessoais' ? 'active' : '' ?>">
            <i class="icon-perfil fas fa-edit"></i>
            Alterar dados pessoais
        </a>
        <a href="?a=alterar_password" class="item-menu nav-links <?= isset($_GET['a']) && $_GET['a'] == 'alterar_password' ? 'active' : '' ?>">
            <i class="icon-perfil fas fa-key"></i>
            Alterar a senha
        </a>
        <a href="?a=minhas_promocoes" class="item-menu nav-links <?= isset($_GET['a']) && $_GET['a'] == 'minhas_promocoes' ? 'active' : '' ?>">
             <i class="fas fa-tag"></i>
            Minhas promoções
        </a>
        <a href="?a=historico_encomendas" class="item-menu nav-links <?= isset($_GET['a']) && $_GET['a'] == 'historico_encomendas' ? 'active' : '' ?>">
            <i class="icon-perfil far fa-list-alt"></i>
            Historico de encomenda
        </a>
        
    </div>
</div>
