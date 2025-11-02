  <!-- // =================================================================
      // CONTROLADOR PRINCIPAL - RECUPERAÇÃO DE SENHA CORRIGIDA
      // ================================================================= -->
<?php
  use core\models\Clientes;
  use core\classes\EnviarEmail;

  // =================================================================
  // CONTROLADOR PRINCIPAL - RECUPERAÇÃO DE SENHA CORRIGIDA
  // =================================================================

  // Processar solicitação de recuperação de senha
  if(isset($_GET['a']) && $_GET['a'] == 'recuperar_senha_submit') {
      
      $email = $_POST['email_recuperacao'] ?? '';
      
      if(empty($email)) {
          $_SESSION['erro_recuperacao'] = 'Por favor, digite seu email.';
          header('Location: ?a=login');
          exit;
      }
      
      // Validar formato do email
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $_SESSION['erro_recuperacao'] = 'Por favor, digite um email válido.';
          header('Location: ?a=login');
          exit;
      }
      
      $clientes = new Clientes();
      
      // Solicitar recuperação de senha
      $resultado = $clientes->solicitar_recuperacao_senha($email);
      
      if($resultado) {
          // Enviar email de recuperação
          $email_enviado = $clientes->enviar_email_recuperacao_senha(
              $resultado['email'], 
              $resultado['nome'], 
              $resultado['token']
          );
          
          if($email_enviado) {
              $_SESSION['sucesso_recuperacao'] = 'Link de recuperação enviado para seu email. Verifique sua caixa de entrada.';
          } else {
              $_SESSION['erro_recuperacao'] = 'Erro ao enviar email. Tente novamente mais tarde.';
          }
      } else {
          // Por segurança, sempre mostrar mensagem de sucesso mesmo se email não existir
          $_SESSION['sucesso_recuperacao'] = 'Se este email estiver cadastrado, você receberá um link de recuperação.';
      }
      
      header('Location: ?a=login');
      exit;
  }

  // Exibir página de redefinição de senha
  if(isset($_GET['a']) && $_GET['a'] == 'redefinir_senha') {
      
      $token = $_GET['token'] ?? '';
      
      if(empty($token)) {
          $_SESSION['erro'] = 'Link de recuperação inválido.';
          header('Location: ?a=login');
          exit;
      }
      
      $clientes = new Clientes();
      $cliente = $clientes->validar_token_recuperacao($token);
      
      if(!$cliente) {
          $_SESSION['erro'] = 'Link de recuperação inválido ou expirado.';
          header('Location: ?a=login');
          exit;
      }
      
      // Incluir página de redefinição
      include 'views/redefinir_senha.php';
      exit;
  }

  // Processar nova senha
  if(isset($_GET['a']) && $_GET['a'] == 'redefinir_senha_submit') {
      
      $token = $_POST['token'] ?? '';
      $nova_senha = $_POST['nova_senha'] ?? '';
      $confirmar_senha = $_POST['confirmar_senha'] ?? '';
      
      // Validações
      if(empty($nova_senha) || empty($confirmar_senha)) {
          $_SESSION['erro_redefinicao'] = 'Por favor, preencha todos os campos.';
          header('Location: ?a=redefinir_senha&token=' . urlencode($token));
          exit;
      }
      
      if(strlen($nova_senha) < 6) {
          $_SESSION['erro_redefinicao'] = 'A senha deve ter pelo menos 6 caracteres.';
          header('Location: ?a=redefinir_senha&token=' . urlencode($token));
          exit;
      }
      
      if($nova_senha !== $confirmar_senha) {
          $_SESSION['erro_redefinicao'] = 'As senhas não coincidem.';
          header('Location: ?a=redefinir_senha&token=' . urlencode($token));
          exit;
      }
      
      $clientes = new Clientes();
      $sucesso = $clientes->redefinir_senha($token, $nova_senha);
      
      if($sucesso) {
          $_SESSION['sucesso'] = 'Senha redefinida com sucesso! Faça login com sua nova senha.';
          header('Location: ?a=login');
      } else {
          $_SESSION['erro_redefinicao'] = 'Link inválido ou expirado. Solicite uma nova recuperação.';
          header('Location: ?a=login');
      }
      
      exit;
  }
