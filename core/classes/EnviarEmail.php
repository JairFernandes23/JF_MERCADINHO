<?php

namespace core\classes;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EnviarEmail{

    // ENVIAR EMAIL DE ATIVAÇÃO DE CONTA PARA NOVO CLIENTE
    // ===============================================================
    public function enviar_email_confirmacao_novo_cliente($email_cliente, $purl){

        // envia um email para o novo cliente no sentido de confirmar o email

        // constroi o purl (link para validação do email)
        $link = BASE_URL . '?a=confirmar_email&purl=' . $purl;

        $mail = new PHPMailer(true);

        try {

            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = ' Confirmação de Email.';

            // mensagem
            $html = "
            <html lang='pt-br'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Confirmação de Cadastro</title>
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
                        }
                        .welcome-message {
                            background-color: #f9f9f9;
                            border-left: 4px solid #081d45;
                            padding: 15px;
                            margin-bottom: 25px;
                            border-radius: 4px;
                        }
                        .button {
                            display: block;
                            width: 100%;
                            max-width: 220px;
                            margin: 30px auto;
                            padding: 14px 20px;
                            background-color: #081d45;
                            color: white;
                            text-align: center;
                            font-size: 16px;
                            font-weight: bold;
                            text-decoration: none;
                            border-radius: 50px;
                            transition: background-color 0.3s;
                        }
                        .button:hover {
                            background-color: #081d45;
                            color:#fff;
                        }
                        
                        .footer {
                            background-color: #f2f2f2;
                            text-align: center;
                            padding: 20px;
                            color: #777;
                            font-size: 14px;
                            border-top: 1px solid #e5e5e5;
                        }
                        .footer a {
                            color: #ee5337;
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
                            <h1>Bem-vindo ao ".APP_NAME."!</h1>
                            
                            <div class='welcome-message'>
                                <p>Olá, <strong>".$email_cliente."</strong>!</p>
                                <p>Obrigado por se cadastrar em nosso minimercado online. Estamos muito felizes em tê-lo como cliente!</p>
                            </div>
                            
                            <p>Para começar a fazer suas compras, por favor confirme seu e-mail clicando no botão abaixo:</p>
                            
                            <a href='".$link."' class='button'>Confirmar Meu E-mail</a>
                            
                            
                            <p>Se você não solicitou este cadastro, por favor ignore este e-mail.</p>
                        </div>
                        
                        <div class='footer'>
                            <p>Dúvidas? Entre em contato conosco: <a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a></p>
                            <p>Telefone: ".APP_PHONE."</p>
                            <p>Endereço: ".APP_LOCALIZADO."</p>
                            <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>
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


    // ENVIAR EMAIL AO CLIENTE OS DADOS DE PAGAMENTO DA ENCOMENDA
    // ===============================================================
    public function enviar_email_confirmacao_encomenda($email_cliente, $dados_encomenda){

        $mail = new PHPMailer(true);

        try {

            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = ' - Confirmação de encomenda - ' . $dados_encomenda['dados_pagamento']['codigo_encomenda'];

            // ✅ Verificar se há economia com promoções
            $tem_promocoes = isset($dados_encomenda['economia_total']) && !empty($dados_encomenda['economia_total']);

            $html = "
            <html lang='pt-pt'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Confirmação de Encomenda</title>
                    <style>
                        body {
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            background-color: #f8f9fa;
                            color: #333;
                            margin: 0;
                            padding: 0;
                        }
                        .container {
                            width: 100%;
                            max-width: 600px;
                            margin: 0 auto;
                            background-color: #ffffff;
                            padding: 25px;
                            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                            border-radius: 8px;
                        }
                        .header {
                            text-align: center;
                            padding-bottom: 15px;
                            border-bottom: 2px solid #e9ecef;
                            margin-bottom: 20px;
                        }
                        .header img {
                            max-width: 180px;
                            height: auto;
                        }
                        .titulo_encomenda {
                            color: #28a745;
                            text-align: center;
                            font-size: 24px;
                            margin-bottom: 20px;
                            padding: 10px;
                            background-color: #f1f8e9;
                            border-radius: 6px;
                        }
                        p {
                            font-size: 16px;
                            margin-bottom: 16px;
                            line-height: 1.6;
                            color: #495057;
                        }
                        .order-details {
                            background-color: #f8f9fa;
                            padding: 18px;
                            border-radius: 8px;
                            margin-bottom: 25px;
                            border: 1px solid #e9ecef;
                        }
                        .order-details h3 {
                            margin-top: 0;
                            color: #28a745;
                            font-size: 18px;
                            border-bottom: 1px solid #e9ecef;
                            padding-bottom: 10px;
                            margin-bottom: 15px;
                        }
                        .order-details table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        .order-details th {
                            background-color: #e9ecef;
                            color: #495057;
                            padding: 12px 8px;
                            border: 1px solid #dee2e6;
                            text-align: left;
                            font-weight: 600;
                        }
                        .order-details td {
                            padding: 12px 8px;
                            border: 1px solid #dee2e6;
                            text-align: left;
                        }
                        .preco-original {
                            text-decoration: line-through;
                            color: #6c757d;
                            font-size: 13px;
                            display: block;
                        }
                        .preco-promocional {
                            color: #dc3545;
                            font-weight: bold;
                        }
                        .badge-desconto {
                            background-color: #dc3545;
                            color: white;
                            padding: 2px 6px;
                            border-radius: 4px;
                            font-size: 11px;
                            font-weight: bold;
                            margin-left: 5px;
                        }
                        .economia-row {
                            background-color: #d4edda;
                            border-color: #c3e6cb;
                            font-weight: bold;
                            color: #155724;
                        }
                        .payment-details {
                            background-color: #e8f5e9;
                            padding: 18px;
                            border-radius: 8px;
                            margin-bottom: 25px;
                            border: 1px solid #c8e6c9;
                        }
                        .payment-details h3 {
                            margin-top: 0;
                            color: #2e7d32;
                            font-size: 18px;
                            border-bottom: 1px solid #c8e6c9;
                            padding-bottom: 10px;
                            margin-bottom: 15px;
                        }
                        .payment-info {
                            background-color: #ffffff;
                            padding: 15px;
                            border-radius: 6px;
                            border: 1px dashed #aed581;
                            margin-bottom: 15px;
                        }
                        .payment-info p {
                            margin: 8px 0;
                            font-size: 15px;
                        }
                        .total-row {
                            background-color: #f1f8e9;
                            font-weight: bold;
                        }
                        .note {
                            background-color: #fff3e0;
                            padding: 12px;
                            border-left: 4px solid #ffb74d;
                            margin-bottom: 20px;
                            font-weight: 500;
                        }
                        .promocao-destaque {
                            background-color: #d4edda;
                            border: 2px solid #28a745;
                            padding: 15px;
                            border-radius: 8px;
                            margin-bottom: 20px;
                            text-align: center;
                        }
                        .promocao-destaque h4 {
                            color: #155724;
                            margin: 0 0 5px 0;
                            font-size: 18px;
                        }
                        .promocao-destaque p {
                            color: #155724;
                            font-size: 20px;
                            font-weight: bold;
                            margin: 0;
                        }
                        .footer {
                            text-align: center;
                            font-size: 14px;
                            color: #6c757d;
                            margin-top: 30px;
                            padding-top: 20px;
                            border-top: 1px solid #e9ecef;
                        }
                        .footer a {
                            color: #28a745;
                            text-decoration: none;
                        }
                        .social-links {
                            margin: 15px 0;
                        }
                        .social-links a {
                            display: inline-block;
                            margin: 0 8px;
                            color: #6c757d;
                            text-decoration: none;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2 style='color: #28a745;'>". APP_NAME ."</h2>
                            <p style='color: #6c757d; font-size: 14px;'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                        </div>
                        
                        <h2 class='titulo_encomenda'>Confirmação de Encomenda #". $dados_encomenda['dados_pagamento']['codigo_encomenda']."</h2>
                        
                        <p>Olá, <strong>". $email_cliente ."</strong>!</p>
                        <p>Obrigado por escolher o nosso mini-mercado online! Abaixo estão os detalhes da sua compra:</p>";

                        // ✅ Mostrar destaque de economia se houver promoções
                        if($tem_promocoes) {
                            $html .= "
                            <div class='promocao-destaque'>
                                <h4>🎉 Parabéns! Você economizou:</h4>
                                <p>".$dados_encomenda['economia_total']."</p>
                            </div>";
                        }

                        $html .= "
                        <div class='order-details'>
                            <h3 style='text-align:center;'>Produtos do seu Carrinho</h3>
                            <table>
                                <tr>
                                    <th style='text-align:left;'>Produto</th>
                                    <th style='text-align:center;'>Quantidade</th>
                                    <th style='text-align:right;'>Preço</th>
                                </tr>";

                                // Adiciona os itens da encomenda (já vem formatado do controller)
                                foreach ($dados_encomenda['lista_produtos'] as $produto) {
                                    $html .= $produto;
                                }

                                // ✅ Adicionar linha de subtotal
                                $html .= "
                                <tr>
                                    <td colspan='2' style='text-align:right;'><strong>Subtotal:</strong></td>
                                    <td style='text-align:right;'><strong>".$dados_encomenda['subtotal']."</strong></td>
                                </tr>";

                                // ✅ Adicionar linha de economia se houver promoções
                                if($tem_promocoes) {
                                    $html .= "
                                    <tr class='economia-row'>
                                        <td colspan='2' style='text-align:right;'><strong>💰 Economia com Promoções:</strong></td>
                                        <td style='text-align:right;'><strong>-".$dados_encomenda['economia_total']."</strong></td>
                                    </tr>";
                                }

                                // ✅ Adicionar linha de taxa de entrega
                                $html .= "
                                <tr>
                                    <td colspan='2' style='text-align:right;'><strong>Taxa de Entrega:</strong></td>
                                    <td style='text-align:right;'><strong>".$dados_encomenda['taxa_entrega']."</strong></td>
                                </tr>";

                                // ✅ Total final
                                $html .= "
                                <tr class='total-row'>
                                    <td colspan='2' style='text-align:right;'><strong>Total a Pagar:</strong></td>
                                    <td style='text-align:right;'><strong>".$dados_encomenda['dados_pagamento']['total']."</strong></td>
                                </tr>
                            </table>
                        </div>
                    
                        <div class='payment-details'>
                            <h3 style='text-align:center;'>Detalhes de Pagamento</h3>
                            <p>Para finalizar sua compra, por favor efetue o pagamento através dos dados abaixo:</p>
                            
                            <div class='payment-info'>
                                <p><strong>Entidade:</strong> ".$dados_encomenda['dados_pagamento']['referencia_da_conta']."</p>
                                <p><strong>Referência:</strong> ".$dados_encomenda['dados_pagamento']['codigo_encomenda']."</p>
                                <p><strong>Valor a pagar:</strong> ".$dados_encomenda['dados_pagamento']['total']."</p>";
                                
                                // ✅ Mostrar horário de entrega se disponível
                                if(isset($dados_encomenda['horario_entrega'])) {
                                    $html .= "
                                    <p><strong>Horário de Entrega:</strong> ".$dados_encomenda['horario_entrega']."</p>";
                                }
                                
                                $html .= "
                            </div>
                        </div>
                        
                        <div class='note'>
                            <p style='margin:0;'><strong>IMPORTANTE:</strong> A sua encomenda só será processada após confirmação do pagamento.</p>
                        </div>
                        
                        <p>Obrigado por comprar conosco!</p>

                        <div class='footer'>
                            <p>Precisa de ajuda? Entre em contato conosco:</p>
                            <p><a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a> | Telefone: ".APP_PHONE."</p>
                            
                            
                            <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>    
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


    // ENVIAR EMAIL AO CLIENTE PARA CONFIRMAR À CENCOMENDA EM PDF
    // ===============================================================
    public function enviar_pdf_encomenda_para_cliente($email_cliente, $ficheiro, $encomenda){
        
        $mail = new PHPMailer(true);
        
        try {
            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';
            
            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);
            
            // assunto
            $mail->isHTML(true);
            $mail->Subject = 'Encomenda foi Confirmada ';
            
            // mensagem
            
            $html = "
            <html lang='pt-pt'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Encomenda Confirmada</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        background-color: #f8f9fa;
                        color: #495057;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }
                    .header {
                        text-align: center;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e9ecef;
                        margin-bottom: 25px;
                    }
                    .logo {
                        color: #28a745;
                        font-size: 28px;
                        font-weight: bold;
                        margin-bottom: 5px;
                    }
                    .tagline {
                        color: #6c757d;
                        font-size: 16px;
                        margin-top: 0;
                    }
                    .confirmation-banner {
                        background-color: #e8f5e9;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin-bottom: 25px;
                        border: 1px solid #c8e6c9;
                    }
                    .confirmation-banner h2 {
                        color: #2e7d32;
                        margin: 0;
                        font-size: 24px;
                    }
                    .order-number {
                        background-color: #f1f8e9;
                        border-radius: 6px;
                        padding: 8px 15px;
                        display: inline-block;
                        margin-top: 10px;
                        font-weight: bold;
                        color: #33691e;
                        border: 1px dashed #aed581;
                    }
                    .content {
                        background-color: #ffffff;
                        padding: 0;
                        margin-bottom: 25px;
                    }
                    .content p {
                        font-size: 16px;
                        margin-bottom: 16px;
                        line-height: 1.6;
                        text-align: justify;
                    }
                    .delivery-info {
                        background-color: #fff8e1;
                        border-radius: 8px;
                        padding: 15px;
                        margin-bottom: 25px;
                        border: 1px solid #ffecb3;
                    }
                    .delivery-info h3 {
                        color: #ff8f00;
                        margin-top: 0;
                        font-size: 18px;
                        margin-bottom: 12px;
                    }
                    .delivery-info p {
                        margin: 8px 0;
                    }
                    .pdf-note {
                        background-color: #e3f2fd;
                        border-radius: 8px;
                        padding: 15px;
                        margin-bottom: 25px;
                        border: 1px solid #bbdefb;
                    }
                    .pdf-note h3 {
                        color: #1976d2;
                        margin-top: 0;
                        font-size: 18px;
                        margin-bottom: 12px;
                    }
                    .pdf-icon {
                        text-align: center;
                        margin-bottom: 15px;
                    }
                    .letra-texto{
                         text-align: justify;
                    }
                    .footer {
                        text-align: center;
                        padding-top: 20px;
                        border-top: 1px solid #e9ecef;
                        color: #6c757d;
                        font-size: 14px;
                    }
                    .footer p {
                        margin: 5px 0;
                    }
                    .social-links {
                        margin: 15px 0;
                    }
                    .social-links a {
                        display: inline-block;
                        margin: 0 8px;
                        color: #28a745;
                        text-decoration: none;
                    }
                    .highlight {
                        font-weight: bold;
                        color: #28a745;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1 class='logo'>". APP_NAME ."</h1>
                        <p class='tagline'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                    </div>
                    
                    <div class='confirmation-banner'>
                        <h2>Encomenda Confirmada!</h2>
                        <div class='order-number'>#". $encomenda['encomenda']-> codigo_encomenda ."</div>
                    </div>
                    
                    <div class='content'>
                        <p>Olá <span class='highlight'>". $email_cliente ."</span>,</p>
                        
                        <p>Temos o prazer de informar que sua encomenda foi confirmada e já está em processamento! Seus produtos frescos e de qualidade estão sendo separados com todo o cuidado pela nossa equipe.</p>
                    </div>
                    
                    <div class='delivery-info'>
                        <h3>Informações da Entrega</h3>
                        <p class='letra-texto'>Sua encomenda <strong>#". $encomenda['encomenda']-> codigo_encomenda ."</strong> já foi encaminhada para nossa transportadora e será entregue em até <strong>1 hora</strong>.</p>
                        <p class='letra-texto'>Para acompanhar sua entrega ou para qualquer questão, entre em contato com nossa transportadora:</p>
                        <p><strong>JF_TRANSP</strong> - ". APP_TRANSP ."</p>
                    </div>
                    
                    <div class='pdf-note'>
                        <h3>Detalhes da Sua Compra</h3>
                        <div class='pdf-icon'>📄</div>
                        <p class='letra-texto'>Em anexo você encontrará o PDF com todos os detalhes da sua compra, incluindo produtos, quantidades e valores.</p>
                        <p>Guarde este documento para referência futura.</p>
                    </div>
                    
                    <div class='footer'>
                        <p>Precisa de ajuda? Entre em contato conosco:</p>
                        <p>Email: <a href='mailto:". EMAIL_FROM ."'>". EMAIL_FROM ."</a> | Telefone: ".APP_PHONE."</p>
            
                        
                        <p>Copyright &copy; ". APP_NAME ." ". date('Y') .". Todos os direitos reservados.</p>
                    </div>
                </div>
            </body>
            </html>";
            
            $mail->addAttachment(PDF_PATH . $ficheiro);
            
            $mail->Body = $html;
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
 

    // ENVIAR EMAIL AO CLIENTE O CANCELAMENTO DA ENCOMENDA
    // ===============================================================
    public function enviar_cancelamento_para_cliente($email_cliente, $encomenda){

        $mail = new PHPMailer(true);
        
        try {

            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = ' Encomenda Cancelada.';

            // mensagem
            $html = '
            <!DOCTYPE html>
            <html lang="pt">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title></title>
                <style>
                    body {
                        font-family: "Helvetica Neue", Arial, sans-serif;
                        line-height: 1.6;
                        background-color: #f7f7f7;
                        color: #333;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 20px;
                        border-radius: 8px;
                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                    }
                    .header {
                        background-color: #4CAF50;
                        color: white;
                        padding: 15px 20px;
                        border-radius: 8px 8px 0 0;
                        text-align: center;
                        margin: -20px -20px 20px -20px;
                    }
                    .logo {
                        font-size: 24px;
                        font-weight: bold;
                        margin-bottom: 5px;
                    }
                    .tagline {
                        font-size: 14px;
                        opacity: 0.9;
                    }
                    h2 {
                        color: #4CAF50;
                        border-bottom: 1px solid #eee;
                        padding-bottom: 10px;
                        margin-top: 0;
                    }
                    .order-number {
                        background-color: #f2f2f2;
                        padding: 10px 15px;
                        border-radius: 5px;
                        font-weight: bold;
                        display: inline-block;
                        margin: 10px 0;
                        border-left: 4px solid #4CAF50;
                    }
                    .message-box {
                        background-color: #fff8e1;
                        border-left: 4px solid #ff9800;
                        padding: 15px;
                        margin: 15px 0;
                        border-radius: 4px;
                    }
                    .button {
                        background-color: #4CAF50;
                        color: #fff;
                        padding: 10px 20px;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: bold;
                        display: inline-block;
                        margin-top: 15px;
                    }
                    .button:hover {
                        background-color: #3e8e41;
                    }
                    .footer {
                        background-color: #f9f9f9;
                        padding: 15px;
                        text-align: center;
                        font-size: 12px;
                        color: #777;
                        margin: 20px -20px -20px -20px;
                        border-radius: 0 0 8px 8px;
                        border-top: 1px solid #eee;
                    }
                    .contact-info {
                        margin-top: 15px;
                    }
                    .social-links {
                        margin: 10px 0;
                    }
                    .social-links a {
                        color: #4CAF50;
                        margin: 0 5px;
                        text-decoration: none;
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <div class="logo">'.APP_NAME.'</div>
                        <div class="tagline">O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</div>
                    </div>
                    <br>
                    <h2>Cancelamento de Encomenda</h2>
                    
                    <p>Olá,</p>
                    
                    <p>Lamentamos informar que sua encomenda com o número:</p>
                    <div class="order-number">Pedido: '.$encomenda.'</div>
                    
                    <p>foi cancelada. O motivo do cancelamento é:</p>
                    
                    <div class="message-box">
                        <p><strong>Devido a problemas de estoque ou indisponibilidade dos produtos selecionados, não conseguimos 
                        prosseguir com o envio da sua encomenda.</strong></p>
                    </div>
                    
                    <p>Pedimos sinceras desculpas pelo inconveniente. Convidamos você a visitar nossa loja novamente, onde temos muitas outras opções de produtos frescos e de qualidade.</p>
                    
                    <br>
                    <div class="footer">
                        <div class="contact-info">
                            <p>Precisa de ajuda? Entre em contato conosco</p>
                            <p>Email: <a href="mailto:'.EMAIL_FROM.'">'.EMAIL_FROM.'</a> | Telefone:'.APP_PHONE.'</p>
                        </div>
                        
                        <p>Copyright &copy; '.APP_NAME.' '.date('Y').'. Todos os direitos reservados.</p>
                    </div>
                </div>
            </body>
            </html>';

            $mail->Body = $html;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

   
    // ENVIAR EMAIL DE NOTIFICAÇÃO GERAL DE MUNDANÇA DE ESTADO DA ENCOMENDA
    // ===============================================================
    public function enviar_notificacao_mudanca_estado($email_cliente, $codigo_encomenda, $novo_estado, $nome_cliente){
        
        $mail = new PHPMailer(true);
        
        try {
            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = 'Atualização do Status da sua Encomenda #' . $codigo_encomenda;

            // Definir mensagem baseada no estado
            $mensagem_estado = '';
            $cor_estado = '#2196F3';
            
            switch($novo_estado) {
                case 'PENDENTE':
                    $mensagem_estado = 'Sua encomenda está aguardando confirmação de pagamento.';
                    $cor_estado = '#FF9800';
                    break;
                case 'EM PROCESSAMENTO':
                    $mensagem_estado = 'Sua encomenda foi confirmada e está sendo preparada pela nossa equipe.';
                    $cor_estado = '#2196F3';
                    break;
                case 'ENVIADA':
                    $mensagem_estado = 'Sua encomenda foi enviada e está a caminho do endereço de entrega.';
                    $cor_estado = '#4CAF50';
                    break;
                case 'CONCLUIDA':
                    $mensagem_estado = 'Sua encomenda foi entregue com sucesso!';
                    $cor_estado = '#4CAF50';
                    break;
                case 'CANCELADA':
                    $mensagem_estado = 'Infelizmente sua encomenda foi cancelada.';
                    $cor_estado = '#F44336';
                    break;
            }

            $html = "
            <html lang='pt-pt'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Atualização de Encomenda</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        background-color: #f8f9fa;
                        color: #495057;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }
                    .header {
                        text-align: center;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e9ecef;
                        margin-bottom: 25px;
                    }
                    .status-banner {
                        background-color: {$cor_estado};
                        color: white;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin-bottom: 25px;
                    }
                    .status-banner h2 {
                        margin: 0;
                        font-size: 24px;
                    }
                    .order-info {
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        margin-bottom: 20px;
                    }
                    .footer {
                        text-align: center;
                        padding-top: 20px;
                        border-top: 1px solid #e9ecef;
                        color: #6c757d;
                        font-size: 14px;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1 style='color: #28a745; margin: 0;'>".APP_NAME."</h1>
                        <p style='color: #6c757d; margin: 5px 0 0 0;'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                    </div>
                    
                    <div class='status-banner'>
                        <h2>Status Atualizado: {$novo_estado}</h2>
                    </div>
                    
                    <p>Olá <strong>{$nome_cliente}</strong>,</p>
                    
                    <p>Gostaríamos de informar que o status da sua encomenda foi atualizado:</p>
                    
                    <div class='order-info'>
                        <p><strong>Número da Encomenda:</strong> #{$codigo_encomenda}</p>
                        <p><strong>Novo Status:</strong> {$novo_estado}</p>
                        <p><strong>Informação:</strong> {$mensagem_estado}</p>
                    </div>
                    
                    <p>Obrigado por escolher o nosso serviço!</p>
                    
                    <div class='footer'>
                        <p>Precisa de ajuda? Entre em contato conosco:</p>
                        <p>Email: <a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a> | Telefone: ".APP_PHONE."</p>
                        <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>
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


    // ENVIAR EMAIL ESPECÍFICO PARA O ESTADO "EM PROCESSAMENTO"
    // ===============================================================
    public function enviar_notificacao_processamento($email_cliente, $codigo_encomenda, $nome_cliente, $lista_produtos){
        
        $mail = new PHPMailer(true);
        
        try {
            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = 'Encomenda em Preparação - #' . $codigo_encomenda;

            $html = "
            <html lang='pt-pt'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Encomenda em Preparação</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        background-color: #f8f9fa;
                        color: #495057;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }
                    .header {
                        text-align: center;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e9ecef;
                        margin-bottom: 25px;
                    }
                    .processing-banner {
                        background-color: #2196F3;
                        color: white;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin-bottom: 25px;
                    }
                    .info-box {
                        background-color: #e3f2fd;
                        border-left: 4px solid #2196F3;
                        padding: 15px;
                        margin: 20px 0;
                        border-radius: 4px;
                    }
                    .products-box {
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        margin: 20px 0;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1 style='color: #28a745; margin: 0;'>".APP_NAME."</h1>
                        <p style='color: #6c757d; margin: 5px 0 0 0;'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                    </div>
                    
                    <div class='processing-banner'>
                        <h2 style='margin: 0;'>🛍️ Encomenda em Preparação</h2>
                    </div>
                    
                    <p>Olá <strong>{$nome_cliente}</strong>,</p>
                    
                    <p>Ótimas notícias! Sua encomenda <strong>#{$codigo_encomenda}</strong> foi confirmada e nossa equipe já está preparando seus produtos com todo o cuidado.</p>
                    
                    <div class='info-box'>
                        <p><strong>📦 O que está acontecendo agora:</strong></p>
                        <ul>
                            <li>Seus produtos estão sendo separados</li>
                            <li>Nossa equipe verifica a qualidade de cada item</li>
                            <li>Tudo está sendo embalado com cuidado</li>
                        </ul>
                    </div>
                    
                    <p><strong>⏰ Tempo estimado de preparação:</strong> 30-45 minutos</p>
                    
                    <p>Assim que sua encomenda estiver pronta para envio, você receberá uma nova notificação com as informações de rastreamento.</p>
                    
                    <p>Obrigado pela sua preferência!</p>
                    
                    <div class='footer' style='text-align: center; padding-top: 20px; border-top: 1px solid #e9ecef; color: #6c757d; font-size: 14px;'>
                        <p>Precisa de ajuda? Entre em contato conosco:</p>
                        <p>Email: <a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a> | Telefone: ".APP_PHONE."</p>
                        <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>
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


    // ENVIAR EMAIL ESPECÍFICO PARA O ESTADO "ENVIADA"
    // ===============================================================
    public function enviar_notificacao_envio($email_cliente, $codigo_encomenda, $nome_cliente, $horario_entrega){
        
        $mail = new PHPMailer(true);
        
        try {
            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = 'Sua Encomenda foi Enviada! - #' . $codigo_encomenda;

            $html = "
            <html lang='pt-pt'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Encomenda Enviada</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        background-color: #f8f9fa;
                        color: #495057;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }
                    .header {
                        text-align: center;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e9ecef;
                        margin-bottom: 25px;
                    }
                    .shipped-banner {
                        background-color: #4CAF50;
                        color: white;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin-bottom: 25px;
                    }
                    .delivery-info {
                        background-color: #e8f5e9;
                        border-radius: 8px;
                        padding: 15px;
                        margin: 20px 0;
                        border: 1px solid #c8e6c9;
                    }
                    .tracking-box {
                        background-color: #fff3e0;
                        border-left: 4px solid #ff9800;
                        padding: 15px;
                        margin: 20px 0;
                        border-radius: 4px;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1 style='color: #28a745; margin: 0;'>".APP_NAME."</h1>
                        <p style='color: #6c757d; margin: 5px 0 0 0;'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                    </div>
                    
                    <div class='shipped-banner'>
                        <h2 style='margin: 0;'>🚚 Encomenda Enviada!</h2>
                    </div>
                    
                    <p>Olá <strong>{$nome_cliente}</strong>,</p>
                    
                    <p>Sua encomenda <strong>#{$codigo_encomenda}</strong> acabou de sair para entrega! 🎉</p>
                    
                    <div class='delivery-info'>
                        <h3 style='color: #2e7d32; margin-top: 0;'>📍 Informações de Entrega</h3>
                        <p><strong>Horário previsto:</strong> {$horario_entrega}</p>
                        <p><strong>Tempo estimado:</strong> Até 1 hora</p>
                        <p><strong>Transportadora:</strong> JF_TRANSP</p>
                    </div>
                    
                    <div class='tracking-box'>
                        <p><strong>📞 Contato da Transportadora:</strong></p>
                        <p>Para acompanhar sua entrega em tempo real ou qualquer questão, entre em contato direto com nossa transportadora:</p>
                        <p><strong>JF_TRANSP:</strong> ".APP_TRANSP."</p>
                    </div>
                    
                    <p><strong>🏠 Prepare-se para receber:</strong></p>
                    <ul>
                        <li>Mantenha-se disponível no horário informado</li>
                        <li>Tenha em mãos um documento de identificação</li>
                        <li>Confira os produtos no momento da entrega</li>
                    </ul>
                    
                    <p>Obrigado por escolher nossos serviços! Em breve seus produtos frescos estarão na sua mesa.</p>
                    
                    <div class='footer' style='text-align: center; padding-top: 20px; border-top: 1px solid #e9ecef; color: #6c757d; font-size: 14px;'>
                        <p>Precisa de ajuda? Entre em contato conosco:</p>
                        <p>Email: <a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a> | Telefone: ".APP_PHONE."</p>
                        <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>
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


    // ENVIAR EMAIL ESPECÍFICO PARA O ESTADO "CONCLUÍDA"
    // ===============================================================
    public function enviar_notificacao_conclusao($email_cliente, $codigo_encomenda, $nome_cliente){
        
        $mail = new PHPMailer(true);
        
        try {
            // opções do servidor
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = EMAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = EMAIL_FROM;
            $mail->Password   = EMAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = EMAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // emissor e recetor
            $mail->setFrom(EMAIL_FROM, APP_NAME);
            $mail->addAddress($email_cliente);

            // assunto
            $mail->isHTML(true);
            $mail->Subject = 'Encomenda Entregue com Sucesso! - #' . $codigo_encomenda;

            $html = "
            <html lang='pt-pt'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Encomenda Concluída</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        background-color: #f8f9fa;
                        color: #495057;
                        padding: 0;
                        margin: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }
                    .header {
                        text-align: center;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e9ecef;
                        margin-bottom: 25px;
                    }
                    .success-banner {
                        background-color: #4CAF50;
                        color: white;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin-bottom: 25px;
                    }
                    .feedback-box {
                        background-color: #e8f5e9;
                        border-radius: 8px;
                        padding: 15px;
                        margin: 20px 0;
                        border: 1px solid #c8e6c9;
                        text-align: center;
                    }
                    .promo-box {
                        background-color: #fff3e0;
                        border-left: 4px solid #ff9800;
                        padding: 15px;
                        margin: 20px 0;
                        border-radius: 4px;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1 style='color: #28a745; margin: 0;'>".APP_NAME."</h1>
                        <p style='color: #6c757d; margin: 5px 0 0 0;'>O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>
                    </div>
                    
                    <div class='success-banner'>
                        <h2 style='margin: 0;'>✅ Entrega Concluída!</h2>
                    </div>
                    
                    <p>Olá <strong>{$nome_cliente}</strong>,</p>
                    
                    <p>Sua encomenda <strong>#{$codigo_encomenda}</strong> foi entregue com sucesso! 🎉</p>
                    
                    <p>Esperamos que você esteja satisfeito com nossos produtos frescos e de qualidade.</p>
                    
                    <div class='feedback-box'>
                        <h3 style='color: #2e7d32; margin-top: 0;'>💭 Sua opinião é importante!</h3>
                        <p>Como foi sua experiência conosco? Sua avaliação nos ajuda a melhorar nossos serviços.</p>
                    </div>
                    
                    <div class='promo-box'>
                        <h3 style='color: #ef6c00; margin-top: 0;'>🎁 Oferta Especial</h3>
                        <p>Como agradecimento pela sua compra, você receberá ofertas exclusivas em breve!</p>
                        <p>Continue acompanhando nossos produtos e promoções.</p>
                    </div>
                    
                    <p><strong>🔄 Precisa de mais alguma coisa?</strong></p>
                    <p>Nossa loja está sempre aberta com produtos frescos, ofertas especiais e o mesmo atendimento de qualidade que você já conhece.</p>
                    
                    <p>Obrigado por confiar em nossos serviços! Esperamos vê-lo novamente em breve.</p>
                    
                    <div class='footer' style='text-align: center; padding-top: 20px; border-top: 1px solid #e9ecef; color: #6c757d; font-size: 14px;'>
                        <p>Dúvidas ou sugestões? Entre em contato conosco:</p>
                        <p>Email: <a href='mailto:".EMAIL_FROM."'>".EMAIL_FROM."</a> | Telefone: ".APP_PHONE."</p>
                        <p>Copyright &copy; ".APP_NAME." ".date('Y').". Todos os direitos reservados.</p>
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
    
    
    // ENVIAR EMAIL DE RECUPERAÇÃO DE SENHA
    // ===============================================================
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

