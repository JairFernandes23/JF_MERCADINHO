<?php

namespace core\controllers;

use core\classes\Database;
use core\classes\EnviarEmail;
use core\classes\Store;
use core\classes\PDF;
use core\models\Clientes;
use core\models\Encomendas;
use core\models\Produtos;

class Main
{

    // ===========================================================
    public function index(){
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'inicio',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function loja(){
        $produtos = new Produtos();

        // Categoria selecionada
        $c = 'todos';
        if(isset($_GET['c'])){
            $c = $_GET['c'];
        }

        // Parâmetros de paginação e busca
        $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        $limite = 16;
        $ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'nome_asc';
        $termo_busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
        
        // NOVO: Filtro de promoção
        $apenas_promocao = isset($_GET['promocao']) && $_GET['promocao'] === '1';

        // Buscar produtos com filtros aplicados
        $lista_produtos = $produtos->lista_produtos_com_promocoes(
            $c === 'todos' ? null : $c, 
            $limite, 
            $pagina,
            $ordem,
            $termo_busca,
            $apenas_promocao  // NOVO parâmetro
        );
        
        $lista_categorias = $produtos->lista_categorias();
        
        // Produtos em destaque (promoções)
        $produtos_em_promocao = $produtos->listar_produtos_em_promocao(6);
        
        // Calcular total de páginas com filtro de promoção
        $total_paginas = $produtos->lista_paginas($limite, $c === 'todos' ? null : $c, $termo_busca, $apenas_promocao);

        $dados = [
            'produtos' => $lista_produtos,
            'categorias' => $lista_categorias,
            'produtos_em_promocao' => $produtos_em_promocao,
            'total_paginas' => $total_paginas,
            'apenas_promocao' => $apenas_promocao  // NOVO: passar para view
        ];

        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'loja',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }
    
    // ===========================================================
    public function contactos(){

        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'contactos',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function novo_cliente(){

        // verifica se já existe sessão aberta
        if (Store::clienteLogado()) {
            $this->index();
            return;
        }

        // apresenta o layout para criar um novo utilizador
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'criar_cliente',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function criar_cliente(){

        // verifica se já existe sessao
        if (Store::clienteLogado()) {
            $this->index();
            return;
        }

        // verifica se houve submissão de um formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // verifica se senha 1 = senha 2
        if ($_POST['text_senha_1'] !== $_POST['text_senha_2']) {

            // as passwords são diferentes
            $_SESSION['erro'] = 'As senhas não estão iguais.';
            $this->novo_cliente();
            return;
        }

        // verifica na base de dados se existe cliente com mesmo email
        $cliente = new Clientes();

        if ($cliente->verificar_email_existe($_POST['text_email'])) {

            $_SESSION['erro'] = 'Já existe uma conta com este e-mail';
            $this->novo_cliente();
            return;
        }

        // inserir novo cliente na base de dados e devolver o purl
        $email_cliente = strtolower(trim($_POST['text_email']));
        $purl = $cliente->registar_cliente();

        // envio do email para o cliente
        $email = new EnviarEmail();
        $resultado = $email->enviar_email_confirmacao_novo_cliente($email_cliente, $purl);

        if ($resultado) {

            // apresenta o layout para informar o envio do email
            Store::Layout([
                'layouts/html_header',
                'layouts/header',
                'criar_cliente_sucesso',
                'layouts/footer',
                'layouts/html_footer',
            ]);
            return;
        } else {
            echo 'Aconteceu um erro';
        }
    }

    // ===========================================================
    public function confirmar_email(){

        // verifica se já existe sessao
        if (Store::clienteLogado()) {
            $this->index();
            return;
        }

        // verificar se existe na query string um purl
        if (!isset($_GET['purl'])) {
            $this->index();
            return;
        }

        $purl = $_GET['purl'];

        // verifica se o purl é válido
        if (strlen($purl) != 12) {
            $this->index();
            return;
        }

        $cliente = new Clientes();
        $resultado = $cliente->validar_email($purl);

        if ($resultado) {

            // apresenta o layout para informar a conta foi confirmada com sucesso
            Store::Layout([
                'layouts/html_header',
                'layouts/header',
                'conta_confirmada_sucesso',
                'layouts/footer',
                'layouts/html_footer',
            ]);
            return;
        } else {

            // redirecionar para a página inicial
            Store::redirect();
        }
    }

    // ===========================================================
    public function login(){

        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // apresentação do formulário de login
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'login_frm',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function login_submit(){

        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verifica se foi efetuado o post do formulário de login
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect();
            return;
        }

        // validar se os campos vieram corretamente preenchidos
        if (
            !isset($_POST['text_usuario']) ||
            !isset($_POST['text_senha']) ||
            !filter_var(trim($_POST['text_usuario']), FILTER_VALIDATE_EMAIL)
        ) {
            // erro de preenchimento do formulário
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('login');
            return;
        }

        // prepara os dados para o model
        $usuario = trim(strtolower($_POST['text_usuario']));
        $senha = trim($_POST['text_senha']);

        // carrega o model e verifica se login é válido
        $cliente = new Clientes();
        $resultado = $cliente->validar_login($usuario, $senha);

        // analisa o resultado
        if(is_bool($resultado)){

            // login inválido
            $_SESSION['erro'] = 'E-mail ou senha incorretos';
            Store::redirect('login');
            return;

        } else {

            // login válido. Coloca os dados na sessão
            $_SESSION['cliente'] = $resultado->id_cliente;
            $_SESSION['usuario'] = $resultado->email;
            $_SESSION['nome_cliente'] = $resultado->nome_completo;

            // redirecionar para o local correto
            if(isset($_SESSION['tmp_carrinho'])){

                // remove a variável temporária da sessão
                unset($_SESSION['tmp_carrinho']);

                // redireciona para resumo da encomenda
                Store::redirect('finalizar_encomenda_resumo');

            } else {

                // redirectionamento para a loja
                Store::redirect();
            }
        }
    }

    // ===========================================================
    public function logout(){

        // remove as variáveis da sessão
        unset($_SESSION['cliente']);
        unset($_SESSION['usuario']);
        unset($_SESSION['nome_cliente']);

        // redireciona para o início da loja
        Store::redirect();
    }


    // ===========================================================
    //                          PERFIL DO USUÁRIO
    // ===========================================================
    public function perfil(){
        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }
        
        // buscar informações do client
        $cliente = new Clientes();
        $encomendas = new Encomendas(); // Presumindo que existe uma classe Encomendas
            
        $dtemp = $cliente->buscar_dados_cliente($_SESSION['cliente']);
        
        // Buscar o histórico de encomendas do cliente
        $historico_encomendas = $encomendas->buscar_historico_encomendas($_SESSION['cliente']);
        
        $dados_cliente = [
            'Email' => $dtemp->email,
            'Morada' => $dtemp->morada,
            'Cidade' => $dtemp->cidade,
            'Telefone' => $dtemp->telefone,
            'Data de criação' => $dtemp->criado_em
        ];
        
        $dados = [
            'dados_cliente' => $dados_cliente,
            'historico_encomendas' => $historico_encomendas // Passar histórico de encomendas para a view
        ];
        
        // apresentação da página de perfil
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'perfil',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function alterar_dados_pessoais(){
        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // vai buscar os dados pessoais
        $cliente = new Clientes();
        $dados = [
            'dados_pessoais' => $cliente->buscar_dados_cliente($_SESSION['cliente'])
        ];

        // apresentação da página de perfil
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'alterar_dados_pessoais',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function alterar_dados_pessoais_submit(){
        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect();
            return;
        }

        // validar dados
        $email = trim(strtolower($_POST['text_email']));
        $nome_completo = trim($_POST['text_nome_completo']);
        $morada = trim($_POST['text_morada']);
        $cidade = trim($_POST['text_cidade']);
        $telefone = trim($_POST['text_telefone']);

        // validar se é email válido
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $_SESSION['erro'] = "Endereço de email inválido.";
            $this->alterar_dados_pessoais();
            return;
        }

        // validar rapidamente os restantes campos
        if(empty($nome_completo) || empty($morada) || empty($cidade)){
            $_SESSION['erro'] = "Preencha corretamente o formulário.";
            $this->alterar_dados_pessoais();
            return;
        }

        // validar se este email já existe noutra conta de cliente
        $cliente = new Clientes();
        $existe_noutra_conta = $cliente->verificar_se_email_existe_noutra_conta($_SESSION['cliente'], $email);
        if($existe_noutra_conta){
            $_SESSION['erro'] = "Este e-mail já está cadastrado";
            $this->alterar_dados_pessoais();
            return;
        }

        // atualizar os dados do cliente na base de dados
        $cliente->atualizar_dados_cliente($email, $nome_completo, $morada, $cidade, $telefone);

        // atualizar os dados do cliente na sessao
        $_SESSION['usuario'] = $email;
        $_SESSION['nome_cliente'] = $nome_completo;

        // redirecionar para a página do perfil
        Store::redirect('perfil');
    }

    // ===========================================================
    public function alterar_password(){
        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // apresentação da página de alteração da password
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'alterar_password',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function alterar_password_submit(){
        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect();
            return;
        }

        // validar dados
        $senha_atual = trim($_POST['text_senha_atual']);
        $nova_senha = trim($_POST['text_nova_senha']);
        $repetir_nova_senha = trim($_POST['text_repetir_nova_senha']);

        // Validar tamanho mínimo da senha
        if(strlen($nova_senha) < 6) {
            $_SESSION['erro'] = "A nova senha deve ter pelo menos 6 caracteres.";
            $this->alterar_password();
            return;
        }

        // Verificar complexidade da senha (opcional - você pode personalizar essa validação)
        if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $nova_senha)) {
            $_SESSION['erro'] = "A nova senha deve conter pelo menos uma letra maiúscula, uma letra minúscula e um número.";
            $this->alterar_password();
            return;
        }

        // Verificar se a nova senha e a confirmação coincidem
        if($nova_senha !== $repetir_nova_senha) {
            $_SESSION['erro'] = "As senhas não coincidem. Por favor, digite a mesma senha em ambos os campos.";
            $this->alterar_password();
            return;
        }

        // Verificar se a senha atual está correta
        $cliente = new Clientes();
        if(!$cliente->ver_se_senha_esta_correta($_SESSION['cliente'], $senha_atual)) {
            $_SESSION['erro'] = "A senha atual está incorreta. Por favor, verifique e tente novamente.";
            $this->alterar_password();
            return;
        }

        // Verificar se a nova senha é diferente da senha atual
        if($senha_atual === $nova_senha) {
            $_SESSION['erro'] = "A nova senha deve ser diferente da senha atual.";
            $this->alterar_password();
            return;
        }


        // atualizar a nova senha
        $cliente->atualizar_a_nova_senha($_SESSION['cliente'], $nova_senha);

        // redirecionar para a página do perfil
        Store::redirect('perfil');
    }

