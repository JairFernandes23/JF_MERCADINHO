<main class="main_cadastro">   
  <div class="container_cadastro">     
    <div class="header_cadastro">         
      <img src="assets/images/sistema/Logo_00.png">     
    </div>          
    
    <!-- CONTAINER DE CADASTRO -->     
    <div class="formulario_cadastro">       
      <a href="##" class="titulo_login">           
        <h3 style="color: #000;">Criar nova conta</h3>       
      </a>     
      
      <!-- MOSTRAR MENSAGEM DE ERRO -->
      <?php if(isset($_SESSION['erro'])): ?>           
          <div class="alert alert-danger text-center">             
            <?= $_SESSION['erro'] ?>             
            <?php unset($_SESSION['erro']); ?>           
          </div>         
        <?php endif; ?>    
      
      <!-- FORMULÁRIO PARA CRIAR NOVO CLIENTE -->       
      <form action="?a=criar_cliente" method="post" id="formCadastro">         
        <div class="input-grou">           
          <label for="email">Email:</label>           
          <input type="email" name="text_email" id="email" placeholder="Digite seu email" required>         
          <span class="error-message" id="emailError"></span>
        </div>                    
        
        <div class="input-grou">           
          <label for="password_1">Senha:</label>           
          <input type="password" name="text_senha_1" id="password_1" placeholder="Digite sua senha" required>         
          <span class="error-message" id="password1Error"></span>
        </div>                  
        
        <div class="input-grou">           
          <label for="password_2">Repetir a senha:</label>           
          <input type="password" name="text_senha_2" id="password_2" placeholder="Repita sua senha" required>         
          <span class="error-message" id="password2Error"></span>
        </div>                  
        
        <div class="input-grou">           
          <label for="nome_completo">Nome Completo:</label>           
          <input type="text" name="text_nome_completo" id="nome_completo" placeholder="Digite seu nome completo" required>         
          <span class="error-message" id="nomeError"></span>
        </div>                  
        
        <div class="input-grou">           
          <label for="morada">Morada:</label>           
          <input type="text" name="text_morada" id="morada" placeholder="Digite sua morada" required>         
          <span class="error-message" id="moradaError"></span>
        </div>                  
        
        <div class="input-grou">           
          <label for="cidade">Cidade:</label>           
          <input type="text" name="text_cidade" id="cidade" placeholder="Digite sua cidade" required>         
          <span class="error-message" id="cidadeError"></span>
        </div>                  
        
        <div class="input-grou">             
          <label for="telefone">Telefone:</label>             
          <input type="text" name="text_telefone" id="telefone" placeholder="9XX-XXX-XXX" maxlength="11">         
          <span class="error-message" id="telefoneError"></span>
        </div>                    
        
        <p class="link_login">Já tem uma Conta? <a href="?a=login" class="link_nova_conta">Fazer login</a></p>                    
        
        <button type="submit" class="submit-btn">Criar conta</button>                    
        
      </form>     
    </div>   
  </div> 
</main>

