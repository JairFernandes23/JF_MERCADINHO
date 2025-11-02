<?php

// COLEÇÃO DE ROTAS DO USUÁRIO
$rotas = [
    'inicio' => 'main@index',
    'loja' => 'main@loja',
    'contactos' => 'main@contactos',


    // CLIENTE
    'novo_cliente' => 'main@novo_cliente',
    'criar_cliente' => 'main@criar_cliente',
    'confirmar_email' => 'main@confirmar_email',


    //REDEFINIR SENHA
    'recuperar_senha_submit' => 'main@recuperar_senha_submit',
    'redefinir_senha' => 'main@redefinir_senha',
    'redefinir_senha_submit' => 'main@redefinir_senha_submit',


    // LOGIN
    'login' => 'main@login',
    'login_submit' => 'main@login_submit',
    'logout' => 'main@logout',


    // PERFIL CLIENTE
    'perfil' => 'main@perfil',
    'alterar_dados_pessoais' => 'main@alterar_dados_pessoais',
    'alterar_dados_pessoais_submit' => 'main@alterar_dados_pessoais_submit',
    'alterar_password' => 'main@alterar_password',
    'alterar_password_submit' => 'main@alterar_password_submit',


    // HISTORICO DE ENCOMENDAS
    'historico_encomendas' => 'main@historico_encomendas',
    'detalhe_encomenda' => 'main@historico_encomendas_detalhe',


    // PROMOÇÕES DO CLIENTE
    'minhas_promocoes' => 'main@minhas_promocoes',
    'detalhe_promocao_comprada' => 'main@detalhe_promocao_comprada',
    'economia_promocoes_ajax' => 'main@economia_promocoes_ajax',


    // CARRINHO
    'adicionar_carrinho' => 'carrinho@adicionar_carrinho',
    'diminuir_quantidade' => 'carrinho@diminuir_quantidade',
    'remover_produto_carrinho' => 'carrinho@remover_produto_carrinho',
    'limpar_carrinho' => 'carrinho@limpar_carrinho',
    'carrinho' => 'carrinho@carrinho',
    'aumentar_quantidade' => 'carrinho@aumentar_quantidade',
    'finalizar_encomenda' => 'carrinho@finalizar_encomenda',
    'finalizar_encomenda_resumo' => 'carrinho@finalizar_encomenda_resumo',
    'morada_alternativa' => 'carrinho@morada_alternativa',
    'confirmar_encomenda' => 'carrinho@confirmar_encomenda',
    'definir_horario_entrega' => 'carrinho@definir_horario_entrega',


    // FAVORITOS
    'adicionar_favorito' => 'main@adicionar_favorito',
    'remover_favorito' => 'main@remover_favorito',
    'favoritos' => 'main@favoritos',
    'contar_favoritos_ajax' => 'main@contar_favoritos_ajax',
    
    
    // PROMOÇÕES (CLIENTE) - VISUALIZAÇÃO DE PRODUTOS
    'produtos_promocao' => 'main@produtos_em_promocao',
    'obter_produto' => 'main@obter_produto_ajax',


    // PAGAMENTOS
    'pagamento' => 'main@pagamento',

    // Temp
    'pdf' => 'main@criar_pdf'
];

// define ação por defeito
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
$controlador ='core\\controllers\\'.ucfirst($partes[0]);
$metodo = $partes[1];

$ctr = new $controlador();
$ctr -> $metodo();