    // ===========================================================
    public function historico_encomendas(){
        // Verificar se existe cliente logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }
        
        // Configuração da paginação
        $itens_por_pagina = 7;
        $pagina_atual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
        if ($pagina_atual < 1) $pagina_atual = 1;
        
        // Buscar parâmetros de pesquisa
        $termo_pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
        $filtro_estado = isset($_GET['estado']) ? trim($_GET['estado']) : '';
        
        // Iniciar o objeto de encomendas
        $encomendas = new Encomendas();
        
        // Buscar o total de encomendas e as encomendas paginadas com base nos filtros
        $resultado = $encomendas->buscar_encomendas_paginadas(
            $_SESSION['cliente'], 
            $pagina_atual, 
            $itens_por_pagina, 
            $termo_pesquisa, 
            $filtro_estado
        );
        
        // Buscar todas as encomendas para estatísticas (sem paginação)
        $historico_encomendas = $encomendas->buscar_historico_encomendas($_SESSION['cliente']);
        
        // Apresenta a página de histórico de encomendas
        $dados = [
            'historico_encomendas' => $historico_encomendas,
            'encomendas_paginadas' => $resultado['encomendas'],
            'total_encomendas' => $resultado['total'],
            'pagina_atual' => $pagina_atual,
            'total_paginas' => $resultado['total_paginas']
        ];
        
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'historico_encomendas',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function historico_encomendas_detalhe(){

        // verifica se existe um utilizador logado
        if(!Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verificar se veio indicado um id_encomenda (encriptado)
        if(!isset($_GET['id'])){
            Store::redirect();
            return;
        }

        $id_encomenda = null;

        // verifica se o id_encomenda é uma string com 32 caracteres
        if(strlen($_GET['id']) != 32){
            Store::redirect();
            return;
        } else {
            $id_encomenda = Store::aesDesencriptar($_GET['id']);
            if(empty($id_encomenda)){
                Store::redirect();
                return;
            }
        }

        // verifica se a encomenda pertence a este cliente
        $encomendas = new Encomendas();
        $resultado = $encomendas->verificar_encomenda_cliente($_SESSION['cliente'], $id_encomenda);
        if(!$resultado){
            Store::redirect();
            return;
        }

        // vamos buscar os dados de detalhe da encomenda.
        $detalhe_encomenda = $encomendas->detalhes_de_encomenda($_SESSION['cliente'], $id_encomenda);

        // calcular o valor total da encomenda COM promoções
        $total = 0;
        foreach($detalhe_encomenda['produtos_encomenda'] as $produto){
            // Usar preço com desconto se houver promoção, senão usar preço normal
            $preco_final = $produto->tem_promocao ? $produto->preco_com_desconto : $produto->preco_unidade;
            $total += ($produto->quantidade * $preco_final);
        }

        $data = [
            'dados_encomenda' => $detalhe_encomenda['dados_encomenda'],
            'produtos_encomenda' => $detalhe_encomenda['produtos_encomenda'],
            'total_encomenda' => $total
        ];

        // vamos apresentar a nova view com esses dados.
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'encomenda_detalhe',
            'layouts/footer',
            'layouts/html_footer',
        ], $data);
    }

