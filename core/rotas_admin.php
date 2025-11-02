<?php

// COLEÇÃO DE ROTAS DO ADMINISTRADOR
$rotas = [
    'inicio' => 'admin@index',


    // LOGIN DO ADMINISTRADOR
    'admin_login' => 'admin@admin_login',
    'admin_login_submit' => 'admin@admin_login_submit',
    'admin_logout' => 'admin@admin_logout',


    // PAGINA DO PERFIL DO ADMINISTRADOR
    'perfil_admin' => 'admin@perfil_admin',
    'alterar_dados_admin' => 'admin@alterar_dados_admin',
    'alterar_dados_admin_submit' => 'admin@alterar_dados_admin_submit',
    'alterar_password_admin' => 'admin@alterar_password_admin',
    'alterar_password_admin_submit' => 'admin@alterar_password_admin_submit',


    // PAGINA PARA VER ADMINISTRADORES EXISTENTES
    'lista_admins' => 'admin@lista_admins',
    'adicionar_admin' => 'admin@adicionar_admin',
    'adicionar_admin_submit' => 'admin@adicionar_admin_submit',
    'editar_admin' => 'admin@editar_admin',
    'editar_admin_submit' => 'admin@editar_admin_submit',
    'desativar_admin' => 'admin@desativar_admin',
    'ativar_admin' => 'admin@ativar_admin',
    'apagar_admin' => 'admin@apagar_admin',


    // PAGINA PARA VER OS PRODUTOS DISPONIVEIS NA LOJA
    'perfil_produtos' => 'admin@perfil_produtos',
    'editar_produtos' => 'admin@editar_produtos',
    'editar_produtos_submit' => 'admin@editar_produtos_submit',
    'adicionar_produtos' => 'admin@adicionar_produtos',
    'adicionar_produtos_submit' => 'admin@adicionar_produtos_submit',
    'apagar_produtos' => 'admin@apagar_produtos',


    // GERENCIAMENTO DE PROMOÇÕES
    'lista_promocoes' => 'admin@lista_promocoes',
    'adicionar_promocao' => 'admin@adicionar_promocao',
    'adicionar_promocao_submit' => 'admin@adicionar_promocao_submit',
    'editar_promocao' => 'admin@editar_promocao',
    'editar_promocao_submit' => 'admin@editar_promocao_submit',
    'desativar_promocao' => 'admin@desativar_promocao',
    'ativar_promocao' => 'admin@ativar_promocao',
    'apagar_promocao' => 'admin@apagar_promocao',


    // ✅ NOVO: GERENCIAMENTO DE COMPRAS PROMOCIONAIS
    'compras_promocionais' => 'admin@compras_promocionais',
    'detalhe_compra_promocional' => 'admin@detalhe_compra_promocional',
    'exportar_compras_promocionais' => 'admin@exportar_compras_promocionais',
    'historico_promocoes_cliente_admin' => 'admin@historico_promocoes_cliente_admin',
    'graficos_compras_promocionais' => 'admin@graficos_compras_promocionais',


    // PAGINA PARA VER CLIENTES EXISTENTES 
    'lista_clientes' => 'admin@lista_clientes',
    'detalhe_cliente' => 'admin@detalhe_cliente',
    'cliente_historico_encomendas' => 'admin@cliente_historico_encomendas',
    'editar_cliente' => 'admin@editar_cliente',
    'editar_cliente_submit' => 'admin@editar_cliente_submit',
    'desativar_cliente' => 'admin@desativar_cliente',
    'ativar_cliente' => 'admin@ativar_cliente',
    'apagar_cliente' => 'admin@apagar_cliente',


    // PAGINA PARA VER ENCOMENDAS FEITAS PELO CLIENTES
    'lista_encomendas' => 'admin@lista_encomendas',
    'detalhe_encomenda' => 'admin@detalhe_encomenda',
    'encomenda_alterar_estado' => 'admin@encomenda_alterar_estado',
    'criar_pdf_encomenda' => 'admin@criar_pdf_encomenda',
    'enviar_pdf_encomenda' => 'admin@enviar_pdf_encomenda',
    'enviar_cancelamento' => 'admin@enviar_cancelamento',
    'apagar_encomendas' => 'admin@apagar_encomendas',


    // PAGINA PARA VER FAVORITOS DOS CLIENTES
    'lista_favoritos' => 'admin@lista_favoritos',
    'detalhe_favorito' => 'admin@detalhe_favorito',
    'apagar_favorito' => 'admin@apagar_favorito',
    'favoritos_por_cliente' => 'admin@favoritos_por_cliente',
    'favoritos_por_produto' => 'admin@favoritos_por_produto',


    // PAGINA DE ESTATÍSTICAS
    'estatisticas_encomendas' => 'admin@estatisticas_encomendas',
    'exportar_estatisticas' => 'admin@exportar_estatisticas',


    // ESTATÍSTICAS DE PROMOÇÕES
    'estatisticas_promocoes' => 'admin@estatisticas_promocoes',
    'exportar_estatisticas_promocoes' => 'admin@exportar_estatisticas_promocoes',
    
    // PAGINA DE GRÁFICOS
    'graficos' => 'admin@graficos',
];


// DEFINE AÇÃO POR DEFEITO
$acao = 'inicio';

// verifica se existe a ação na query string
if(isset($_GET['a'])){

    // verifica se a ação existe nas rotas
    if(!key_exists($_GET['a'], $rotas)){
        $acao = 'inicio';
    } else {
        $acao = $_GET['a'];
    }
}

// trata a definição da rota
$partes = explode('@',$rotas[$acao]);
$controlador = 'core\\controllers\\'.ucfirst($partes[0]);
$metodo = $partes[1];

$ctr = new $controlador();
$ctr->$metodo();