<style>
  .error-message {
    color: #d32f2f;
    font-size: 12px;
    margin-top: 4px;
    display: block;
    min-height: 16px;
  }

  .input-grou.error input {
    border: 1px solid #d32f2f;
    background-color: #fff5f5;
  }

  .input-grou.success input {
    border: 1px solid #2e7d32;
    background-color: #f1f8e9;
  }

  .input-grou input {
    transition: border-color 0.3s ease, background-color 0.3s ease;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('formCadastro');
      const inputs = {
          email: document.getElementById('email'),
          password1: document.getElementById('password_1'),
          password2: document.getElementById('password_2'),
          nome: document.getElementById('nome_completo'),
          morada: document.getElementById('morada'),
          cidade: document.getElementById('cidade'),
          telefone: document.getElementById('telefone')
      };

      const errorElements = {
          email: document.getElementById('emailError'),
          password1: document.getElementById('password1Error'),
          password2: document.getElementById('password2Error'),
          nome: document.getElementById('nomeError'),
          morada: document.getElementById('moradaError'),
          cidade: document.getElementById('cidadeError'),
          telefone: document.getElementById('telefoneError')
      };

      // Validação de email
      function validateEmail(email) {
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          return emailRegex.test(email);
      }

      // Validação de senha
      function validatePassword(password) {
          return password.length >= 6;
      }

      // Validação de nome completo
      function validateNome(nome) {
          const nomeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
          return nomeRegex.test(nome.trim()) && nome.trim().split(' ').length >= 2;
      }

      // Validação de morada
      function validateMorada(morada) {
          return morada.trim().length >= 5;
      }

      // Validação de cidade
      function validateCidade(cidade) {
          const cidadeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
          return cidadeRegex.test(cidade.trim());
      }

      // Validação de telefone angolano
      function validateTelefoneAngolano(telefone) {
          // Remove espaços, traços e outros caracteres não numéricos
          const numeroLimpo = telefone.replace(/\D/g, '');
          
          // Telefones angolanos começam com 9 e têm 9 dígitos
          const telefoneRegex = /^9[0-9]{8}$/;
          return telefoneRegex.test(numeroLimpo);
      }

      // Função para formatar telefone
      function formatTelefone(value) {
          const numeroLimpo = value.replace(/\D/g, '');
          if (numeroLimpo.length <= 3) {
              return numeroLimpo;
          } else if (numeroLimpo.length <= 6) {
              return numeroLimpo.replace(/(\d{3})(\d+)/, '$1-$2');
          } else {
              return numeroLimpo.replace(/(\d{3})(\d{3})(\d+)/, '$1-$2-$3');
          }
      }

      // Função para mostrar erro
      function showError(input, errorElement, message) {
          input.parentElement.classList.add('error');
          input.parentElement.classList.remove('success');
          errorElement.textContent = message;
      }

      // Função para mostrar sucesso
      function showSuccess(input, errorElement) {
          input.parentElement.classList.add('success');
          input.parentElement.classList.remove('error');
          errorElement.textContent = '';
      }

      // Validação em tempo real para email
      inputs.email.addEventListener('blur', function() {
          const email = this.value.trim();
          if (!email) {
              showError(this, errorElements.email, 'Email é obrigatório');
          } else if (!validateEmail(email)) {
              showError(this, errorElements.email, 'Digite um email válido');
          } else {
              showSuccess(this, errorElements.email);
          }
      });

      // Validação em tempo real para senha
      inputs.password1.addEventListener('input', function() {
          const password = this.value;
          if (!password) {
              showError(this, errorElements.password1, 'Senha é obrigatória');
          } else if (!validatePassword(password)) {
              showError(this, errorElements.password1, 'Senha deve ter pelo menos 6 caracteres');
          } else {
              showSuccess(this, errorElements.password1);
          }
          
          // Revalida a confirmação da senha se já foi preenchida
          if (inputs.password2.value) {
              inputs.password2.dispatchEvent(new Event('blur'));
          }
      });

      // Validação para confirmação de senha
      inputs.password2.addEventListener('blur', function() {
          const password2 = this.value;
          const password1 = inputs.password1.value;
          
          if (!password2) {
              showError(this, errorElements.password2, 'Confirme sua senha');
          } else if (password1 !== password2) {
              showError(this, errorElements.password2, 'As senhas não coincidem');
          } else {
              showSuccess(this, errorElements.password2);
          }
      });

      // Validação para nome completo
      inputs.nome.addEventListener('blur', function() {
          const nome = this.value.trim();
          if (!nome) {
              showError(this, errorElements.nome, 'Nome completo é obrigatório');
          } else if (!validateNome(nome)) {
              showError(this, errorElements.nome, 'Digite um nome e sobrenome válidos');
          } else {
              showSuccess(this, errorElements.nome);
          }
      });

      // Validação para morada
      inputs.morada.addEventListener('blur', function() {
          const morada = this.value.trim();
          if (!morada) {
              showError(this, errorElements.morada, 'Morada é obrigatória');
          } else if (!validateMorada(morada)) {
              showError(this, errorElements.morada, 'Digite uma morada válida (mínimo 5 caracteres)');
          } else {
              showSuccess(this, errorElements.morada);
          }
      });

      // Validação para cidade
      inputs.cidade.addEventListener('blur', function() {
          const cidade = this.value.trim();
          if (!cidade) {
              showError(this, errorElements.cidade, 'Cidade é obrigatória');
          } else if (!validateCidade(cidade)) {
              showError(this, errorElements.cidade, 'Digite uma cidade válida');
          } else {
              showSuccess(this, errorElements.cidade);
          }
      });

      // Formatação e validação do telefone
      inputs.telefone.addEventListener('input', function() {
          const valor = this.value;
          this.value = formatTelefone(valor);
      });

      inputs.telefone.addEventListener('blur', function() {
          const telefone = this.value.trim();
          if (telefone && !validateTelefoneAngolano(telefone)) {
              showError(this, errorElements.telefone, 'Digite um número angolano válido (9XXXXXXXX)');
          } else {
              showSuccess(this, errorElements.telefone);
          }
      });

      // Validação geral no envio do formulário
      form.addEventListener('submit', function(e) {
          let isValid = true;

          // Validar email
          const email = inputs.email.value.trim();
          if (!email || !validateEmail(email)) {
              showError(inputs.email, errorElements.email, 'Digite um email válido');
              isValid = false;
          }

          // Validar senha
          const password1 = inputs.password1.value;
          if (!password1 || !validatePassword(password1)) {
              showError(inputs.password1, errorElements.password1, 'Senha deve ter pelo menos 6 caracteres');
              isValid = false;
          }

          // Validar confirmação de senha
          const password2 = inputs.password2.value;
          if (!password2 || password1 !== password2) {
              showError(inputs.password2, errorElements.password2, 'As senhas não coincidem');
              isValid = false;
          }

          // Validar nome
          const nome = inputs.nome.value.trim();
          if (!nome || !validateNome(nome)) {
              showError(inputs.nome, errorElements.nome, 'Digite um nome e sobrenome válidos');
              isValid = false;
          }

          // Validar morada
          const morada = inputs.morada.value.trim();
          if (!morada || !validateMorada(morada)) {
              showError(inputs.morada, errorElements.morada, 'Digite uma morada válida');
              isValid = false;
          }

          // Validar cidade
          const cidade = inputs.cidade.value.trim();
          if (!cidade || !validateCidade(cidade)) {
              showError(inputs.cidade, errorElements.cidade, 'Digite uma cidade válida');
              isValid = false;
          }

          // Validar telefone (opcional, mas se preenchido deve ser válido)
          const telefone = inputs.telefone.value.trim();
          if (telefone && !validateTelefoneAngolano(telefone)) {
              showError(inputs.telefone, errorElements.telefone, 'Digite um número angolano válido');
              isValid = false;
          }

          if (!isValid) {
              e.preventDefault();
              // Focar no primeiro campo com erro
              const firstError = form.querySelector('.input-grou.error input');
              if (firstError) {
                  firstError.focus();
              }
          }
      });

      // Limpar erros quando o usuário começar a digitar
      Object.keys(inputs).forEach(key => {
          inputs[key].addEventListener('input', function() {
              if (this.parentElement.classList.contains('error')) {
                  this.parentElement.classList.remove('error');
                  errorElements[key].textContent = '';
              }
          });
      });
  });
</script>