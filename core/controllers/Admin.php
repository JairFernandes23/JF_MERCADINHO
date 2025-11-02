<?php

namespace core\controllers;

use core\classes\Database;
use core\classes\EnviarEmail;
use core\classes\Store;
use core\classes\PDF;
use core\models\AdminModel;

class admin
{
    // ============================================================================
    //                                PAGINA DE INICIO
    // ============================================================================

    public function index(){
        // verifica se já existe sessão aberta (admin)
        if (!Store::adminLogado()) {
            Store::redirect('admin_login', true);
            return;
        }

        // verificar se existem encomendas em estado PENDENTE
        $ADMIN = new AdminModel();
        $total_encomendas_pendentes = $ADMIN->total_encomendas_pendentes();
        $total_encomendas_em_processamento = $ADMIN->total_encomendas_em_processamento();
        $total_encomendas_enviadas = $ADMIN->total_encomendas_enviadas();
        $total_encomendas_canceladas = $ADMIN->total_encomendas_canceladas();
        $total_encomendas_concluidas = $ADMIN->total_encomendas_concluidas();
        $total_de_clientes = $ADMIN->total_de_clientes();
        $total_de_produtos = $ADMIN->total_de_produtos();
        $total_de_admins = $ADMIN->total_de_admins();
        $total_de_produtos_sem_estoque = $ADMIN->total_de_produtos_sem_estoque();
        $total_de_produtos_com_estoque_baixo = $ADMIN->total_de_produtos_com_estoque_baixo();
        $total_valor_encomendas_concluidas = $ADMIN->total_valor_encomendas_concluidas();

        $data = [
            'total_encomendas_pendentes'               => $total_encomendas_pendentes,
            'total_encomendas_em_processamento'        => $total_encomendas_em_processamento,
            'total_encomendas_enviadas'                => $total_encomendas_enviadas,
            'total_encomendas_canceladas'              => $total_encomendas_canceladas,
            'total_encomendas_concluidas'              => $total_encomendas_concluidas,
            'total_de_clientes'                        => $total_de_clientes,
            'total_de_produtos'                        => $total_de_produtos,
            'total_de_produtos_sem_estoque'            => $total_de_produtos_sem_estoque,
            'total_de_produtos_com_estoque_baixo'      => $total_de_produtos_com_estoque_baixo,
            'total_valor_encomendas_concluidas'        => $total_valor_encomendas_concluidas,
            'total_de_admins'                          => $total_de_admins
        ];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/home',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }


    // ============================================================================
    //                              AUTENTICAÇÃO DO ADMIN
    // ============================================================================

    public function admin_login(){

        if (Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // apresenta o quadro de login
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/login_frm',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ]);
    }

    public function admin_login_submit(){
        // verifica se já existe um utilizador logado
        if (Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se foi efetuado o post do formulário de login do admin
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio', true);
            return;
        }

        // validar se os campos vieram corretamente preenchidos
        if (
            !isset($_POST['text_admin']) ||
            !isset($_POST['text_senha']) ||
            !filter_var(trim($_POST['text_admin']), FILTER_VALIDATE_EMAIL)
        ) {
            // erro de preenchimento do formulário
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('admin_login', true);
            return;
        }

        // prepara os dados para o model
        $admin = trim(strtolower($_POST['text_admin']));
        $senha = trim($_POST['text_senha']);

        // carrega o model e verifica se login é válido
        $admin_model = new AdminModel();
        $resultado = $admin_model->validar_login($admin, $senha);

        // analisa o resultado
        if(is_bool($resultado)){

            // login inválido
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('login', true);
            return;

        } else {

            // login válido. Coloca os dados na sessão do admin
            $_SESSION['admin'] = $resultado->id_admin;
            $_SESSION['admin_usuario'] = $resultado->usuario;

            // redirecionar para a página inicial do backoffice
            Store::redirect('inicio', true);
        }

    }

    public function admin_logout(){

        // faz o logout do admin da sessão
        unset($_SESSION['admin']);
        unset($_SESSION['admin_usuario']);

        // redirecionar para o início
        Store::redirect('inicio', true);
    }


    // ============================================================================
    //                         PAGINA PARA VER OS DADOS DO ADMIN
    // ============================================================================
    
    public function perfil_admin(){

        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // buscar informações do admin
        $admin = new AdminModel();

        $dtemp = $admin->buscar_dados_admin($_SESSION['admin']);

        $dados_admin = [
            'Email' => $dtemp->usuario,
            'Nome completo' => $dtemp->nome_admin     
        ];

        $dados = [
            'dados_admin' => $dados_admin
        ];

        // apresentação da página de perfil_admin
            Store::Layout_admin([
                'admin/layouts/html_header',
                'admin/layouts/header',
                'admin/perfil_admin',
                'admin/layouts/footer',
                'admin/layouts/html_footer',
        ], $dados);

    }

    public function alterar_dados_admin(){
        
        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar os dados do admin
        $admin = new AdminModel();
        $dados = [
            'dados_admin' => $admin->buscar_dados_admin($_SESSION['admin'])
        ];

        // apresentação da página de perfil_admin
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/alterar_dados_admin',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function alterar_dados_admin_submit(){
        // verifica se existe um admin logado
        if(!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect();
            return;
        }

        // validar dados
        $usuario = trim(strtolower($_POST['text_email']));
        $nome_admin = trim($_POST['text_nome_admin']);
        

        // validar se é email válido
        if(!filter_var($usuario, FILTER_VALIDATE_EMAIL)){
            $_SESSION['erro'] = "Endereço de email inválido.";
            $this->alterar_dados_admin();
            return;
        }

        // validar rapidamente os restantes campos
        if(empty($nome_admin)){
            $_SESSION['erro'] = "Preencha corretamente o formulário.";
            $this->alterar_dados_admin();
            return;
        }

        // validar se este email já existe noutra conta de admin
        $admin = new AdminModel();
        $existe_noutra_conta_admin = $admin->verificar_se_email_existe_noutra_conta_admin($_SESSION['admin'], $usuario);
        if($existe_noutra_conta_admin){
            $_SESSION['erro'] = "O email já pertence a outro admin.";
            $this->alterar_dados_admin();
            return;
        }

        // atualizar os dados do admin na base de dados
        $admin->atualizar_dados_admin($usuario, $nome_admin);

        // atualizar os dados do admin na sessao
        $_SESSION['usuario'] = $usuario;
        $_SESSION['nome_admin'] = $nome_admin;

        // redirecionar para a página do perfil_admin
        Store::redirect('perfil_admin', true);
    }

    public function alterar_password_admin() {
        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
        Store::redirect('inicio', true);
        return;
        }
 
        // apresentação da página de alteração da password
        Store::Layout_admin([
        'admin/layouts/html_header',
        'admin/layouts/header',
        'admin/alterar_password_admin',
        'admin/layouts/footer',
        'admin/layouts/html_footer',
        ]);
    }
 
    public function alterar_password_admin_submit() {

        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
            Store::redirect('perfil_admin', true);
            return;
        }
        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect('perfil_admin', true);
            return;
        }

        // validar dados
        $senha_atual = trim($_POST['text_senha_atual']);
        $nova_senha = trim($_POST['text_nova_senha']);
        $repetir_nova_senha = trim($_POST['text_repetir_nova_senha']);

        // validar se a nova senha vem com dados
        if(strlen($nova_senha) < 6){
            $_SESSION['erro'] = "Indique a nova senha e a repetição da nova senha.";
            $this->alterar_password_admin();
            return;
        }

        // verificar se a nova senha a a sua repetição coincidem
        if($nova_senha != $repetir_nova_senha){
            $_SESSION['erro'] = "A nova senha e a sua repetição não são iguais.";
            $this->alterar_password_admin();
            return;
        }

        // verificar se a senha atual está correta
        $admin = new AdminModel();
        if(!$admin->ver_se_senha_esta_correta_admin($_SESSION['admin'], $senha_atual)){
            $_SESSION['erro'] = "A senha atual está errada.";
            $this->alterar_password_admin();
            return;
        }

        // verificar se a nova senha é diferente da senha atual
        if($senha_atual == $nova_senha){
            $_SESSION['erro'] = "A nova senha é igual à senha atual.";
            $this->alterar_password_admin();
            return;
        }

        // atualizar a nova senha
        $admin->atualizar_a_nova_senha_admin($_SESSION['admin'], $nova_senha);

