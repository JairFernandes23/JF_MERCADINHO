
<main class="main_admin">
  <div class="container_admin">
    <div class="formulario_admin">
      <a href="##" class="titulo_admin"><h3>ADMIN</h3></a>

      <!--MOSTRAR MENSAGEM DE ERRO NO LOGIN -->
      <?php if(isset($_SESSION['erro'])): ?>
          <div class="alert alert-danger text-center">
            <?= $_SESSION['erro'] ?>
            <?php unset($_SESSION['erro']); ?>
          </div>
        <?php endif; ?>

        <form action="?a=admin_login_submit" method="post">
            <div class="input-grou">
            <label for="email">Administrador:</label>
            <input type="email" name="text_admin" placeholder="Digite o email do admin" required>
            </div>

            <div class="input-grou">
            <label for="password">Senha :</label>
            <input type="password" name="text_senha" placeholder="Digite a senha do admin" required >
            </div>

            <button type="submit" class="submit-btn">Entrar</button>

        </form>
    </div>
  </div>
</main>