    // ===========================================================
    public function pagamento(){
        // simulação do webhook do getaway de pagamento

        
        // verificar se o código da encomenda veio indicado
        $codigo_encomenda = '';
        if(!isset($_GET['cod'])){
            return;
        } else {
            $codigo_encomenda = $_GET['cod'];
        }

        // verificar se existe o código ativo (PENDENTE)
        $encomenda = new Encomendas();
        $resultado = $encomenda->efetuar_pagamento($codigo_encomenda);

        echo (int)$resultado;
    }


    // ===========================================================
    //                              FAVORITOS
    // ===========================================================
    public function favoritos() {
        // Verificar se existe cliente logado
        if (!Store::clienteLogado()) {
            Store::redirect('login');
            return;
        }
        
        $produtos = new Produtos();
        $lista_favoritos = $produtos->listar_favoritos($_SESSION['cliente']);
        $total_favoritos = $produtos->contar_favoritos($_SESSION['cliente']);
        
        $dados = [
            'favoritos' => $lista_favoritos,
            'total_favoritos' => $total_favoritos
        ];
        
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'favoritos',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function adicionar_favorito() {
        // Verificar se existe cliente logado
        if (!Store::clienteLogado()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'É necessário fazer login para adicionar favoritos',
                'redirect' => 'login'
            ]);
            return;
        }
        