        // redirecionar para a página do perfil
        Store::redirect('perfil_admin', true);
    }

   
    // ============================================================================
    //                           PAGINA PARA VER OS PRODUTOS
    // ============================================================================

    public function perfil_produtos(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar a lista de clientes
        $ADMIN = new AdminModel();
        $produtos = $ADMIN->perfil_produtos();
        $data = [
            'produtos' => $produtos
        ];

        // apresenta a página da lista de clientes
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/perfil_produtos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function editar_produtos(){
        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Validate product ID from query string
        if(!isset($_GET['p'])){
            Store::redirect('perfil_produtos', true);
            return;
        }
        
        $id_produto = Store::aesDesencriptar($_GET['p']);
        if(empty($id_produto)){
            Store::redirect('perfil_produtos', true);
            return;
        }
        
        // vai buscar os dados do produto específico
        $admin = new AdminModel();
        $produto = $admin->buscar_produtos($id_produto);
        
        $dados = [
            'produto' => $produto
        ];
        
        // apresentação da página de edição de produto
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/editar_produtos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }
    
    public function editar_produtos_submit(){
        // verifica se existe um utilizador logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect('perfil_produtos', true);
            return;
        }
        
        // Validar o ID do produto
        if(!isset($_POST['id_produto'])){
            Store::redirect('perfil_produtos', true);
            return;
        }
        
        $id_produto = $_POST['id_produto'];
        
        // validar dados do formulário
        $categoria = trim($_POST['text_categoria'] ?? '');
        $nome_produto = trim($_POST['text_nome_produto'] ?? '');
        $preco = trim($_POST['text_preco'] ?? '');
        $stock = trim($_POST['text_stock'] ?? '');
        $visivel = trim($_POST['text_visivel'] ?? '');
        
        // Obter a imagem atual do produto
        $imagem_atual = trim($_POST['text_imagem_atual'] ?? '');
        $imagem_url = trim($_POST['text_imagem_url'] ?? '');
        
        // Validação adicional dos dados
        if(empty($nome_produto)){
            $_SESSION['erro'] = "O nome do produto é obrigatório.";
            Store::redirect('editar_produtos&p=' . Store::aesEncriptar($id_produto), true);
            return;
        }
        
        // Processar a imagem
        $imagem_final = $imagem_atual; // Por padrão, manter a imagem atual
        
        try {
            // Verificar se foi enviado um arquivo de imagem
            if (isset($_FILES['text_imagem_upload']) && $_FILES['text_imagem_upload']['error'] === UPLOAD_ERR_OK) {
                $imagem_final = $this->processarUploadImagem($_FILES['text_imagem_upload']);
            } 
            // Se não há upload, verificar se foi fornecida uma URL
                elseif (!empty($imagem_url)) {
                    $imagem_final = $imagem_url;
                }
                
            } catch (\Exception $e) {
                $_SESSION['erro'] = $e->getMessage();
                Store::redirect('editar_produtos&p=' . Store::aesEncriptar($id_produto), true);
                return;
            }
            
            // instanciar o model
            $admin = new AdminModel();
            
            // atualizar os dados do produto na base de dados
            $admin->atualizar_dados_produtos($id_produto, $categoria, $nome_produto, $imagem_final, $preco, $stock, $visivel);
            
            // Mensagem de sucesso
            $_SESSION['sucesso'] = "Produto atualizado com sucesso.";
            
            // redirecionar para a página de produtos
            Store::redirect('perfil_produtos', true);
    }
    
    private function processarUploadImagem($arquivo_upload) {
        // Definir configurações do upload
        $diretorio_upload = '../assets/images/produtos/';
        $tamanho_maximo = 5 * 1024 * 1024; // 5MB
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        // Verificar se o diretório existe, se não, criar
        if (!is_dir($diretorio_upload)) {
            if (!mkdir($diretorio_upload, 0755, true)) {
                throw new \Exception("Erro ao criar diretório para upload de imagens.");
            }
        }
        
        // Validações do arquivo
        $nome_arquivo = $arquivo_upload['name'];
        $tamanho_arquivo = $arquivo_upload['size'];
        $arquivo_temporario = $arquivo_upload['tmp_name'];
        $tipo_arquivo = $arquivo_upload['type'];
        
        // Verificar tamanho do arquivo
        if ($tamanho_arquivo > $tamanho_maximo) {
            throw new \Exception("O arquivo é muito grande. Tamanho máximo permitido: 5MB.");
        }
        
        // Verificar extensão do arquivo
        $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
        if (!in_array($extensao, $extensoes_permitidas)) {
            throw new \Exception("Tipo de arquivo não permitido. Use: " . implode(', ', $extensoes_permitidas));
        }
        
        // Verificar se é realmente uma imagem
        $info_imagem = getimagesize($arquivo_temporario);
        if ($info_imagem === false) {
            throw new \Exception("O arquivo enviado não é uma imagem válida.");
        }
        
        // Usar o nome original do arquivo
        $caminho_destino = $diretorio_upload . $nome_arquivo;
        
        // Mover o arquivo para o destino final
        if (!move_uploaded_file($arquivo_temporario, $caminho_destino)) {
            throw new \Exception("Erro ao salvar a imagem. Tente novamente.");
        }
        
        // Retornar o nome original do arquivo
        return $nome_arquivo;
    }

    public function adicionar_produtos(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
    
        // apresentação da página de adicionar produto
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/adicionar_produtos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ]);
    }
    
    public function adicionar_produtos_submit(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('perfil_produtos', true);
            return;
        }
        
        // validar dados do formulário
        $categoria = trim($_POST['text_categoria']);
        $nome_produto = trim($_POST['text_nome_produto']);
        $descricao = trim($_POST['text_descricao']);
        $preco = trim($_POST['text_preco']);
        $stock = trim($_POST['text_stock']);
        $visivel = isset($_POST['text_visivel']) ? trim($_POST['text_visivel']) : 0;
        $destaque = isset($_POST['text_destaque']) ? trim($_POST['text_destaque']) : 0;
        
        // Validação dos dados obrigatórios
        if(empty($nome_produto) || empty($categoria)) {
            $_SESSION['erro'] = "Preencha os campos obrigatórios (categoria e nome do produto).";
            Store::redirect('adicionar_produto', true);
            return;
        }
        
        // Processar upload da imagem
        $imagem = null;
        $imagem_dados = null;
        
        if (isset($_FILES['text_imagem']) && $_FILES['text_imagem']['error'] === UPLOAD_ERR_OK) {
            $arquivo = $_FILES['text_imagem'];
            
            // Validar tipo de arquivo
            $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($arquivo['type'], $tipos_permitidos)) {
                $_SESSION['erro'] = "Tipo de arquivo não permitido. Use apenas JPG, PNG, GIF ou WebP.";
                Store::redirect('adicionar_produto', true);
                return;
            }
            
            // Validar tamanho do arquivo (máximo 5MB)
            $tamanho_maximo = 5 * 1024 * 1024; // 5MB
            if ($arquivo['size'] > $tamanho_maximo) {
                $_SESSION['erro'] = "Arquivo muito grande. Tamanho máximo: 5MB.";
                Store::redirect('adicionar_produto', true);
                return;
            }
            
            // CORREÇÃO: Manter o nome original com espaços e vírgulas
            $pasta_upload = 'assets/images/produtos/';
            if (!is_dir($pasta_upload)) {
                mkdir($pasta_upload, 0755, true);
            }
            
            // Manter o nome original, removendo apenas caracteres perigosos para sistema de arquivos
            $nome_original = $arquivo['name'];
            
            // Remove apenas caracteres que podem causar problemas no sistema de arquivos
            // Mantém espaços, vírgulas, parênteses, etc.
            $caracteres_perigosos = ['/', '\\', ':', '*', '?', '"', '<', '>', '|', "\0"];
            $nome_limpo = str_replace($caracteres_perigosos, '', $nome_original);
            
            // Alternativa mais permissiva: remove apenas caracteres de controle e nulos
            // $nome_limpo = preg_replace('/[\x00-\x1f\x7f]/', '', $nome_original);
            
            // Verificar se já existe um arquivo com o mesmo nome
            $contador = 0;
            $nome_final = $nome_limpo;
            $info_arquivo = pathinfo($nome_limpo);
            $nome_sem_extensao = $info_arquivo['filename'];
            $extensao = isset($info_arquivo['extension']) ? $info_arquivo['extension'] : '';
            
            while (file_exists($pasta_upload . $nome_final)) {
                $contador++;
                if (!empty($extensao)) {
                    $nome_final = $nome_sem_extensao . ' (' . $contador . ').' . $extensao;
                } else {
                    $nome_final = $nome_sem_extensao . ' (' . $contador . ')';
                }
            }
            
            $imagem = $nome_final;
            $caminho_completo = $pasta_upload . $imagem;
            
            if (move_uploaded_file($arquivo['tmp_name'], $caminho_completo)) {
                // Imagem salva com sucesso mantendo o nome original com espaços e vírgulas
            } else {
                $_SESSION['erro'] = "Erro ao fazer upload da imagem.";
                Store::redirect('adicionar_produto', true);
                return;
            }
            
            // OPÇÃO 2: Guardar a imagem como BLOB na base de dados (descomente se preferir)
            /*
            $imagem_dados = file_get_contents($arquivo['tmp_name']);
            $imagem_nome = $arquivo['name'];
            */
        }
        
        // Instanciar o model e adicionar o produto
        $admin = new AdminModel();
        $resultado = $admin->adicionar_produtos(
            $categoria, 
            $nome_produto, 
            $descricao, 
            $imagem, // mantém o nome original com espaços e vírgulas
            $preco, 
            $stock, 
            $visivel, 
            $destaque
        );
        
        if($resultado) {
            $_SESSION['sucesso'] = "Produto adicionado com sucesso.";
        } else {
            $_SESSION['erro'] = "Ocorreu um erro ao adicionar o produto.";
            
            // Se houve erro na BD e a imagem foi salva, remove o arquivo
            if ($imagem && file_exists($pasta_upload . $imagem)) {
                unlink($pasta_upload . $imagem);
            }
        }
        
        // redirecionar para a página de produtos
        Store::redirect('perfil_produtos', true);
    }
   
    public function apagar_produtos(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_produto na query string
        if(!isset($_GET['p'])){
            Store::redirect('perfil_produtos', true);
            return;
        }

        // obtém o id_produto a partir da query string (desencriptado)
        $id_produto = Store::aesDesencriptar($_GET['p']);
        
        // verifica se o id_produto é válido
        if(empty($id_produto)){
            Store::redirect('perfil_produtos', true);
            return;
        }

        // instancia o model para operações com produtos
        $admin = new AdminModel();
        
        // executa a exclusão do produto
        $admin->apagar_produtos($id_produto);

        // mensagem de sucesso
        $_SESSION['sucesso'] = "Produto removido com sucesso.";

        // redirecionar para a lista de produtos
        Store::redirect('perfil_produtos', true);
    }


    // ============================================================================
    //                       PAGINA PARA VER AS PROMOÇÕES
    // ============================================================================

    public function lista_promocoes(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        $promocoes = $ADMIN->listar_promocoes();
        $total_promocoes_ativas = $ADMIN->total_promocoes_ativas();
        
        $dados = [
            'promocoes' => $promocoes,
            'total_promocoes_ativas' => $total_promocoes_ativas
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_promocoes',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function adicionar_promocao(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Buscar lista de produtos para o formulário
        $ADMIN = new AdminModel();
        $produtos = $ADMIN->perfil_produtos();
        
        $dados = [
            'produtos' => $produtos
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/adicionar_promocao',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function adicionar_promocao_submit(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se foi POST
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Validar dados
        $id_produto = isset($_POST['id_produto']) ? (int)$_POST['id_produto'] : 0;
        $desconto_percentual = isset($_POST['desconto_percentual']) ? (float)$_POST['desconto_percentual'] : 0;
        $data_inicio = isset($_POST['data_inicio']) ? trim($_POST['data_inicio']) : '';
        $data_fim = isset($_POST['data_fim']) ? trim($_POST['data_fim']) : '';
        
        if($id_produto <= 0 || $desconto_percentual <= 0 || empty($data_inicio) || empty($data_fim)){
            $_SESSION['erro'] = "Preencha todos os campos obrigatórios.";
            Store::redirect('adicionar_promocao', true);
            return;
        }
        
        // Adicionar promoção
        $ADMIN = new AdminModel();
        $resultado = $ADMIN->adicionar_promocao($id_produto, $desconto_percentual, $data_inicio, $data_fim);
        
        if($resultado['success']){
            $_SESSION['sucesso'] = $resultado['message'];
        } else {
            $_SESSION['erro'] = $resultado['message'];
        }
        
        Store::redirect('lista_promocoes', true);
    }

    public function editar_promocao(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID
        if(!isset($_GET['id'])){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        $id_promocao = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id_promocao)){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Buscar dados da promoção
        $ADMIN = new AdminModel();
        $promocao = $ADMIN->buscar_promocao($id_promocao);
        $produtos = $ADMIN->perfil_produtos();
        
        if(!$promocao){
            $_SESSION['erro'] = "Promoção não encontrada.";
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        $dados = [
            'promocao' => $promocao,
            'produtos' => $produtos
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/editar_promocao',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function editar_promocao_submit(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se foi POST
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Validar dados
        $id_promocao = isset($_POST['id_promocao']) ? (int)$_POST['id_promocao'] : 0;
        $desconto_percentual = isset($_POST['desconto_percentual']) ? (float)$_POST['desconto_percentual'] : 0;
        $data_inicio = isset($_POST['data_inicio']) ? trim($_POST['data_inicio']) : '';
        $data_fim = isset($_POST['data_fim']) ? trim($_POST['data_fim']) : '';
        $ativo = isset($_POST['ativo']) ? 1 : 0;
        
        if($id_promocao <= 0 || $desconto_percentual <= 0 || empty($data_inicio) || empty($data_fim)){
            $_SESSION['erro'] = "Preencha todos os campos obrigatórios.";
            Store::redirect('editar_promocao&id=' . Store::aesEncriptar($id_promocao), true);
            return;
        }
        
        // Atualizar promoção
        $ADMIN = new AdminModel();
        $resultado = $ADMIN->atualizar_promocao($id_promocao, $desconto_percentual, $data_inicio, $data_fim, $ativo);
        
        if($resultado['success']){
            $_SESSION['sucesso'] = $resultado['message'];
        } else {
            $_SESSION['erro'] = $resultado['message'];
        }
        
        Store::redirect('lista_promocoes', true);
    }

    public function desativar_promocao(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID
        if(!isset($_GET['id'])){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        $id_promocao = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id_promocao)){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Desativar promoção
        $ADMIN = new AdminModel();
        $ADMIN->desativar_promocao($id_promocao);
        
        $_SESSION['sucesso'] = "Promoção desativada com sucesso.";
        Store::redirect('lista_promocoes', true);
    }

    public function ativar_promocao(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID
        if(!isset($_GET['id'])){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        $id_promocao = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id_promocao)){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Ativar promoção
        $ADMIN = new AdminModel();
        $ADMIN->ativar_promocao($id_promocao);
        
        $_SESSION['sucesso'] = "Promoção ativada com sucesso.";
        Store::redirect('lista_promocoes', true);
    }

    public function apagar_promocao(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID
        if(!isset($_GET['id'])){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        $id_promocao = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id_promocao)){
            Store::redirect('lista_promocoes', true);
            return;
        }
        
        // Apagar promoção
        $ADMIN = new AdminModel();
        $ADMIN->apagar_promocao($id_promocao);
        
        $_SESSION['sucesso'] = "Promoção removida com sucesso.";
        Store::redirect('lista_promocoes', true);
    }


    // ============================================================================
    //             PÁGINA PARA VER COMPRAS PROMOCIONAIS CLIENTES
    // ============================================================================

    public function compras_promocionais(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter filtros
        $filtros = [];
        
        if(isset($_GET['cliente']) && !empty($_GET['cliente'])){
            $filtros['id_cliente'] = Store::aesDesencriptar($_GET['cliente']);
        }
        
        if(isset($_GET['produto']) && !empty($_GET['produto'])){
            $filtros['id_produto'] = Store::aesDesencriptar($_GET['produto']);
        }
        
        if(isset($_GET['promocao']) && !empty($_GET['promocao'])){
            $filtros['id_promocao'] = Store::aesDesencriptar($_GET['promocao']);
        }
        
        if(isset($_GET['data_inicio']) && !empty($_GET['data_inicio'])){
            $filtros['data_inicio'] = $_GET['data_inicio'];
        }
        
        if(isset($_GET['data_fim']) && !empty($_GET['data_fim'])){
            $filtros['data_fim'] = $_GET['data_fim'];
        }
        
        // Buscar dados
        $compras = $ADMIN->listar_compras_promocionais($filtros);
        $estatisticas = $ADMIN->estatisticas_compras_promocionais($filtros);
        $top_clientes = $ADMIN->top_clientes_promocoes(10);
        $top_produtos = $ADMIN->produtos_mais_vendidos_promocoes(10);
        
        $dados = [
            'compras' => $compras,
            'estatisticas' => $estatisticas,
            'top_clientes' => $top_clientes,
            'top_produtos' => $top_produtos,
            'filtros_ativos' => $filtros
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/compras_promocionais',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ============================================================================
    public function detalhe_compra_promocional(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID
        if(!isset($_GET['id'])){
            Store::redirect('compras_promocionais', true);
            return;
        }
        
        $id = Store::aesDesencriptar($_GET['id']);
        
        if(empty($id)){
            Store::redirect('compras_promocionais', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Buscar detalhes da compra
        $filtros = ['id_promocao_cliente' => $id];
        $compra = $ADMIN->listar_compras_promocionais($filtros);
        
        if(empty($compra)){
            $_SESSION['erro'] = "Compra promocional não encontrada.";
            Store::redirect('compras_promocionais', true);
            return;
        }
        
        $dados = [
            'compra' => $compra[0]
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/detalhe_compra_promocional',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ============================================================================
    public function exportar_compras_promocionais(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter filtros (mesma lógica do método compras_promocionais)
        $filtros = [];
        
        if(isset($_GET['data_inicio']) && !empty($_GET['data_inicio'])){
            $filtros['data_inicio'] = $_GET['data_inicio'];
        }
        
        if(isset($_GET['data_fim']) && !empty($_GET['data_fim'])){
            $filtros['data_fim'] = $_GET['data_fim'];
        }
        
        // Exportar para CSV
        $ADMIN->exportar_compras_promocionais_csv($filtros);
    }

    // ============================================================================
    public function historico_promocoes_cliente_admin(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Verificar se existe ID do cliente
        if(!isset($_GET['c'])){
            Store::redirect('lista_clientes', true);
            return;
        }
        
        $id_cliente = Store::aesDesencriptar($_GET['c']);
        
        if(empty($id_cliente)){
            Store::redirect('lista_clientes', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Buscar dados do cliente
        $cliente = $ADMIN->buscar_cliente($id_cliente);
        
        // Buscar histórico de promoções
        $historico = $ADMIN->historico_promocoes_cliente($id_cliente);
        
        // Buscar estatísticas de economia
        $economia = $ADMIN->economia_total_cliente($id_cliente);
        
        $dados = [
            'cliente' => $cliente,
            'historico' => $historico,
            'economia' => $economia
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/historico_promocoes_cliente',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ============================================================================
    public function graficos_compras_promocionais(){
        // Verificar se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter ano selecionado
        $ano = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');
        
        // Buscar dados para gráficos
        $dados = [
            'grafico_mensal' => $ADMIN->grafico_compras_promocionais_mes($ano),
            'top_clientes' => $ADMIN->top_clientes_promocoes(10),
            'top_produtos' => $ADMIN->produtos_mais_vendidos_promocoes(10),
            'estatisticas_gerais' => $ADMIN->estatisticas_compras_promocionais(),
            'ano_selecionado' => $ano,
            'anos_disponiveis' => $ADMIN->anos_disponiveis()
        ];
        
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/graficos_compras_promocionais',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }


    // ============================================================================
    //                       PAGINA PARA VER OS ADMINITRADORES
    // ============================================================================

    public function lista_admins(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar a lista de clientes
        $ADMIN = new AdminModel();
        $admins = $ADMIN->lista_admins();
        $data = [
            'admins' => $admins
        ];

        // apresenta a página da lista de clientes
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_admins',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function adicionar_admin(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // apresentação da página de adicionar admin
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/adicionar_admin',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ]);
    }

    public function adicionar_admin_submit(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('lista_admins', true);
            return;
        }

        // validar dados
        $usuario = trim(strtolower($_POST['text_email']));
        $nome_admin = trim($_POST['text_nome_admin']);
        $senha = trim($_POST['text_senha']);
        $repetir_senha = trim($_POST['text_repetir_senha']);

        // validar se é email válido
        if (!filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = "Endereço de email inválido.";
            $this->adicionar_admin();
            return;
        }

        // validar campos obrigatórios
        if (empty($nome_admin) || empty($senha) || empty($repetir_senha)) {
            $_SESSION['erro'] = "Preencha todos os campos obrigatórios.";
            $this->adicionar_admin();
            return;
        }

        // validar se senha tem pelo menos 6 caracteres
        if (strlen($senha) < 6) {
            $_SESSION['erro'] = "A senha deve ter pelo menos 6 caracteres.";
            $this->adicionar_admin();
            return;
        }

        // verificar se as senhas coincidem
        if ($senha != $repetir_senha) {
            $_SESSION['erro'] = "As senhas não coincidem.";
            $this->adicionar_admin();
            return;
        }

        // verificar se o email já existe na base de dados
        $admin = new AdminModel();
        if ($admin->verificar_se_email_existe($usuario)) {
            $_SESSION['erro'] = "O email já está registrado para outro admin.";
            $this->adicionar_admin();
            return;
        }

        // inserir novo admin na base de dados
        $admin->adicionar_admin($usuario, $nome_admin, $senha);

        // mensagem de sucesso
        $_SESSION['sucesso'] = "Novo administrador adicionado com sucesso.";

        // redirecionar para a lista de admins
        Store::redirect('lista_admins', true);
    }

    public function editar_admin(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Valida se o ID do admin foi fornecido na query string
        if(!isset($_GET['id'])){
            $_SESSION['erro'] = 'ID do administrador não especificado.';
            Store::redirect('lista_admins', true);
            return;
        }
        
        // Obtém e descriptografa o ID do administrador
        try {
            $id_admin = Store::aesDesencriptar($_GET['id']);
            
            // Validação adicional: verifica se o id é numérico
            if (!is_numeric($id_admin)) {
                $_SESSION['erro'] = 'ID de administrador inválido.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Busca os dados do administrador específico
            $admin = new AdminModel();
            $dados_admin = $admin->buscar_dados_admin($id_admin);
            
            // Verifica se o administrador existe
            if(!$dados_admin){
                $_SESSION['erro'] = 'Administrador não encontrado.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            $dados = [
                'dados_admin' => $dados_admin
            ];
            
            // Apresentação da página de edição do administrador
            Store::Layout_admin([
                'admin/layouts/html_header',
                'admin/layouts/header',
                'admin/editar_admin',
                'admin/layouts/footer',
                'admin/layouts/html_footer',
            ], $dados);
            
        } catch (\Exception $e) {
            // Log do erro (opcional)
            error_log("Erro ao carregar dados do administrador: " . $e->getMessage());
            
            $_SESSION['erro'] = 'Ocorreu um erro ao carregar os dados do administrador.';
            Store::redirect('lista_admins', true);
        }
    }

    public function editar_admin_submit(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect('lista_admins', true);
            return;
        }

        // Validar o ID do administrador
        if(!isset($_POST['id_admin'])){
            $_SESSION['erro'] = 'ID do administrador não especificado.';
            Store::redirect('lista_admins', true);
            return;
        }
        
        $id_admin = $_POST['id_admin'];
        
        // Validação adicional: verifica se o id é numérico
        if (!is_numeric($id_admin)) {
            $_SESSION['erro'] = 'ID de administrador inválido.';
            Store::redirect('lista_admins', true);
            return;
        }

        // validar dados básicos
        $usuario = trim(strtolower($_POST['text_email']));
        $nome_admin = trim($_POST['text_nome_admin']);
        $nova_senha = isset($_POST['text_nova_senha']) ? trim($_POST['text_nova_senha']) : '';
        $repetir_nova_senha = isset($_POST['text_repetir_nova_senha']) ? trim($_POST['text_repetir_nova_senha']) : '';

        // validar se é email válido
        if(!filter_var($usuario, FILTER_VALIDATE_EMAIL)){
            $_SESSION['erro'] = "Endereço de email inválido.";
            Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
            return;
        }

        // validar campos obrigatórios
        if(empty($nome_admin)){
            $_SESSION['erro'] = "O nome do administrador é obrigatório.";
            Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
            return;
        }

        // instanciar o model
        $admin = new AdminModel();

        // validar se este email já existe em outra conta de admin
        $existe_noutra_conta_admin = $admin->verificar_se_email_existe_noutra_conta_admin($id_admin, $usuario);
        if($existe_noutra_conta_admin){
            $_SESSION['erro'] = "O email já pertence a outro administrador.";
            Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
            return;
        }

        // Validações para alteração de senha (se fornecida)
        if(!empty($nova_senha) || !empty($repetir_nova_senha)){
            
            // Se uma das senhas foi preenchida, ambas devem ser preenchidas
            if(empty($nova_senha) || empty($repetir_nova_senha)){
                $_SESSION['erro'] = "Para alterar a senha, preencha ambos os campos de senha.";
                Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
                return;
            }
            
            // validar se senha tem pelo menos 6 caracteres
            if(strlen($nova_senha) < 6){
                $_SESSION['erro'] = "A nova senha deve ter pelo menos 6 caracteres.";
                Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
                return;
            }

            // verificar se as senhas coincidem
            if($nova_senha != $repetir_nova_senha){
                $_SESSION['erro'] = "A nova senha e sua confirmação não coincidem.";
                Store::redirect('editar_admin&id=' . Store::aesEncriptar($id_admin), true);
                return;
            }
            
            // atualizar os dados do admin incluindo a nova senha
            $resultado = $admin->atualizar_dados_admin_com_senha($id_admin, $usuario, $nome_admin, $nova_senha);
            
        } else {
            // atualizar apenas os dados básicos do admin (sem senha)
            $resultado = $admin->atualizar_dados_admin_sem_senha($id_admin, $usuario, $nome_admin);
        }

        // Verificar se a atualização foi bem-sucedida
        if($resultado){
            $_SESSION['sucesso'] = "Dados do administrador atualizados com sucesso.";
        } else {
            $_SESSION['erro'] = "Ocorreu um erro ao atualizar os dados do administrador.";
        }

        // redirecionar para a lista de administradores
        Store::redirect('lista_admins', true);
    }

    public function desativar_admin(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id na query string
        if(!isset($_GET['id'])){
            $_SESSION['erro'] = 'ID de administrador não especificado.';
            Store::redirect('lista_admins', true);
            return;
        }

        // obtém e descriptografa o id do administrador
        try {
            $id_admin = Store::aesDesencriptar($_GET['id']);
            
            // Validação adicional: verifica se o id é numérico
            if (!is_numeric($id_admin)) {
                $_SESSION['erro'] = 'ID de administrador inválido.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Validação adicional: impede que o admin tente desativar a si mesmo
            if ($id_admin == $_SESSION['admin']) {
                $_SESSION['erro'] = 'Você não pode desativar sua própria conta.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Instancia o model e desativa o administrador
            $admin = new AdminModel();
            $resultado = $admin->desativar_admin($id_admin);
            
            // Verifica o resultado da operação
            if($resultado){
                $_SESSION['sucesso'] = 'Administrador desativado com sucesso.';
            } else {
                $_SESSION['erro'] = 'Não foi possível desativar o administrador.';
            }
            
            // Redireciona para a lista de administradores
            Store::redirect('lista_admins', true);
            
        } catch (\Exception $e) {
            // Log do erro
            error_log("Erro ao desativar administrador: " . $e->getMessage());
            
            $_SESSION['erro'] = 'Ocorreu um erro ao processar sua solicitação.';
            Store::redirect('lista_admins', true);
        }
    }

    public function ativar_admin(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id na query string
        if(!isset($_GET['id'])){
            $_SESSION['erro'] = 'ID de administrador não especificado.';
            Store::redirect('lista_admins', true);
            return;
        }

        // obtém e descriptografa o id do administrador
        try {
            $id_admin = Store::aesDesencriptar($_GET['id']);
            
            // Validação adicional: verifica se o id é numérico
            if (!is_numeric($id_admin)) {
                $_SESSION['erro'] = 'ID de administrador inválido.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Instancia o model e ativa o administrador
            $admin = new AdminModel();
            $resultado = $admin->ativar_admin($id_admin);
            
            // Verifica o resultado da operação
            if($resultado){
                $_SESSION['sucesso'] = 'Administrador ativado com sucesso.';
            } else {
                $_SESSION['erro'] = 'Não foi possível ativar o administrador.';
            }
            
            // Redireciona para a lista de administradores
            Store::redirect('lista_admins', true);
            
        } catch (\Exception $e) {
            // Log do erro
            error_log("Erro ao ativar administrador: " . $e->getMessage());
            
            $_SESSION['erro'] = 'Ocorreu um erro ao processar sua solicitação.';
            Store::redirect('lista_admins', true);
        }
    }
   
    public function apagar_admin() {
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('admin_login', 'Você precisa estar logado para acessar esta página.');
            return;
        }
        
        // Verifica se foi recebido um id
        if (!isset($_GET['id'])) {
            $_SESSION['erro'] = 'ID de administrador não especificado.';
            Store::redirect('lista_admins', true);
            return;
        }
        
        // Obtém e descriptografa o id do administrador
        try {
            $id_admin = Store::aesDesencriptar($_GET['id']);
            
            // Validação adicional: verifica se o id é numérico
            if (!is_numeric($id_admin)) {
                $_SESSION['erro'] = 'ID de administrador inválido.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Validação adicional: impede que o admin tente excluir a si mesmo
            if ($id_admin == $_SESSION['admin']) {
                $_SESSION['erro'] = 'Você não pode excluir sua própria conta.';
                Store::redirect('lista_admins', true);
                return;
            }
            
            // Tenta apagar o administrador
            $admin = new AdminModel();
            $resultado = $admin->apagar_admin($id_admin);
            
            // Log para diagnóstico (remover após resolver o problema)
            error_log("Resultado da exclusão do admin ID $id_admin: " . var_export($resultado, true));
            
            if ($resultado) {
                $_SESSION['sucesso'] = 'Administrador removido com sucesso.';
            } else {
                // Verificação adicional para diagnóstico
                $db = new \core\classes\Database();
                $check = $db->select("SELECT COUNT(*) as count FROM admins WHERE id_admin = :id", [':id' => $id_admin]);
                $still_exists = ($check[0]->count > 0);
                
                if ($still_exists) {
                    $_SESSION['erro'] = 'Não foi possível excluir o administrador. O registro ainda existe no banco de dados.';
                } else {
                    // Administrador foi excluído mas $resultado é falso
                    $_SESSION['sucesso'] = 'Administrador excluído com sucesso, apesar do retorno do método.';
                }
            }
            
            // Redireciona de volta para a lista de administradores
            Store::redirect('lista_admins', true);
            
        } catch (\Exception $e) {
            // Log do erro (opcional)
            error_log("Erro ao excluir administrador: " . $e->getMessage());
            
            $_SESSION['erro'] = 'Ocorreu um erro ao processar sua solicitação.';
            Store::redirect('lista_admins', true);
        }
    }

    
    // ============================================================================
    //                         PAGINA PARA VER OS CLIENTES
    // ============================================================================

    public function lista_clientes(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar a lista de clientes
        $ADMIN = new AdminModel();
        $clientes = $ADMIN->lista_clientes();
        
        // Calcular estatísticas para os cards
        $stats = new \stdClass();
        $stats->clientes_ativos = 0;
        $stats->clientes_inativos = 0;
        $stats->clientes_eliminados = 0;
        $stats->total_encomendas = 0;
        
        foreach($clientes as $cliente) {
            // Contagem de estados
            if($cliente->apagado_em != null) {
                $stats->clientes_eliminados++;
            } elseif($cliente->activo == 1) {
                $stats->clientes_ativos++;
            } else {
                $stats->clientes_inativos++;
            }
            
            // Soma total de encomendas
            $stats->total_encomendas += $cliente->total_encomendas;
        }
        
        $data = [
            'clientes' => $clientes,
            'stats' => $stats
        ];

        // apresenta a página da lista de clientes
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_clientes',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function detalhe_cliente(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_cliente na query string
        if(!isset($_GET['c'])){
            Store::redirect('inicio', true);
            return;
        }

        $id_cliente = Store::aesDesencriptar($_GET['c']);
        // verifica se o id_cliente é válido
        if(empty($id_cliente)){
            Store::redirect('inicio', true);
            return;
        }

        // buscar os dados do cliente
        $ADMIN = new AdminModel();
        $data = [
            'dados_cliente' => $ADMIN->buscar_cliente($id_cliente),
            'total_encomendas' => $ADMIN->total_encomendas_cliente($id_cliente)
        ];

        // apresenta a página das encomendas
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/detalhe_cliente',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function cliente_historico_encomendas(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe o id_cliente encriptado
        if(!isset($_GET['c'])){
            Store::redirect('inicio', true);
        }

        // definir o id_cliente que vem encriptado
        $id_cliente = Store::aesDesencriptar($_GET['c']);
        $ADMIN = new AdminModel();

        $data = [
            'cliente' => $ADMIN->buscar_cliente($id_cliente),
            'lista_encomendas' => $ADMIN->buscar_encomendas_cliente($id_cliente)
        ];

        // apresenta a página das encomendas
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_encomendas_cliente',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function editar_cliente(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // Valida se o ID do cliente foi fornecido na query string
        if(!isset($_GET['c']) || empty($_GET['c'])){
            $_SESSION['erro'] = 'ID do cliente não especificado.';
            Store::redirect('lista_clientes', true);
            return;
        }
        
        // Obtém e descriptografa o ID do cliente
        try {
            $id_cliente = Store::aesDesencriptar($_GET['c']);
            
            // Validação adicional: verifica se o id é numérico e positivo
            if (!is_numeric($id_cliente) || $id_cliente <= 0) {
                $_SESSION['erro'] = 'ID de cliente inválido.';
                Store::redirect('lista_clientes', true);
                return;
            }
            
            // Converte para inteiro para evitar problemas de tipo
            $id_cliente = (int)$id_cliente;
            
            // Busca os dados do cliente específico
            $admin = new AdminModel();
            $dados_cliente = $admin->buscar_cliente($id_cliente);
            
            // Verifica se o cliente existe
            if(!$dados_cliente || empty($dados_cliente)){
                $_SESSION['erro'] = 'Cliente não encontrado.';
                Store::redirect('lista_clientes', true);
                return;
            }
            
            $dados = [
                'dados_cliente' => $dados_cliente
            ];
            
            // Apresentação da página de edição do cliente
            Store::Layout_admin([
                'admin/layouts/html_header',
                'admin/layouts/header',
                'admin/editar_cliente',
                'admin/layouts/footer',
                'admin/layouts/html_footer',
            ], $dados);
            
        } catch (\Exception $e) {
            // Log do erro para debugging
            error_log("Erro ao carregar dados do cliente ID: " . ($_GET['c'] ?? 'não fornecido') . " - " . $e->getMessage());
            
            $_SESSION['erro'] = 'Ocorreu um erro ao carregar os dados do cliente.';
            Store::redirect('lista_clientes', true);
            return;
        }
    }

    public function editar_cliente_submit(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // Verifica se existiu submissão de formulário
        if($_SERVER['REQUEST_METHOD'] != 'POST'){
            Store::redirect('lista_clientes', true);
            return;
        }

        // Validar o ID do cliente
        if(!isset($_POST['id_cliente']) || empty($_POST['id_cliente'])){
            $_SESSION['erro'] = 'ID do cliente não especificado.';
            Store::redirect('lista_clientes', true);
            return;
        }
        
        $id_cliente = $_POST['id_cliente'];
        
        // Validação adicional: verifica se o id é numérico e positivo
        if (!is_numeric($id_cliente) || $id_cliente <= 0) {
            $_SESSION['erro'] = 'ID de cliente inválido.';
            Store::redirect('lista_clientes', true);
            return;
        }
        
        // Converte para inteiro
        $id_cliente = (int)$id_cliente;

        try {
            // Validar dados básicos com sanitização
            $email = isset($_POST['text_email']) ? trim(strtolower($_POST['text_email'])) : '';
            $nome_completo = isset($_POST['text_nome_completo']) ? trim($_POST['text_nome_completo']) : '';
            $telefone = isset($_POST['text_telefone']) ? trim($_POST['text_telefone']) : '';
            $morada = isset($_POST['text_morada']) ? trim($_POST['text_morada']) : '';
            $cidade = isset($_POST['text_cidade']) ? trim($_POST['text_cidade']) : '';
            $activo = isset($_POST['text_activo']) ? 1 : 0;

            // Validar se é email válido
            if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
                $_SESSION['erro'] = "Endereço de email inválido.";
                Store::redirect('editar_cliente&c=' . Store::aesEncriptar($id_cliente), true);
                return;
            }

            // Validar campos obrigatórios
            if(empty($nome_completo)){
                $_SESSION['erro'] = "O nome completo é obrigatório.";
                Store::redirect('editar_cliente&c=' . Store::aesEncriptar($id_cliente), true);
                return;
            }

            // Validação adicional de comprimento dos campos
            if(strlen($nome_completo) > 100){
                $_SESSION['erro'] = "O nome completo não pode ter mais de 100 caracteres.";
                Store::redirect('editar_cliente&c=' . Store::aesEncriptar($id_cliente), true);
                return;
            }

            if(strlen($email) > 150){
                $_SESSION['erro'] = "O email não pode ter mais de 150 caracteres.";
                Store::redirect('editar_cliente&c=' . Store::aesEncriptar($id_cliente), true);
                return;
            }

            // Instanciar o model
            $admin = new AdminModel();

            // Verificar se o cliente ainda existe antes de atualizar
            $cliente_existe = $admin->buscar_cliente($id_cliente);
            if(!$cliente_existe){
                $_SESSION['erro'] = "Cliente não encontrado.";
                Store::redirect('lista_clientes', true);
                return;
            }

            // Validar se este email já existe em outra conta de cliente
            $existe_noutra_conta_cliente = $admin->verificar_se_email_cliente_existe_noutra_conta($id_cliente, $email);
            if($existe_noutra_conta_cliente){
                $_SESSION['erro'] = "O email já pertence a outro cliente.";
                Store::redirect('editar_cliente&c=' . Store::aesEncriptar($id_cliente), true);
                return;
            }

            // Atualizar os dados do cliente na base de dados
            $resultado = $admin->atualizar_dados_cliente($id_cliente, $email, $nome_completo, $telefone, $morada, $cidade, $activo);

            // Verificar se a atualização foi bem-sucedida
            if($resultado){
                $_SESSION['sucesso'] = "Dados do cliente atualizados com sucesso.";
                
                // Log da ação para auditoria
                error_log("Cliente ID $id_cliente atualizado com sucesso pelo admin: " . ($_SESSION['admin_id'] ?? 'desconhecido'));
            } else {
                $_SESSION['erro'] = "Ocorreu um erro ao atualizar os dados do cliente.";
                
                // Log do erro
                error_log("Falha ao atualizar cliente ID $id_cliente");
            }

        } catch (\Exception $e) {
            // Log do erro detalhado
            error_log("Erro ao atualizar cliente ID $id_cliente: " . $e->getMessage());
            
            $_SESSION['erro'] = "Ocorreu um erro inesperado ao atualizar os dados do cliente.";
        }

        // Redirecionar para a lista de clientes
        Store::redirect('lista_clientes', true);
    }

    public function desativar_cliente(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
    
        // verifica se existe um id_cliente na query string
        if(!isset($_GET['c'])){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        $id_cliente = Store::aesDesencriptar($_GET['c']);
        // verifica se o id_cliente é válido
        if(empty($id_cliente)){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        // Instancia o model e desativa o cliente
        $admin = new AdminModel();
        $resultado = $admin->desativar_cliente($id_cliente);
        
        // Verifica o resultado da operação
        if($resultado){
            // Mensagem de sucesso
            $_SESSION['sucesso'] = "Cliente desativado com sucesso.";
        } else {
            // Mensagem de erro
            $_SESSION['erro'] = "Não foi possível desativar o cliente.";
        }
    
        // Redireciona para a lista de clientes
        Store::redirect('lista_clientes', true);
    }

    public function ativar_cliente(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
    
        // verifica se existe um id_cliente na query string
        if(!isset($_GET['c'])){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        $id_cliente = Store::aesDesencriptar($_GET['c']);
        // verifica se o id_cliente é válido
        if(empty($id_cliente)){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        // Instancia o model e ativa o cliente
        $admin = new AdminModel();
        $resultado = $admin->ativar_cliente($id_cliente);
        
        // Verifica o resultado da operação
        if($resultado){
            // Mensagem de sucesso
            $_SESSION['sucesso'] = "Cliente ativado com sucesso.";
        } else {
            // Mensagem de erro
            $_SESSION['erro'] = "Não foi possível ativar o cliente.";
        }
    
        // Redireciona para a lista de clientes
        Store::redirect('lista_clientes', true);
    }

    public function apagar_cliente(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
    
        // verifica se existe um id_cliente na query string
        if(!isset($_GET['c'])){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        // obtém o id_cliente a partir da query string (desencriptado)
        $id_cliente = Store::aesDesencriptar($_GET['c']);
        
        // verifica se o id_cliente é válido
        if(empty($id_cliente)){
            Store::redirect('lista_clientes', true);
            return;
        }
    
        // instancia o model para operações com clientes
        $admin = new AdminModel();
        
        // verifica se o cliente tem encomendas associadas
        $total_encomendas = $admin->total_encomendas_cliente($id_cliente);
        
        if($total_encomendas > 0){
            // cliente tem encomendas - não deve ser removido, apenas desativado
            $_SESSION['erro'] = "Não é possível remover um cliente com encomendas. Use a opção 'Desativar' em vez disso.";
            Store::redirect('lista_clientes', true);
            return;
        }
        
        // executa a exclusão do cliente
        $resultado = $admin->apagar_cliente($id_cliente);
        
        if($resultado){
            // mensagem de sucesso
            $_SESSION['sucesso'] = "Cliente removido com sucesso.";
        } else {
            // mensagem de erro
            $_SESSION['erro'] = "Não foi possível remover o cliente. Verifique se ele não possui registros associados.";
        }
    
        // redirecionar para a lista de clientes
        Store::redirect('lista_clientes', true);
    }


    // ============================================================================
    //                        PAGINA PARA VER OS ENCOMENDAS
   // =============================================================================

    public function lista_encomendas(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // apresenta a lista de encomendas (usando filtro se for o caso)
        // verifica se existe um filtro da query string
        $filtros = [
            'pendente' => 'PENDENTE',
            'em_processamento' => 'EM PROCESSAMENTO',
            'cancelada' => 'CANCELADA',
            'enviada' => 'ENVIADA',
            'concluida' => 'CONCLUIDA',
        ];

        $filtro = '';
        if (isset($_GET['f'])) {

            // verifica se a variável é uma key dos filtros
            if (key_exists($_GET['f'], $filtros)) {
                $filtro = $filtros[$_GET['f']];
            }
        }

        // vai buscar o id cliente se existir na query string
        $id_cliente = null;
        if(isset($_GET['c'])){
            $id_cliente = Store::aesDesencriptar($_GET['c']);
        }

        // carregar a lista de encomendas
        $admin_model = new AdminModel();
        $lista_encomendas = $admin_model->lista_encomendas($filtro, $id_cliente);

        $data = [
            'lista_encomendas' => $lista_encomendas,
            'filtro' => $filtro
        ];

        // apresenta a página das encomendas
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_encomendas',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function detalhe_encomenda(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_encomenda
        $id_encomenda = null;
        if(isset($_GET['e'])){
            $id_encomenda = Store::aesDesencriptar($_GET['e']);
        }
        if(gettype($id_encomenda) != 'string'){
            Store::redirect('inicio', true);
            return;
        }

        //carregar os dados da encomenda selecionada
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);

        //apresentar os dados por forma a poder ver os detalhes e alterar o seu status
        $data = $encomenda;
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/encomenda_detalhe',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function encomenda_alterar_estado(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_encomenda
        $id_encomenda = null;
        if (isset($_GET['e'])) {
            $id_encomenda = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_encomenda) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // buscar o novo estado
        $estado = null;
        if (isset($_GET['s'])) {
            $estado = $_GET['s'];
        }
        if (!in_array($estado, STATUS)) {
            Store::redirect('inicio', true);
            return;
        }

        // regras de negócio para gerir a encomenda (novo estado)

        // atualizar o estado da encomenda na base de dados
        $admin_model = new AdminModel();
        $admin_model->atualizar_status_encomenda($id_encomenda, $estado);

        // executar operações baseadas no novo estado
        switch ($estado) {
            case 'PENDENTE':
                // não existem ações
                $this->operacao_notificar_cliente_mudanca_estado($id_encomenda);
                break;

            case 'EM PROCESSAMENTO':
                // não existem ações
                break;

            case 'ENVIADA':
                // enviar um email com a notificação ao cliente sobre o envio da encomenda
                $this->operacao_notificar_cliente_mudanca_estado($id_encomenda);
                $this->operacao_enviar_email_encomenda_enviada($id_encomenda);

                break;

            case 'CANCELADA':
                $this->operacao_notificar_cliente_cancelada($id_encomenda);
                break;

            case 'CONCLUIDA':
                $this->operacao_notificar_cliente_mudanca_estado($id_encomenda);
                break;
        }

        // redireciona para a página da própria encomenda
        Store::redirect('detalhe_encomenda&e='.$_GET['e'], true);
    }

    public function apagar_encomendas() {
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        // verifica se existe um id_encomenda na query string
        if(!isset($_GET['e'])){  // Corrigido de 'a' para 'e'
            Store::redirect('lista_encomendas', true);
            return;
        }
        
        // obtém o id_encomenda a partir da query string (desencriptado)
        $id_encomenda = Store::aesDesencriptar($_GET['e']);  // Corrigido de 'a' para 'e'
        
        // verifica se o id_encomenda é válido
        if(empty($id_encomenda)){
            Store::redirect('lista_encomendas', true);
            return;
        }
        
        // instancia o model para operações com encomendas
        $admin = new AdminModel();
        
        // verifica se a encomenda está no estado "CANCELADA"
        $encomenda = $admin->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda || $encomenda['encomenda']->estado != 'CANCELADA'){  // Corrigido de 'status' para 'estado'
            // a encomenda não existe ou não está cancelada
            $_SESSION['erro'] = "Apenas encomendas com estado CANCELADA podem ser removidas.";
            Store::redirect('lista_encomendas', true);
            return;
        }
        
        // executa a exclusão da encomenda e seus produtos
        $resultado = $admin->apagar_encomendas($id_encomenda);
        
        if($resultado){
            // mensagem de sucesso
            $_SESSION['sucesso'] = "Encomenda e seus produtos removidos com sucesso.";
        } else {
            // mensagem de erro
            $_SESSION['erro'] = "Não foi possível remover a encomenda e seus produtos.";
        }
        
        // redirecionar para a lista de encomendas
        Store::redirect('lista_encomendas', true);
    }

    
    // ============================================================================
    //                          PAGINA PARA VER OS FAVORITOS
    // ============================================================================

    public function lista_favoritos(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar a lista de favoritos
        $ADMIN = new AdminModel();
        $favoritos = $ADMIN->lista_favoritos();
        
        // Buscar estatísticas
        $total_favoritos = $ADMIN->total_favoritos();
        $produtos_mais_favoritados = $ADMIN->produtos_mais_favoritados(5);
        
        $data = [
            'favoritos' => $favoritos,
            'total_favoritos' => $total_favoritos,
            'produtos_mais_favoritados' => $produtos_mais_favoritados
        ];

        // apresenta a página da lista de favoritos
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/lista_favoritos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function detalhe_favorito(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_favorito na query string
        if(!isset($_GET['f'])){
            Store::redirect('lista_favoritos', true);
            return;
        }

        $id_favorito = Store::aesDesencriptar($_GET['f']);
        
        // verifica se o id_favorito é válido
        if(empty($id_favorito)){
            Store::redirect('lista_favoritos', true);
            return;
        }

        // buscar os dados do favorito
        $ADMIN = new AdminModel();
        $favorito = $ADMIN->buscar_favorito($id_favorito);
        
        if(!$favorito){
            $_SESSION['erro'] = "Favorito não encontrado.";
            Store::redirect('lista_favoritos', true);
            return;
        }
        
        $data = [
            'favorito' => $favorito
        ];

        // apresenta a página de detalhes do favorito
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/detalhe_favorito',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function apagar_favorito(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_favorito na query string
        if(!isset($_GET['f'])){
            Store::redirect('lista_favoritos', true);
            return;
        }

        // obtém o id_favorito a partir da query string (desencriptado)
        $id_favorito = Store::aesDesencriptar($_GET['f']);
        
        // verifica se o id_favorito é válido
        if(empty($id_favorito)){
            Store::redirect('lista_favoritos', true);
            return;
        }

        // instancia o model para operações com favoritos
        $admin = new AdminModel();
        
        // executa a exclusão do favorito
        $resultado = $admin->apagar_favorito($id_favorito);
        
        if($resultado){
            // mensagem de sucesso
            $_SESSION['sucesso'] = "Favorito removido com sucesso.";
        } else {
            // mensagem de erro
            $_SESSION['erro'] = "Não foi possível remover o favorito.";
        }

        // redirecionar para a lista de favoritos
        Store::redirect('lista_favoritos', true);
    }

    public function favoritos_por_cliente(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_cliente na query string
        if(!isset($_GET['c'])){
            Store::redirect('lista_clientes', true);
            return;
        }

        $id_cliente = Store::aesDesencriptar($_GET['c']);
        
        // verifica se o id_cliente é válido
        if(empty($id_cliente)){
            Store::redirect('lista_clientes', true);
            return;
        }

        // buscar os dados do cliente e seus favoritos
        $ADMIN = new AdminModel();
        $cliente = $ADMIN->buscar_cliente($id_cliente);
        $favoritos = $ADMIN->buscar_favoritos_por_cliente($id_cliente);
        $total_favoritos = $ADMIN->total_favoritos_por_cliente($id_cliente);
        
        $data = [
            'cliente' => $cliente,
            'favoritos' => $favoritos,
            'total_favoritos' => $total_favoritos
        ];

        // apresenta a página de favoritos por cliente
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/favoritos_por_cliente',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function favoritos_por_produto(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se existe um id_produto na query string
        if(!isset($_GET['p'])){
            Store::redirect('perfil_produtos', true);
            return;
        }

        $id_produto = Store::aesDesencriptar($_GET['p']);
        
        // verifica se o id_produto é válido
        if(empty($id_produto)){
            Store::redirect('perfil_produtos', true);
            return;
        }

        // buscar os dados do produto e quem o favoritou
        $ADMIN = new AdminModel();
        $produto = $ADMIN->buscar_produtos($id_produto);
        $favoritos = $ADMIN->buscar_favoritos_por_produto($id_produto);
        $total_favoritos = $ADMIN->total_favoritos_por_produto($id_produto);
        
        $data = [
            'produto' => $produto,
            'favoritos' => $favoritos,
            'total_favoritos' => $total_favoritos
        ];

        // apresenta a página de favoritos por produto
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/favoritos_por_produto',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    
    // ============================================================================
    //              PÁGINA PARA VER ESTATÍSTICAS E RELATÓRIOS DE ENCOMENDAS
    // ============================================================================

    public function estatisticas_encomendas(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter parâmetros de filtro
        $ano = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');
        $mes = isset($_GET['mes']) ? (int)$_GET['mes'] : null;
        $visualizacao = isset($_GET['view']) ? $_GET['view'] : 'mensal';
        
        // Buscar anos disponíveis
        $anos_disponiveis = $ADMIN->anos_disponiveis();
        
        // Buscar estatísticas baseadas na visualização
        $dados = [];
        
        switch($visualizacao) {
            case 'anual':
                $dados['estatisticas_anos'] = $ADMIN->estatisticas_por_ano();
                // Para visualização anual, pegar estados de todos os anos
                $dados['por_estado'] = $ADMIN->estatisticas_por_estado(null, null);
                break;
                
            case 'mensal':
                $dados['estatisticas_meses'] = $ADMIN->estatisticas_por_mes($ano);
                // Para visualização mensal, pegar estados do ano selecionado
                $dados['por_estado'] = $ADMIN->estatisticas_por_estado($ano, null);
                break;
                
            case 'diaria':
                $dados['estatisticas_periodo'] = $ADMIN->estatisticas_encomendas_por_periodo($ano, $mes);
                // Para visualização diária, pegar estados do ano/mês selecionado
                $dados['por_estado'] = $ADMIN->estatisticas_por_estado($ano, $mes);
                break;
        }
        
        // Estatísticas gerais do período selecionado (sempre com filtros corretos)
        $dados['produtos_top'] = $ADMIN->estatisticas_produtos_mais_vendidos($ano, $mes, 10);
        $dados['clientes_top'] = $ADMIN->estatisticas_clientes_top($ano, $mes, 10);
        
        // Totais gerais - calcular baseado nos estados filtrados
        $total_encomendas = 0;
        $valor_total = 0;
        
        if(isset($dados['por_estado']) && !empty($dados['por_estado'])) {
            foreach($dados['por_estado'] as $estado) {
                $total_encomendas += $estado->total;
                $valor_total += $estado->valor_total;
            }
        }
        
        $dados['anos_disponiveis'] = $anos_disponiveis;
        $dados['ano_selecionado'] = $ano;
        $dados['mes_selecionado'] = $mes;
        $dados['visualizacao'] = $visualizacao;
        $dados['total_encomendas'] = $total_encomendas;
        $dados['valor_total'] = $valor_total;
        
        // Renderizar a página
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/estatisticas_encomendas',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function exportar_estatisticas(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter parâmetros
        $ano = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');
        $mes = isset($_GET['mes']) ? (int)$_GET['mes'] : null;
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'mensal';
        
        // Buscar dados
        $dados = [];
        $filename = "estatisticas_{$ano}";
        
        switch($tipo) {
            case 'anual':
                $dados = $ADMIN->estatisticas_por_ano();
                $filename = "estatisticas_anual";
                break;
            case 'mensal':
                $dados = $ADMIN->estatisticas_por_mes($ano);
                $filename .= "_mensal";
                break;
            case 'diaria':
                $dados = $ADMIN->estatisticas_encomendas_por_periodo($ano, $mes);
                $filename .= $mes ? "_{$mes}_diaria" : "_diaria";
                break;
        }
        
        // Criar CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Cabeçalhos baseados no tipo
        if($tipo == 'anual') {
            fputcsv($output, ['Ano', 'Total Encomendas', 'Valor Total (Akz)', 'Clientes Únicos', 'Valor Médio (Akz)'], ';');
            foreach($dados as $row) {
                fputcsv($output, [
                    $row->ano,
                    $row->total_encomendas,
                    number_format($row->valor_total, 2, ',', '.'),
                    $row->clientes_unicos,
                    number_format($row->valor_medio, 2, ',', '.')
                ], ';');
            }
        } elseif($tipo == 'mensal') {
            fputcsv($output, ['Mês', 'Total Encomendas', 'Valor Total (Akz)', 'Clientes Únicos', 'Valor Médio (Akz)'], ';');
            foreach($dados as $row) {
                fputcsv($output, [
                    $row->nome_mes . ' ' . $ano,
                    $row->total_encomendas,
                    number_format($row->valor_total, 2, ',', '.'),
                    $row->clientes_unicos,
                    number_format($row->valor_medio, 2, ',', '.')
                ], ';');
            }
        } else {
            fputcsv($output, ['Data', 'Total Encomendas', 'Valor Total (Akz)', 'Estado'], ';');
            foreach($dados as $row) {
                fputcsv($output, [
                    $row->data,
                    $row->total_encomendas,
                    number_format($row->valor_total, 2, ',', '.'),
                    $row->estado
                ], ';');
            }
        }
        
        fclose($output);
        exit();
    }


    // ============================================================================
    //             PÁGINA PARA VER ESTATÍSTICAS E RELATÓRIOS DE PROMOÇÕES
    // ============================================================================

    public function estatisticas_promocoes(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter parâmetros de filtro
        $ano = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');
        $mes = isset($_GET['mes']) && $_GET['mes'] !== '' ? (int)$_GET['mes'] : null;
        
        // Buscar anos disponíveis
        $anos_disponiveis = $ADMIN->anos_disponiveis();
        
        // Buscar estatísticas básicas do período para fallback
        $stats_periodo = $ADMIN->estatisticas_basicas_periodo($ano, $mes);
        
        // Buscar todos os dados para as estatísticas
        $dados = [
            // Resumo geral de promoções ativas
            'resumo' => $ADMIN->resumo_promocoes_ativas(),
            
            // Estatísticas básicas do período filtrado
            'stats_periodo' => $stats_periodo,
            
            // Promoções do período selecionado
            'promocoes_periodo' => $ADMIN->estatisticas_promocoes_periodo($ano, $mes),
            
            // Promoções agrupadas por categoria
            'promocoes_categoria' => $ADMIN->promocoes_por_categoria(),
            
            // Top 10 produtos mais promovidos
            'produtos_mais_promovidos' => $ADMIN->produtos_mais_promovidos(10),
            
            // Efetividade das promoções (vendas e ROI)
            'efetividade' => $ADMIN->efetividade_promocoes($ano, $mes),
            
            // Calendário de promoções do ano
            'calendario' => $ADMIN->calendario_promocoes($ano),
            
            // Timeline de promoções por mês (para gráficos)
            'promocoes_timeline' => $ADMIN->grafico_promocoes_timeline(),
            
            // Estatísticas gerais do dashboard
            'stats_promocoes' => $ADMIN->estatisticas_promocoes_dashboard(),
            
            // Promoções ativas por categoria para gráfico
            'promocoes_por_categoria_grafico' => $ADMIN->grafico_promocoes_ativas_periodo(),
            
            // Parâmetros de filtro
            'anos_disponiveis' => $anos_disponiveis,
            'ano_selecionado' => $ano,
            'mes_selecionado' => $mes
        ];
        
        // Renderizar a página
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/estatisticas_promocoes',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function exportar_estatisticas_promocoes(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Obter parâmetros
        $ano = isset($_GET['ano']) ? (int)$_GET['ano'] : date('Y');
        $mes = isset($_GET['mes']) ? (int)$_GET['mes'] : null;
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'completo';
        
        // Definir nome do arquivo baseado no tipo de exportação
        $filename = "estatisticas_promocoes_{$ano}";
        if($mes) $filename .= "_{$mes}";
        $filename .= "_{$tipo}";
        
        // Configurar cabeçalhos para download CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Exportar baseado no tipo solicitado
        switch($tipo) {
            case 'resumo':
                // Exportar apenas resumo geral
                $resumo = $ADMIN->resumo_promocoes_ativas();
                
                fputcsv($output, ['Métrica', 'Valor'], ';');
                fputcsv($output, ['Total de Promoções', $resumo->total_promocoes], ';');
                fputcsv($output, ['Promoções Ativas Agora', $resumo->promocoes_ativas_agora], ';');
                fputcsv($output, ['Desconto Médio (%)', number_format($resumo->desconto_medio, 2, ',', '.')], ';');
                fputcsv($output, ['Economia Total Potencial (Akz)', number_format($resumo->economia_total_potencial, 2, ',', '.')], ';');
                break;
                
            case 'detalhado':
                // Exportar todas as promoções do período
                $promocoes = $ADMIN->estatisticas_promocoes_periodo($ano, $mes);
                
                fputcsv($output, [
                    'Produto', 
                    'Categoria', 
                    'Desconto %', 
                    'Preço Original (Akz)', 
                    'Preço Promocional (Akz)',
                    'Economia (Akz)',
                    'Data Início',
                    'Data Fim',
                    'Duração (dias)',
                    'Status',
                    'Vendidos',
                    'Receita (Akz)'
                ], ';');
                
                foreach($promocoes as $promo) {
                    fputcsv($output, [
                        $promo->nome_produto,
                        $promo->categoria,
                        number_format($promo->desconto_percentual, 1, ',', '.'),
                        number_format($promo->preco, 2, ',', '.'),
                        number_format($promo->preco_promocional, 2, ',', '.'),
                        number_format($promo->valor_desconto, 2, ',', '.'),
                        date('d/m/Y', strtotime($promo->data_inicio)),
                        date('d/m/Y', strtotime($promo->data_fim)),
                        $promo->dias_duracao,
                        $promo->status_promocao,
                        $promo->produtos_vendidos,
                        number_format($promo->receita_durante_promocao, 2, ',', '.')
                    ], ';');
                }
                break;
                
            case 'efetividade':
                // Exportar análise de efetividade (ROI)
                $efetividade = $ADMIN->efetividade_promocoes($ano, $mes);
                
                fputcsv($output, [
                    'Produto',
                    'Categoria',
                    'Desconto %',
                    'Data Início',
                    'Data Fim',
                    'Unidades Vendidas',
                    'Receita Gerada (Akz)',
                    'Perda por Desconto (Akz)',
                    'ROI %'
                ], ';');
                
                foreach($efetividade as $ef) {
                    $roi = $ef->perda_desconto > 0 ? (($ef->receita_gerada - $ef->perda_desconto) / $ef->perda_desconto) * 100 : 0;
                    
                    fputcsv($output, [
                        $ef->nome_produto,
                        $ef->categoria,
                        number_format($ef->desconto_percentual, 1, ',', '.'),
                        date('d/m/Y', strtotime($ef->data_inicio)),
                        date('d/m/Y', strtotime($ef->data_fim)),
                        $ef->vendidos_durante_promocao,
                        number_format($ef->receita_gerada, 2, ',', '.'),
                        number_format($ef->perda_desconto, 2, ',', '.'),
                        number_format($roi, 2, ',', '.')
                    ], ';');
                }
                break;
                
            case 'categoria':
                // Exportar estatísticas por categoria
                $categorias = $ADMIN->promocoes_por_categoria();
                
                fputcsv($output, [
                    'Categoria',
                    'Total Promoções',
                    'Desconto Médio %',
                    'Economia Total (Akz)'
                ], ';');
                
                foreach($categorias as $cat) {
                    fputcsv($output, [
                        $cat->categoria,
                        $cat->total_promocoes,
                        number_format($cat->desconto_medio, 2, ',', '.'),
                        number_format($cat->economia_total, 2, ',', '.')
                    ], ';');
                }
                break;
                
            default:
                // Exportação completa (todas as seções)
                $promocoes = $ADMIN->estatisticas_promocoes_periodo($ano, $mes);
                
                fputcsv($output, [
                    'Produto', 
                    'Categoria', 
                    'Desconto %', 
                    'Preço Original (Akz)', 
                    'Preço Promocional (Akz)',
                    'Economia (Akz)',
                    'Data Início',
                    'Data Fim',
                    'Status',
                    'Vendidos',
                    'Receita (Akz)'
                ], ';');
                
                foreach($promocoes as $promo) {
                    fputcsv($output, [
                        $promo->nome_produto,
                        $promo->categoria,
                        number_format($promo->desconto_percentual, 1, ',', '.'),
                        number_format($promo->preco, 2, ',', '.'),
                        number_format($promo->preco_promocional, 2, ',', '.'),
                        number_format($promo->valor_desconto, 2, ',', '.'),
                        date('d/m/Y', strtotime($promo->data_inicio)),
                        date('d/m/Y', strtotime($promo->data_fim)),
                        $promo->status_promocao,
                        $promo->produtos_vendidos,
                        number_format($promo->receita_durante_promocao, 2, ',', '.')
                    ], ';');
                }
                break;
        }
        
        fclose($output);
        exit();
    }

    


    // ============================================================================
    //                           MÉTODOS PARA PÁGINA DE GRÁFICOS
    // ============================================================================

    public function graficos(){
        // Verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }
        
        $ADMIN = new AdminModel();
        
        // Buscar todos os dados para os gráficos
        $dados = [
            // Estatísticas gerais
            'stats_gerais' => $ADMIN->dados_dashboard_graficos(),
            
            // Gráficos de encomendas
            'encomendas_por_estado' => $ADMIN->grafico_encomendas_por_estado(),
            'vendas_ultimos_meses' => $ADMIN->grafico_vendas_ultimos_meses(6),
            'performance_mensal' => $ADMIN->grafico_performance_mensal_atual(),
            
            // Gráficos de produtos
            'produtos_por_categoria' => $ADMIN->grafico_produtos_por_categoria(),
            'top_produtos' => $ADMIN->grafico_top_produtos_vendidos(10),
            'stock_produtos' => $ADMIN->grafico_stock_produtos(),
            
            // Gráficos de clientes
            'clientes_ativos_inativos' => $ADMIN->grafico_clientes_ativos_vs_inativos(),
            'evolucao_clientes' => $ADMIN->grafico_evolucao_clientes(12),
            
            // Gráficos de favoritos
            'favoritos_por_categoria' => $ADMIN->grafico_favoritos_por_categoria(),
            
            // Comparação anual
            'comparacao_anual' => $ADMIN->grafico_comparacao_anual(),
            
            // *** NOVOS: Gráficos de promoções ***
            'promocoes_por_categoria' => $ADMIN->grafico_promocoes_ativas_periodo(),
            'promocoes_timeline' => $ADMIN->grafico_promocoes_timeline(),
            'stats_promocoes' => $ADMIN->estatisticas_promocoes_dashboard(),

            'produtos_mais_promovidos' => $ADMIN->produtos_mais_promovidos(10),
            'top_clientes_promocoes' => $ADMIN->top_clientes_promocoes(10),
            'top_produtos_promocoes' => $ADMIN->produtos_mais_vendidos_promocoes(10),
            'compras_promocionais_mes' => $ADMIN->grafico_compras_promocionais_mes(date('Y')),

            
            // Totais para cards
            'total_encomendas_pendentes' => $ADMIN->total_encomendas_pendentes(),
            'total_encomendas_concluidas' => $ADMIN->total_encomendas_concluidas(),
            'total_valor_encomendas' => $ADMIN->total_valor_encomendas_concluidas(),
        ];
        
        // Renderizar a página
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/layouts/header',
            'admin/graficos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }


    // ===========================================================================
    //                      OPERAÇÕES APÓS MUDANÇA DE ESTADO
   // ============================================================================

    public function operacao_notificar_cliente_mudanca_estado($id_encomenda){    
        // Buscar dados da encomenda
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda) return false;
        
        // Enviar email de notificação geral sobre mudança de estado
        $email = new EnviarEmail();
        return $email->enviar_notificacao_mudanca_estado(
            $encomenda['encomenda']->email, 
            $encomenda['encomenda']->codigo_encomenda,
            $encomenda['encomenda']->estado,
            $encomenda['encomenda']->nome_completo
        );
    }

    public function operacao_notificar_encomenda_em_processamento($id_encomenda){    
        // Buscar dados da encomenda
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda) return false;
        
        // Enviar email específico para estado "EM PROCESSAMENTO"
        $email = new EnviarEmail();
        return $email->enviar_notificacao_processamento(
            $encomenda['encomenda']->email, 
            $encomenda['encomenda']->codigo_encomenda,
            $encomenda['encomenda']->nome_completo,
            $encomenda['lista_produtos']
        );
    }

    private function operacao_enviar_email_encomenda_enviada($id_encomenda){
        // Buscar dados da encomenda
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda) return false;
        
        // Enviar email específico para encomenda enviada
        $email = new EnviarEmail();
        return $email->enviar_notificacao_envio(
            $encomenda['encomenda']->email, 
            $encomenda['encomenda']->codigo_encomenda,
            $encomenda['encomenda']->nome_completo,
            $encomenda['encomenda']->horario_entrega
        );
    }

    public function operacao_notificar_email_encomenda_concluida($id_encomenda){
        // Buscar dados da encomenda
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda) return false;
        
        // Enviar email de conclusão da encomenda
        $email = new EnviarEmail();
        return $email->enviar_notificacao_conclusao(
            $encomenda['encomenda']->email, 
            $encomenda['encomenda']->codigo_encomenda,
            $encomenda['encomenda']->nome_completo
        );
    }

    public function operacao_notificar_cliente_cancelada($id_encomenda){
        // Buscar dados da encomenda
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        if(!$encomenda) return false;
        
        // Enviar email de cancelamento (já existe a função enviar_cancelamento_para_cliente)
        $email = new EnviarEmail();
        return $email->enviar_cancelamento_para_cliente(
            $encomenda['encomenda']->email, 
            $encomenda['encomenda']->codigo_encomenda
        );
    }
    

    // ===========================================================================
    //                      OPERAÇÕES DE CRIAR E ENVIAR PDF
   // ============================================================================

    public function criar_pdf_encomenda(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_encomenda
        $id_encomenda = null;
        if (isset($_GET['e'])) {
            $id_encomenda = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_encomenda) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar os dados da encomenda
        $id_encomenda = Store::aesDesencriptar($_GET['e']);
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        // buscar dados do cliente
        // Store::printData($encomenda);

        // criar o PDF com os detalhes da encomenda

        $pdf = new PDF();
        $pdf->set_template(getcwd() . '/assets/templates_pdf/recibos.pdf');

        //preparar opções base de pdf
        $pdf->set_letra_familia('Times New Roman');
        $pdf->set_letra_tamanho('14px');
        $pdf->set_tipo_letra('bold');


        //data do recibo ( -> - | )
        $pdf->posicao_dimensao(50,1090,365,50);
        $pdf->escrever('Data do recibo: ' . date_default_timezone_set('Africa/Luanda') . date('l, d/m/Y H:i:s'));

        //data da encomenda
        $pdf->posicao_dimensao(235,265,165,22);
        $pdf ->set_cor('#fff');
        $pdf->escrever($encomenda['encomenda']-> data_encomenda);
      

        //codigo de encomenda
        $pdf->posicao_dimensao(580,265,165,22);
        $pdf->escrever($encomenda['encomenda']-> codigo_encomenda);
        $pdf ->set_cor('#fff');

        //dados do cliente
        //nome
        $pdf->posicao_dimensao(195,325,600,22);
        $pdf ->set_cor('#e74c3c');
        $pdf->escrever($encomenda['encomenda']->nome_completo);

        //morada - cidade
        $pdf->posicao_dimensao(195,355,600,22);
        $pdf ->set_cor('#e74c3c');
        $pdf->escrever($encomenda['encomenda']-> morada. ' - '. $encomenda['encomenda']-> cidade);

        //email - telefone
        $pdf->posicao_dimensao(195,390,600,22);
        $pdf ->set_cor('#e74c3c');
        $telefone = empty($encomenda['encomenda']->telefone) ?  '' : ' - ' . $encomenda['encomenda']-> telefone;
        $pdf->escrever($encomenda['encomenda']-> email . $telefone);

        //lista dos produtos encomendados
        $y = 505;
        $total_encomenda = 0;
        $pdf->set_tipo_letra('regular');
        
        foreach($encomenda['lista_produtos'] as $produto){

            //localizaçao da apresentação da quantidade x produto
            $pdf ->set_cor('#000');
            $pdf ->set_alinhamento('left');
            $pdf ->posicao_dimensao(75, $y, 480, 22);
            $pdf->escrever($produto -> quantidade . ' x ' . $produto-> designacao_produto);
            
        
            //preço do porduto
            $pdf ->set_cor('#000');
            $pdf ->set_alinhamento('right');
            $pdf ->posicao_dimensao(560, $y, 160, 22);
            $preco = $produto -> quantidade * $produto -> preco_unidade;
            $total_encomenda += $preco;
            $pdf->escrever(number_format($preco, 2, ',','.').' Akz' );

            $y += 20;
        }

        //apresentar o preço do total
        $pdf ->set_alinhamento('right');
        $pdf ->set_letra_tamanho('19px');
        $pdf ->set_tipo_letra('bold');
        $pdf ->set_cor('white');
        $pdf ->posicao_dimensao(470, 970, 250, 28);
        $pdf->escrever('Total : '. number_format($total_encomenda, 2, ',','.').' Akz' );


        //apresentar o horário de entrega
        $pdf ->set_alinhamento('left');
        $pdf ->set_letra_tamanho('14px');
        $pdf ->set_tipo_letra('bold');
        $pdf ->set_cor('white');
        $pdf ->posicao_dimensao(190, 975, 250, 28);
        $pdf->escrever($encomenda['encomenda']-> horario_entrega);



        //apresentar o pdf criado
        $pdf->apresentar_pdf();
            
    }

    public function enviar_pdf_encomenda(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_encomenda
        $id_encomenda = null;
        if (isset($_GET['e'])) {
            $id_encomenda = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_encomenda) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar os dados da encomenda
        $id_encomenda = Store::aesDesencriptar($_GET['e']);
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
        
        // buscar dados do cliente
        // Store::printData($encomenda);

        // criar o PDF com os detalhes da encomenda

        $pdf = new PDF();
        $pdf->set_template(getcwd() . '/assets/templates_pdf/recibos.pdf');

        //preparar opções base de pdf
        $pdf->set_letra_familia('Times New Roman');
        $pdf->set_letra_tamanho('14px');
        $pdf->set_tipo_letra('bold');


        //data do recibo ( -> - | )
        $pdf->posicao_dimensao(50,1090,365,50);
        $pdf->escrever('Data do recibo: ' . date_default_timezone_set('Africa/Luanda') . date('l, d/m/Y H:i:s'));

        //data da encomenda
        $pdf->posicao_dimensao(235,265,165,22);
        $pdf ->set_cor('#fff');
        $pdf->escrever($encomenda['encomenda']-> data_encomenda);
      

        //codigo de encomenda
        $pdf->posicao_dimensao(580,265,165,22);
        $pdf->escrever($encomenda['encomenda']-> codigo_encomenda);
        $pdf ->set_cor('#fff');

        //dados do cliente
        //nome
        $pdf->posicao_dimensao(195,325,600,22);
        $pdf ->set_cor('#e74c3c');
        $pdf->escrever($encomenda['encomenda']->nome_completo);

        //morada - cidade
        $pdf->posicao_dimensao(195,355,600,22);
        $pdf ->set_cor('#e74c3c');
        $pdf->escrever($encomenda['encomenda']-> morada. ' - '. $encomenda['encomenda']-> cidade);

        //email - telefone
        $pdf->posicao_dimensao(195,390,600,22);
        $pdf ->set_cor('#e74c3c');
        $telefone = empty($encomenda['encomenda']->telefone) ?  '' : ' - ' . $encomenda['encomenda']-> telefone;
        $pdf->escrever($encomenda['encomenda']-> email . $telefone);

        //lista dos produtos encomendados
        $y = 505;
        $total_encomenda = 0;
        $pdf->set_tipo_letra('regular');
        
        foreach($encomenda['lista_produtos'] as $produto){

            //localizaçao da apresentação da quantidade x produto
            $pdf ->set_cor('#000');
            $pdf ->set_alinhamento('left');
            $pdf ->posicao_dimensao(75, $y, 480, 22);
            $pdf->escrever($produto -> quantidade . ' x ' . $produto-> designacao_produto);
            
        
            //preço do porduto
            $pdf ->set_cor('#000');
            $pdf ->set_alinhamento('right');
            $pdf ->posicao_dimensao(560, $y, 160, 22);
            $preco = $produto -> quantidade * $produto -> preco_unidade;
            $total_encomenda += $preco;
            $pdf->escrever(number_format($preco, 2, ',','.').' Akz' );

            $y += 20;
        }

        //apresentar o preço do total
        $pdf ->set_alinhamento('right');
        $pdf ->set_letra_tamanho('19px');
        $pdf ->set_tipo_letra('bold');
        $pdf ->set_cor('white');
        $pdf ->posicao_dimensao(470, 970, 250, 28);
        $pdf->escrever('Total : '. number_format($total_encomenda, 2, ',','.').' Akz' );


        //apresentar o horário de entrega
        $pdf ->set_alinhamento('left');
        $pdf ->set_letra_tamanho('14px');
        $pdf ->set_tipo_letra('bold');
        $pdf ->set_cor('white');
        $pdf ->posicao_dimensao(190, 975, 250, 28);
        $pdf->escrever($encomenda['encomenda']-> horario_entrega);


        //definir permissões e proteção
        $permissoes = [
            //'copy',
            'print',
            //'modify',
        ];
        $pdf ->set_permissoes($permissoes);

        //apresentar o pdf criado
        $ficheiro = $encomenda['encomenda']-> codigo_encomenda . '_' . date('YmdHis'). '.pdf';
        $pdf->guardar_pdf($ficheiro);

        //enviar o email com o ficheiro em anexo
        $email = new EnviarEmail();
        $email->enviar_pdf_encomenda_para_cliente($encomenda['encomenda']->email, $ficheiro,$encomenda);

        //eliminar o ficheiro pdf enviado por email
        unlink(PDF_PATH . $ficheiro);

        //encaminhar para pagina de encomenda
        Store::redirect('detalhe_encomenda&e=' . $_GET['e'], true);         
    }

    public function enviar_cancelamento(){
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_encomenda
        $id_encomenda = null;
        if (isset($_GET['e'])) {
            $id_encomenda = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_encomenda) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar os dados da encomenda
        $id_encomenda = Store::aesDesencriptar($_GET['e']);
        $admin_model = new AdminModel();
        $encomenda = $admin_model->buscar_detalhes_encomenda($id_encomenda);
            

        //enviar o email de cancelamento
        $email = new EnviarEmail();
        $email->enviar_cancelamento_para_cliente($encomenda['encomenda']->email, $encomenda['encomenda']->codigo_encomenda, $id_encomenda);
    


        //encaminhar para pagina de encomenda
        Store::redirect('detalhe_encomenda&e=' . $_GET['e'], true);         
    }
    
}