?>

    <!-- CSS DO MODAL RECUPERAR SENHA -->
    <style>
                /* MODAL RESPONSIVO - Mantendo todas as classes existentes */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            /* Melhorias para responsividade */
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 400px;
            border-radius: 5px;
            /* Melhorias para responsividade */
            max-width: 90%;
            min-width: 280px;
            box-sizing: border-box;
            position: relative;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            /* Melhorias para responsividade */
            line-height: 1;
            padding: 0;
            background: none;
            border: none;
            position: absolute;
            top: 15px;
            right: 20px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .close:hover {
            color: black;
            background-color: #f1f1f1;
        }

        .forgot-password-link {
            color:rgb(10, 69, 133);
            cursor: pointer;
            text-decoration: underline;
        }

        .forgot-password-link:hover {
            color:rgb(6, 52, 102);
        }

        /* ESTILOS PARA ALERTAS */
        .alert {
            padding: 12px 20px;
            margin: 15px 0;
            border: 1px solid;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            position: relative;
            /* Melhorias para responsividade */
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
        }

        .text-center {
            text-align: center;
        }

        /* ANIMAÇÃO PARA ALERTAS */
        .alert {
            opacity: 0;
            transform: translateY(-10px);
            animation: slideIn 0.3s ease-out forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-valid {
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }

        .input-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }

        .loading-spinner {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .submit-btn:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* MEDIA QUERIES PARA RESPONSIVIDADE */

        /* Tablets (768px e abaixo) */
        @media screen and (max-width: 768px) {
            .modal-content {
                width: 85%;
                margin: 10% auto;
                padding: 25px 20px;
                max-height: 80vh;
                overflow-y: auto;
            }
            
            .close {
                font-size: 24px;
                top: 12px;
                right: 15px;
                width: 28px;
                height: 28px;
            }
            
            .alert {
                padding: 10px 15px;
                margin: 12px 0;
                font-size: 13px;
            }
        }

        /* Smartphones (480px e abaixo) */
        @media screen and (max-width: 480px) {
            .modal-content {
                width: 95%;
                margin: 5% auto;
                padding: 20px 15px;
                border-radius: 8px;
                max-height: 90vh;
                overflow-y: auto;
            }
            
            .modal-content h3 {
                font-size: 18px;
                margin-bottom: 15px;
                padding-right: 30px;
            }
            
            .modal-content p {
                font-size: 14px;
                margin-bottom: 15px;
                line-height: 1.4;
            }
            
            .close {
                font-size: 22px;
                top: 10px;
                right: 12px;
                width: 26px;
                height: 26px;
            }
            
            .alert {
                padding: 8px 12px;
                margin: 10px 0;
                font-size: 12px;
                border-radius: 6px;
            }
            
            /* Melhorar campos de input no mobile */
            .modal input[type="email"] {
                font-size: 16px; /* Evita zoom no iOS */
                padding: 12px 10px;
                border-radius: 6px;
            }
            
            .modal button {
                padding: 12px 20px;
                font-size: 14px;
                border-radius: 6px;
                min-height: 44px; /* Altura mínima para touch */
            }
        }

        /* Smartphones pequenos (320px e abaixo) */
        @media screen and (max-width: 320px) {
            .modal-content {
                width: 98%;
                margin: 2% auto;
                padding: 15px 10px;
                min-width: auto;
            }
            
            .modal-content h3 {
                font-size: 16px;
                margin-bottom: 12px;
            }
            
            .modal-content p {
                font-size: 13px;
                margin-bottom: 12px;
            }
            
            .close {
                font-size: 20px;
                top: 8px;
                right: 10px;
                width: 24px;
                height: 24px;
            }
            
            .alert {
                padding: 6px 8px;
                margin: 8px 0;
                font-size: 11px;
            }
            
            .modal input[type="email"] {
                padding: 10px 8px;
            }
            
            .modal button {
                padding: 10px 15px;
                font-size: 13px;
                min-height: 42px;
            }
        }

        /* Landscape em dispositivos móveis */
        @media screen and (max-height: 500px) and (orientation: landscape) {
            .modal-content {
                margin: 2% auto;
                max-height: 95vh;
                overflow-y: auto;
            }
            
            .modal-content h3 {
                margin-bottom: 10px;
            }
            
            .modal-content p {
                margin-bottom: 10px;
            }
            
            .alert {
                margin: 8px 0;
                padding: 6px 12px;
            }
        }

        /* Telas muito grandes (1200px e acima) */
        @media screen and (min-width: 1200px) {
            .modal-content {
                width: 450px;
                padding: 30px;
            }
            
            .close {
                font-size: 30px;
                top: 20px;
                right: 25px;
                width: 32px;
                height: 32px;
            }
            
            .alert {
                padding: 15px 25px;
                font-size: 15px;
            }
        }

        /* Melhorias para acessibilidade e usabilidade */
        @media (prefers-reduced-motion: reduce) {
            .modal-content,
            .alert,
            .close {
                transition: none;
                animation: none;
            }
            
            @keyframes slideIn {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        }

        /* Melhorias para dispositivos touch */
        @media (hover: none) and (pointer: coarse) {
            .close {
                min-width: 44px;
                min-height: 44px;
                width: 44px;
                height: 44px;
            }
            
            .forgot-password-link {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                padding: 8px 4px;
            }
        }
    </style>

<body>
    <main class="main_login">   
        <div class="container_login">     
            <div class="header_login">         
                <img src="assets/images/sistema/Logo_00.png" alt="Logo">     
            </div>           
            
            <!-- CONTAINER DE LOGIN -->     
            <div class="formulario_login">       
                <a href="##" class="titulo_login">           
                    <h3 style="color: #000;">Iniciar sessão</h3>       
                </a>               
                
                <!-- EXIBIR MENSAGENS DE SUCESSO/ERRO PRINCIPAIS -->
                <?php if(isset($_SESSION['sucesso'])): ?>
                    <div class="alert alert-success text-center">
                        <?= htmlspecialchars($_SESSION['sucesso']) ?>
                        <?php unset($_SESSION['sucesso']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['erro'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= htmlspecialchars($_SESSION['erro']) ?>
                        <?php unset($_SESSION['erro']); ?>
                    </div>
                <?php endif; ?>
                
                <!--FORMULÁRIO DE INICAR SESSÃO DO CLIENTE -->       
                <form action="?a=login_submit" method="post">         
                    <div class="input-grou">           
                        <label for="email">Email:</label>           
                        <input type="email" name="text_usuario" id="email" placeholder="Digite seu email" required>         
                    </div>                    
                    
                    <div class="input-grou">             
                        <label for="password">Senha:</label>             
                        <input type="password" name="text_senha" id="password" placeholder="Digite sua senha" required>         
                    </div>                    
                    
                    <p class="link_criar">Não tem uma Conta? <a href="?a=novo_cliente" class="link_nova_conta">Criar nova conta</a></p>         
                    <p class="text-center"><span class="forgot-password-link" onclick="abrirModalEsqueciSenha()">Recuperar Senha</span></p>                    
                    
                    <button type="submit" class="submit-btn">Entrar</button>                    
                </form>     
            </div>   
        </div> 
    </main>

    <!-- MODAL RECUPERAR SENHA -->
    <div id="modalEsqueciSenha" class="modal">
        <div class="modal-content">
            <span class="close" onclick="fecharModalEsqueciSenha()">&times;</span>
            <h3 class="text-center">Recuperar Senha</h3>
            <p>Digite seu email para receber o link de recuperação:</p>
            
            <form action="?a=recuperar_senha_submit" method="post">
                <div class="input-grou">
                    <label for="email_recuperacao">Email:</label>
                    <input type="email" name="email_recuperacao" id="email_recuperacao" placeholder="Digite seu email" required>
                </div>
                <br>
                <button type="submit" class="submit-btn">Enviar Link de Recuperação</button>
            </form>
            
            <!-- EXIBIR MENSAGENS DE RECUPERAÇÃO NO MODAL -->
            <div id="mensagensModal">
                <?php if(isset($_SESSION['sucesso_recuperacao'])): ?>
                    <div class="alert alert-success text-center">
                        <?= htmlspecialchars($_SESSION['sucesso_recuperacao']) ?>
                        <?php unset($_SESSION['sucesso_recuperacao']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['erro_recuperacao'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= htmlspecialchars($_SESSION['erro_recuperacao']) ?>
                        <?php unset($_SESSION['erro_recuperacao']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // VARIÁVEIS GLOBAIS
        let modalAberto = false;
        
        // INICIALIZAÇÃO
        document.addEventListener('DOMContentLoaded', function() {
            inicializarModal();
            verificarMensagensSession();
        });

        // FUNÇÃO DE INICIALIZAÇÃO DO MODAL
        function inicializarModal() {
            // Função para abrir modal
            window.abrirModalEsqueciSenha = function() {
                const modal = document.getElementById('modalEsqueciSenha');
                modal.style.display = 'block';
                modalAberto = true;
                
                // Limpar mensagens dinâmicas anteriores
                limparMensagensDinamicas();
                
                // Focar no campo email
                setTimeout(() => {
                    document.getElementById('email_recuperacao').focus();
                }, 100);
            }
            
            // Função para fechar modal
            window.fecharModalEsqueciSenha = function() {
                const modal = document.getElementById('modalEsqueciSenha');
                modal.style.display = 'none';
                modalAberto = false;
                
                // Limpar formulário
                document.getElementById('email_recuperacao').value = '';
                limparMensagensDinamicas();
            }
            
            // Fechar modal ao clicar fora dele
            window.onclick = function(event) {
                const modal = document.getElementById('modalEsqueciSenha');
                if (event.target == modal) {
                    fecharModalEsqueciSenha();
                }
            }
            
            // Processar formulário de recuperação
            const formRecuperacao = document.querySelector('#modalEsqueciSenha form');
            if (formRecuperacao) {
                formRecuperacao.addEventListener('submit', function(e) {
                    e.preventDefault();
                    processarRecuperacaoSenha();
                });
            }
            
            // Validação em tempo real do email
            const emailInput = document.getElementById('email_recuperacao');
            if (emailInput) {
                emailInput.addEventListener('input', validarEmailTempo);
                emailInput.addEventListener('blur', validarEmailCompleto);
            }
            
            // Adicionar Enter para submeter formulário
            document.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && modalAberto) {
                    const email = document.getElementById('email_recuperacao').value.trim();
                    if (email) {
                        processarRecuperacaoSenha();
                    }
                }
            });
        }

        // VERIFICAR SE HÁ MENSAGENS DE SESSÃO PARA EXIBIR NO MODAL
        function verificarMensagensSession() {
            const mensagensModal = document.querySelector('#mensagensModal');
            const temMensagem = mensagensModal && mensagensModal.querySelector('.alert');
            
            if (temMensagem) {
                // Abrir modal automaticamente se houver mensagem
                abrirModalEsqueciSenha();
                
                // Auto-fechar modal após 5 segundos se for mensagem de sucesso
                if (temMensagem.classList.contains('alert-success')) {
                    setTimeout(() => {
                        fecharModalEsqueciSenha();
                    }, 5000);
                }
            }
        }

        // FUNÇÃO PRINCIPAL DE PROCESSAMENTO
        function processarRecuperacaoSenha() {
            const email = document.getElementById('email_recuperacao').value.trim();
            const submitBtn = document.querySelector('#modalEsqueciSenha button[type="submit"]');
            
            // Limpar mensagens dinâmicas anteriores
            limparMensagensDinamicas();
            
            // Validações do lado cliente
            if (!validarEmail(email)) {
                return;
            }
            
            // Desabilitar botão e mostrar loading
            desabilitarBotao(submitBtn, true);
            
            // Submeter formulário normalmente (sem AJAX para evitar problemas de sessão)
            document.querySelector('#modalEsqueciSenha form').submit();
        }

        // VALIDAÇÕES
        function validarEmail(email) {
            if (!email) {
                mostrarMensagemDinamica('Por favor, digite seu email.', 'erro');
                document.getElementById('email_recuperacao').focus();
                return false;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                mostrarMensagemDinamica('Por favor, digite um email válido.', 'erro');
                document.getElementById('email_recuperacao').focus();
                return false;
            }
            
            return true;
        }

        function validarEmailTempo() {
            const email = document.getElementById('email_recuperacao').value.trim();
            const input = document.getElementById('email_recuperacao');
            
            // Remover classes de validação anteriores
            input.classList.remove('input-valid', 'input-invalid');
            
            if (email && email.length > 3) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailRegex.test(email)) {
                    input.classList.add('input-valid');
                } else {
                    input.classList.add('input-invalid');
                }
            }
        }

        function validarEmailCompleto() {
            const email = document.getElementById('email_recuperacao').value.trim();
            const input = document.getElementById('email_recuperacao');
            
            if (email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    input.classList.add('input-invalid');
                    mostrarMensagemDinamica('Email inválido', 'aviso');
                } else {
                    input.classList.remove('input-invalid');
                    input.classList.add('input-valid');
                    limparMensagensDinamicas();
                }
            }
        }

        // FUNÇÕES UTILITÁRIAS
        function desabilitarBotao(botao, desabilitar) {
            if (desabilitar) {
                botao.disabled = true;
                botao.innerHTML = '<span class="loading-spinner"></span> Enviando link...';
            } else {
                botao.disabled = false;
                botao.innerHTML = 'Enviar Link de Recuperação';
            }
        }

        function mostrarMensagemDinamica(mensagem, tipo) {
            // Remover mensagens dinâmicas existentes
            limparMensagensDinamicas();
            
            // Criar nova mensagem
            const div = document.createElement('div');
            div.className = `alert alert-${tipo === 'erro' ? 'danger' : tipo === 'sucesso' ? 'success' : 'warning'} text-center mensagem-dinamica`;
            div.innerHTML = htmlspecialchars(mensagem);
            
            // Inserir na área de mensagens do modal
            const mensagensModal = document.getElementById('mensagensModal');
            mensagensModal.appendChild(div);
            
            // Auto remover mensagens de aviso após 3 segundos
            if (tipo === 'aviso') {
                setTimeout(() => {
                    if (div.parentNode) {
                        div.remove();
                    }
                }, 3000);
            }
        }

        function limparMensagensDinamicas() {
            const mensagens = document.querySelectorAll('#modalEsqueciSenha .mensagem-dinamica');
            mensagens.forEach(msg => msg.remove());
        }
        
        // FUNÇÃO PARA ESCAPAR HTML (segurança)
        function htmlspecialchars(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
    </script>
</body>