        // Verificar se veio o ID do produto
        if (!isset($_GET['id'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Produto não especificado'
            ]);
            return;
        }
        
        $id_produto = (int)$_GET['id'];
        $id_cliente = $_SESSION['cliente'];
        
        $produtos = new Produtos();
        $resultado = $produtos->adicionar_favorito($id_cliente, $id_produto);
        
        echo json_encode($resultado);
    }

    // ===========================================================
    public function remover_favorito() {
        // Verificar se existe cliente logado
        if (!Store::clienteLogado()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'É necessário fazer login'
            ]);
            return;
        }
        
        // Verificar se veio o ID do produto
        if (!isset($_GET['id'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Produto não especificado'
            ]);
            return;
        }
        
        $id_produto = (int)$_GET['id'];
        $id_cliente = $_SESSION['cliente'];
        
        $produtos = new Produtos();
        $resultado = $produtos->remover_favorito($id_cliente, $id_produto);
        
        echo json_encode($resultado);
    }

    // ===========================================================
    public function contar_favoritos_ajax() {
        // Verificar se existe cliente logado
        if (!Store::clienteLogado()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Cliente não logado',
                'total' => 0
            ]);
            return;
        }
        
        $produtos = new Produtos();
        $total = $produtos->contar_favoritos($_SESSION['cliente']);
        
        echo json_encode([
            'status' => 'success',
            'total' => $total
        ]);
    }


    // ===========================================================
    //                     RECUPERAÇÃO DA SENHA DO USUÁRIO
    // ===========================================================

    public function recuperar_senha_submit(){
        
        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verifica se foi efetuado o post do formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('login');
            return;
        }

        // validar se o campo email foi preenchido
        if (!isset($_POST['email_recuperacao']) || empty(trim($_POST['email_recuperacao']))) {
            $_SESSION['erro_recuperacao'] = 'Por favor, digite seu email.';
            Store::redirect('login');
            return;
        }

        // validar formato do email
        $email = trim(strtolower($_POST['email_recuperacao']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro_recuperacao'] = 'Por favor, digite um email válido.';
            Store::redirect('login');
            return;
        }

        // carrega o model e solicita a recuperação de senha
        $cliente = new Clientes();
        $resultado = $cliente->solicitar_recuperacao_senha($email);

        if ($resultado) {
            
            // enviar email de recuperação
            $email = new EnviarEmail();
            $email_enviado = $email->enviar_email_recuperacao_senha(
                $resultado['email'], 
                $resultado['nome'], 
                $resultado['token']
            );

            if ($email_enviado) {
                $_SESSION['sucesso_recuperacao'] = 'Link de recuperação enviado para seu email. Verifique sua caixa de entrada.';
            } else {
                $_SESSION['erro_recuperacao'] = 'Erro ao enviar email. Tente novamente mais tarde.';
            }
            
        } else {
            
            // Por segurança, sempre mostrar mensagem de sucesso mesmo se email não existir
            // Isso evita que atacantes descubram quais emails estão cadastrados
            //$_SESSION['erro_recuperacao'] = 'Se este email estiver cadastrado, você receberá um link de recuperação.';
            $_SESSION['erro_recuperacao'] = 'Este email não está cadastrado em nosso sistema.';

        }

        // redireciona para a página de login
        Store::redirect('login');
    }

    public function redefinir_senha(){
        
        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verificar se o token foi fornecido
        if (!isset($_GET['token']) || empty($_GET['token'])) {
            $_SESSION['erro'] = 'Link de recuperação inválido.';
            Store::redirect('login');
            return;
        }

        $token = $_GET['token'];

        // validar o token
        $cliente = new Clientes();
        $resultado = $cliente->validar_token_recuperacao($token);

        if (!$resultado) {
            $_SESSION['erro'] = 'Link de recuperação inválido ou expirado.';
            Store::redirect('login');
            return;
        }

        // apresentar o formulário de redefinição de senha
        $dados = [
            'token' => $token
        ];

        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'redefinir_senha',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    public function redefinir_senha_submit(){
    
        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect();
            return;
        }

        // verifica se foi efetuado o post do formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('login');
            return;
        }

        // validar se os campos foram preenchidos
        if (!isset($_POST['token']) || !isset($_POST['nova_senha']) || !isset($_POST['confirmar_senha'])) {
            $_SESSION['erro'] = 'Dados incompletos.';
            Store::redirect('login');
            return;
        }

        $token = $_POST['token'];
        $nova_senha = trim($_POST['nova_senha']);
        $confirmar_senha = trim($_POST['confirmar_senha']);

        // validações
        if (empty($nova_senha) || empty($confirmar_senha)) {
            $_SESSION['erro_redefinicao'] = 'Por favor, preencha todos os campos.';
            // CORREÇÃO: Usar $_GET para redirecionar corretamente
            header('Location: ?a=redefinir_senha&token=' . urlencode($token));
            exit();
        }

        if (strlen($nova_senha) < 6) {
            $_SESSION['erro_redefinicao'] = 'A senha deve ter pelo menos 6 caracteres.';
            // CORREÇÃO: Usar $_GET para redirecionar corretamente
            header('Location: ?a=redefinir_senha&token=' . urlencode($token));
            exit();
        }

        // Verificar complexidade da senha (mesmo padrão usado em alterar_password_submit)
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $nova_senha)) {
            $_SESSION['erro_redefinicao'] = 'A nova senha deve conter pelo menos uma letra maiúscula, uma letra minúscula e um número.';
            // CORREÇÃO: Usar $_GET para redirecionar corretamente
            header('Location: ?a=redefinir_senha&token=' . urlencode($token));
            exit();
        }

        if ($nova_senha !== $confirmar_senha) {
            $_SESSION['erro_redefinicao'] = 'As senhas não coincidem.';
            // CORREÇÃO: Usar $_GET para redirecionar corretamente
            header('Location: ?a=redefinir_senha&token=' . urlencode($token));
            exit();
        }

        // processar a redefinição
        $cliente = new Clientes();
        $sucesso = $cliente->redefinir_senha($token, $nova_senha);

        if ($sucesso) {
            $_SESSION['sucesso'] = 'Senha redefinida com sucesso! Faça login com sua nova senha.';
            Store::redirect('login');
        } else {
            $_SESSION['erro_redefinicao'] = 'Link inválido ou expirado. Solicite uma nova recuperação.';
            Store::redirect('login');
        }
    }


    // ===========================================================
    //           HISTÓRICO DE PROMOÇÕES DO CLIENTE
    // ===========================================================

    public function minhas_promocoes(){
        // Verificar se existe cliente logado
        if(!Store::clienteLogado()) {
            Store::redirect('login');
            return;
        }
        
        $admin = new \core\models\AdminModel();
        
        // Processar filtros
        $filtro_periodo = isset($_GET['periodo']) ? $_GET['periodo'] : 'todos';
        $data_inicio = null;
        $data_fim = null;
        
        switch($filtro_periodo) {
            case 'mes_atual':
                $data_inicio = date('Y-m-01');
                $data_fim = date('Y-m-t');
                break;
            case 'ultimos_3_meses':
                $data_inicio = date('Y-m-d', strtotime('-3 months'));
                $data_fim = date('Y-m-d');
                break;
            case 'ano_atual':
                $data_inicio = date('Y-01-01');
                $data_fim = date('Y-12-31');
                break;
            default:
                // Todos - sem filtro
                break;
        }
        
        // Buscar histórico de promoções do cliente com filtros
        $historico_promocoes = $admin->historico_promocoes_cliente($_SESSION['cliente']);
        
        // Aplicar filtros de data no PHP se necessário
        if($data_inicio && $data_fim) {
            $historico_promocoes = array_filter($historico_promocoes, function($promo) use ($data_inicio, $data_fim) {
                $data_compra = date('Y-m-d', strtotime($promo->data_compra));
                return $data_compra >= $data_inicio && $data_compra <= $data_fim;
            });
        }
        
        // Buscar estatísticas de economia com filtros
        $economia_total = $admin->economia_total_cliente($_SESSION['cliente'], $data_inicio, $data_fim);
        
        // Calcular estatísticas adicionais
        $total_compras_promocionais = count($historico_promocoes);
        $produtos_unicos = [];
        $economia_por_mes = [];
        
        foreach($historico_promocoes as $promocao){
            // Produtos únicos
            if(!in_array($promocao->id_produto, $produtos_unicos)){
                $produtos_unicos[] = $promocao->id_produto;
            }
            
            // Economia por mês
            $mes = date('Y-m', strtotime($promocao->data_compra));
            if(!isset($economia_por_mes[$mes])){
                $economia_por_mes[$mes] = 0;
            }
            $economia_por_mes[$mes] += $promocao->valor_economizado;
        }
        
        $dados = [
            'historico_promocoes' => $historico_promocoes,
            'economia_total' => $economia_total,
            'total_compras_promocionais' => $total_compras_promocionais,
            'produtos_unicos_promocao' => count($produtos_unicos),
            'economia_por_mes' => $economia_por_mes
        ];
        
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'minhas_promocoes',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function detalhe_promocao_comprada(){
        // Verificar se existe cliente logado
        if(!Store::clienteLogado()) {
            Store::redirect('login');
            return;
        }
        
        // Verificar se veio o ID
        if(!isset($_GET['id'])){
            Store::redirect('minhas_promocoes');
            return;
        }
        
        $id = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id)){
            Store::redirect('minhas_promocoes');
            return;
        }
        
        $admin = new \core\models\AdminModel();
        
        // Buscar detalhes da compra promocional
        $filtros = [
            'id_cliente' => $_SESSION['cliente']
        ];
        
        // Tentar buscar por id_promocao_cliente primeiro
        $compras = $admin->listar_compras_promocionais($filtros);
        
        // Filtrar para encontrar a compra específica
        $compra = null;
        foreach($compras as $c) {
            if($c->id_produto == $id || (isset($c->id_promocao_cliente) && $c->id_promocao_cliente == $id)) {
                $compra = $c;
                break;
            }
        }
        
        if(!$compra){
            $_SESSION['erro'] = "Promoção não encontrada.";
            Store::redirect('minhas_promocoes');
            return;
        }
        
        $dados = [
            'compra_promocional' => $compra
        ];
        
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'detalhe_promocao_comprada',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function economia_promocoes_ajax(){
        // Retorna economia em formato JSON para widgets
        header('Content-Type: application/json');
        
        if(!Store::clienteLogado()) {
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Cliente não logado'
            ]);
            return;
        }
        
        try {
            $admin = new \core\models\AdminModel();
            $economia = $admin->economia_total_cliente($_SESSION['cliente']);
            
            echo json_encode([
                'sucesso' => true,
                'economia_total' => $economia->economia_total ?? 0,
                'total_compras' => $economia->total_compras ?? 0,
                'desconto_medio' => $economia->desconto_medio ?? 0
            ]);
        } catch (\Exception $e) {
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Erro ao buscar dados'
            ]);
        }
    }


    // ===========================================================
    //                          PDF
    // ===========================================================

    public function criar_pdf(){

        $pdf = new PDF();
        // definir um template de fundo
        $pdf->set_template(getcwd() . '/assets/templates_pdf/recibo.pdf');

        $pdf->set_letra_familia('Arial');
        $pdf->set_letra_tamanho('2em');
        $pdf->set_tipo_letra('bold');
        $pdf->set_cor('green');

        $pdf->set_alinhamento('center');
        $pdf->posicao_dimensao(40, 232, 715, 40);
        $pdf->escrever('esta é a nova frase no meu template');


        $pdf->apresentar_pdf();
    }
}
