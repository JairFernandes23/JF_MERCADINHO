<?php

    // DEFINIÇÕES PADRÃO DO SITE
    define('APP_NAME',             'JF_MERCADINHO');
    define('APP_VERSION',          '');
    define('APP_PHONE',            '(+244) 976 543 210');
    define('APP_TRANSP',           '920 000 426');
    define('APP_WHATSAPP',         '(+244) 951 224 674');
    define('APP_LOCALIZADO',       'Av.Pedro de Castro Van-Dúnem Loy, Projecto Nova Vida, Rua 12');


    // CAMINHO DA URL              SERVIDOR PADRÃO - http://localhost:3000/public/
    define('BASE_URL',             'http://localhost:3000/public/' );//'); // https://romana-unpreventative-shelia.ngrok-free.dev/jf_mercadinho/public/  Subtituir URL actual 


    // ESTADO DA ENCOMENDA
    define('STATUS',               ['PENDENTE','EM PROCESSAMENTO','ENVIADA','CANCELADA','CONCLUIDA']);


    // MYSQL CONEXÃO
    define('MYSQL_SERVER',       'localhost:3307'); // Subtituir 127.0.0.1 por localhost
    define('MYSQL_DATABASE',     'jf_mercadinho');
    define('MYSQL_USER',         'root');
    define('MYSQL_PASS',         '1234567890');
    define('MYSQL_CHARSET',      'utf8');


    // AES ENCRIPTAÇÃO
    define('AES_KEY',           'qs8BzdLD8N7qJgqJ3qmGsuh8HMhCWqG4');
    define('AES_IV',            'WSzH6HcdZAYdQ9be');


    // EMAIL
    define('EMAIL_HOST',        'smtp.gmail.com');
    define('EMAIL_FROM',        'jfmercadinho47@gmail.com');
    define('EMAIL_PASS',        'wxdk sbxz gthd umsi');
    define('EMAIL_PORT',        587);


    // PDF
    define('PDF_PATH',   'C:/laragon/www/JF_MERCADINHO/pdfs/');
