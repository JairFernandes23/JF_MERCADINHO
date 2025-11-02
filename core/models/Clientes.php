<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Clientes{

    // ===========================================================
    public function verificar_email_existe($email){

        // verifica se já existe outra conta com o mesmo email
        $bd = new Database();
        $parametros = [
            ':e' => strtolower(trim($email))
        ];
        $resultados = $bd->select("
            SELECT email FROM clientes WHERE email = :e
        ", $parametros);

        // se o cliente já existe...
        if(count($resultados) != 0){
            return true;
        } else {
            return false;
        }
    }

    // ===========================================================
    public function registar_cliente(){

        // regista o novo cliente na base de dados
        $bd = new Database();

        // cria uma hash para o registo do cliente
        $purl = Store::criarHash();

        // parametros
        $parametros = [
            ':email' => strtolower(trim($_POST['text_email'])),
            ':senha' => password_hash(trim($_POST['text_senha_1']), PASSWORD_DEFAULT),
            ':nome_completo' => trim($_POST['text_nome_completo']),
            ':morada' => trim($_POST['text_morada']),
            ':cidade' => trim($_POST['text_cidade']),
            ':telefone' => trim($_POST['text_telefone']),
            ':purl' => $purl,
            ':activo' => 0
        ];
        
        // Versão corrigida especificando as colunas
        $bd->insert("
            INSERT INTO clientes (
                id_cliente,
                email,
                senha,
                nome_completo,
                morada,
                cidade,
                telefone,
                purl,
                activo,
                criado_em,
                atualizado_em,
                apagado_em
            ) VALUES (
                NULL,
                :email,
                :senha,
                :nome_completo,
                :morada,
                :cidade,
                :telefone,
                :purl,
                :activo,
                NOW(),
                NOW(),
                NULL
            )
        ", $parametros);

        // retorna o purl criado
        return $purl;
    }

    // ===========================================================
    public function validar_email($purl){

        // validar o email do novo cliente
        $bd = new Database();
        $parametros = [
            ':purl' => $purl
        ];
        $resultados = $bd->select("SELECT * FROM clientes  WHERE purl = :purl", $parametros);

        // verifica se foi encontrado o cliente
        if(count($resultados) != 1){
            return false;
        }

        // foi encontrado este cliente com o purl indicado
        $id_cliente = $resultados[0]->id_cliente;

        // atualizar os dados do cliente
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        $bd->update(" UPDATE clientes SET purl = NULL, activo = 1,atualizado_em = NOW() WHERE id_cliente = :id_cliente", $parametros);

        return true;
    }

    // ===========================================================
    public function validar_login($usuario, $senha){

        // verificar se o login é válido
        $parametros = [
            ':usuario' => $usuario
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT * FROM clientes 
            WHERE email = :usuario 
            AND activo = 1 
            AND apagado_em  IS NULL
        ", $parametros);

        if(count($resultados) != 1){

            // não existe usuário
            return false;

        } else {

            // temos usuário. Vamos ver a sua password
            $usuario = $resultados[0];

            // verificar a password
            if(!password_verify($senha, $usuario->senha)){
                
                // password inválida
                return false;

            } else {

                // login válido
                return $usuario;
            }
        }
    }

    // ===========================================================
    public function buscar_dados_cliente($id_cliente){

        $parametros = [
            'id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                email,
                nome_completo,
                morada,
                cidade,
                telefone,
                criado_em
            FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        return $resultados[0];
    }

    // ===========================================================
    public function verificar_se_email_existe_noutra_conta($id_cliente, $email){

        // verificar se existe a conta de email noutra conta de cliente
        $parametros = [
            ':email' => $email,
            ':id_cliente' => $id_cliente
        ];
        $bd = new Database();
        $resultados = $bd->select("
            SELECT id_cliente
            FROM clientes
            WHERE id_cliente <> :id_cliente
            AND email = :email
        ",$parametros);

        if(count($resultados) != 0){
            return true;
        } else {
            return false;
        }
    }

    // ===========================================================
    public function atualizar_dados_cliente($email, $nome_completo, $morada, $cidade, $telefone){

        // atualiza os dados do cliente na base de dados
        $parametros = [
            ':id_cliente' => $_SESSION['cliente'],
            ':email' => $email,
            ':nome_completo' => $nome_completo,
            ':morada' => $morada,
            ':cidade' => $cidade,
            ':telefone' => $telefone
        ];

        $bd = new Database();

        $bd->update("
            UPDATE clientes
            SET
                email = :email,
                nome_completo = :nome_completo,
                morada = :morada,
                cidade = :cidade,
                telefone = :telefone,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
    }

    // ===========================================================
    public function ver_se_senha_esta_correta($id_cliente, $senha_atual){

        // verifica se a senha atual está correta (de acordo com o que está na base de dados)
        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $bd = new Database();

        $senha_na_bd = $bd->select("
            SELECT senha 
            FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros)[0]->senha;

        // verificar se a senha corresponde à senha atualmente na bd
        return password_verify($senha_atual, $senha_na_bd);
    }

    // ===========================================================
    public function atualizar_a_nova_senha($id_cliente, $nova_senha){

        // atualização da senha do cliente
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':nova_senha' => password_hash($nova_senha, PASSWORD_DEFAULT)
        ];

        $bd = new Database();
        $bd->update("
            UPDATE clientes
            SET
                senha = :nova_senha,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
    }


    // ===========================================================
    //                      RECUPERAÇÃO DA SENHA
    // ===========================================================

    public function solicitar_recuperacao_senha($email) {
        
        // Verificar se o email existe na base de dados
        $bd = new Database();
        $parametros = [
            ':email' => strtolower(trim($email))
        ];
        
        $resultados = $bd->select("
            SELECT id_cliente, email, nome_completo 
            FROM clientes 
            WHERE email = :email 
            AND activo = 1 
            AND apagado_em IS NULL
        ", $parametros);
        
        // Se não encontrar o cliente
        if(count($resultados) != 1) {
            return false;
        }
        
        $cliente = $resultados[0];
        
        // Gerar token único para recuperação
        $token_recuperacao = Store::criarHash();
        $token_expiracao = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token válido por 1 hora
        
        // Salvar token na base de dados
        $parametros_update = [
            ':id_cliente' => $cliente->id_cliente,
            ':token' => $token_recuperacao,
            ':expiracao' => $token_expiracao
        ];
        
        $bd->update("
            UPDATE clientes 
            SET 
                token_recuperacao = :token,
                token_expiracao = :expiracao,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros_update);
        
        // Retornar dados para envio do email
        return [
            'email' => $cliente->email,
            'nome' => $cliente->nome_completo,
            'token' => $token_recuperacao
        ];
    }

    // ===========================================================
    public function validar_token_recuperacao($token) {
        
        // Verificar se o token existe e não expirou
        $bd = new Database();
        $parametros = [
            ':token' => $token
        ];
        
        $resultados = $bd->select("
            SELECT id_cliente, email, nome_completo, token_expiracao
            FROM clientes 
            WHERE token_recuperacao = :token 
            AND activo = 1 
            AND apagado_em IS NULL
        ", $parametros);
        
        if(count($resultados) != 1) {
            return false;
        }
        
        $cliente = $resultados[0];
        
        // Verificar se o token não expirou
        if(strtotime($cliente->token_expiracao) < time()) {
            // Token expirado - limpar da base de dados
            $this->limpar_token_recuperacao($cliente->id_cliente);
            return false;
        }
        
        return $cliente;
    }

    // ===========================================================
    public function redefinir_senha($token, $nova_senha) {
        
        // Validar token primeiro
        $cliente = $this->validar_token_recuperacao($token);
        
        if(!$cliente) {
            return false;
        }
        
        // Atualizar senha e limpar token
        $bd = new Database();
        $parametros = [
            ':id_cliente' => $cliente->id_cliente,
            ':nova_senha' => password_hash($nova_senha, PASSWORD_DEFAULT)
        ];
        
        $bd->update("
            UPDATE clientes 
            SET 
                senha = :nova_senha,
                token_recuperacao = NULL,
                token_expiracao = NULL,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        return true;
    }

    // ===========================================================
    public function limpar_token_recuperacao($id_cliente) {
        
        // Limpar token de recuperação (usado quando token expira)
        $bd = new Database();
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        $bd->update("
            UPDATE clientes 
            SET 
                token_recuperacao = NULL,
                token_expiracao = NULL,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
    }

    // ===========================================================
    public function enviar_email_recuperacao_senha($email_cliente, $nome_cliente, $token) {
        
        // Construir link para redefinição de senha
        $link = BASE_URL . '?a=redefinir_senha&token=' . $token;
        
        $mail = new PHPMailer(true);
        
        try {
            
            // Opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';
            
            // Emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);
            
            // Assunto
            $mail->isHTML(true);
            $mail->Subject = APP_NAME . ' - Recuperação de Senha';
            
            // Mensagem HTML
            $html = "
            <html lang='pt'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Recuperação de Senha</title>
                    <style>
                        body {
                            font-family: 'Helvetica Neue', Arial, sans-serif;
                            background-color: #f7f7f7;
                            color: #333;
                            margin: 0;
                            padding: 0;
                            line-height: 1.6;
                        }
                        .container {
                            width: 100%;
                            max-width: 600px;
                            margin: 0 auto;
                            background-color: #ffffff;
                            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                            border-radius: 8px;
                            overflow: hidden;
                        }
                        .header {
                            background-color: #081d45;
                            padding: 20px;
                            text-align: center;
                            color: white;
                        }
                        .logo {
                            font-size: 28px;
                            font-weight: bold;
                            margin-bottom: 5px;
                        }
                        .tagline {
                            font-size: 14px;
                            opacity: 0.9;
                        }
                        .content {
                            padding: 30px;
                        }
                        h1 {
                            color: #081d45;
                            text-align: center;
                            font-size: 24px;
                            margin-top: 0;
                            margin-bottom: 20px;
                        }
                        p {
                            font-size: 16px;
                            margin-bottom: 20px;
                            color: #555;
                            text-align: justify;
                        }
                        .alert-box {
                            background-color: #fff3cd;
                            border: 1px solid #ffeaa7;
                            border-left: 4px solid #f39c12;
                            padding: 15px;
                            margin-bottom: 25px;
                            border-radius: 4px;
                        }
                        .alert-box h3 {
                            color: #856404;
                            margin-top: 0;
                            margin-bottom: 10px;
                        }
                        .alert-box p {
                            color: #856404;
                            margin-bottom: 0;
                        }
                        .button {
                            display: block;
                            width: 100%;
                            max-width: 210px;
                            margin: 30px auto;
                            padding: 14px 20px;
                            background-color: #e74c3c;
                            color: white;
                            text-align: center;
                            font-size: 16px;
                            font-weight: bold;
                            text-decoration: none;
                            border-radius: 50px;
                            transition: background-color 0.3s;
                        }
                        .button:hover {
                            background-color: #c0392b;
                            color: #fff;
                        }
                        .security-info {
                            background-color: #f8f9fa;
                            padding: 20px;
                            border-radius: 8px;
                            margin: 20px 0;
                            border: 1px solid #e9ecef;
                        }
                        .security-info h3 {
                            color: #495057;
                            margin-top: 0;
                            margin-bottom: 15px;
                        }
                        .security-info ul {
                            margin: 0;
                            padding-left: 20px;
                            color: #6c757d;
                        }
                        .security-info li {
                            margin-bottom: 8px;
                        }
                        .expiration-notice {
                            background-color: #f8d7da;
                            border: 1px solid #f5c6cb;
                            padding: 15px;
                            border-radius: 6px;
                            margin: 20px 0;
                            text-align: center;
                        }
                        .expiration-notice p {
                            color: #721c24;
                            margin: 0;
                            font-weight: bold;
                        }
                        .footer {
                            background-color: #f2f2f2;
                            text-align: center;
                            padding: 20px;
                            color: #777;
                            font-size: 10px;
                            border-top: 1px solid #e5e5e5;
                        }
                        .footer a {
                            color: #e74c3c;
                            text-decoration: none;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <div class='logo'>".APP_NAME."</div>
                            <div class='tagline'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</div>
                        </div>
                        
                        <div class='content'>
                            <h1>Recuperação de Senha</h1>
                            
                            <p>Olá, <strong>".$nome_cliente."</strong>!</p>
                            
                            <div class='alert-box'>
                                <h3>⚠️ Solicitação de Recuperação</h3>
                                <p>Recebemos uma solicitação para redefinir a senha da sua conta em nosso minimercado online.</p>
                            </div>
                            
                            <p>Se você realmente solicitou a recuperação da sua senha, clique no botão abaixo para criar uma nova senha:</p>
                            
                            <a href='".$link."' class='button'>Redefinir Minha Senha</a>
                            
                            <div class='expiration-notice'>
                                <p>⏰ Este link é válido por apenas 1 hora por motivos de segurança</p>
                            </div>
                            
                            <div class='security-info'>
                                <h3>🔒 Informações de Segurança:</h3>
                                <ul>
                                    <li>Nunca compartilhe este link com outras pessoas</li>
                                    <li>Após redefinir, faça login imediatamente</li>
                                    <li>Escolha uma senha forte e única</li>
                                </ul>
                            </div>
                             <p>Se você não solicitou esta recuperação de senha, por favor ignore este email. Sua conta permanecerá segura.</p>
                        </div>
                        
                    </div>
                </body>
            </html>";
            
            $mail->Body = $html;
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
}