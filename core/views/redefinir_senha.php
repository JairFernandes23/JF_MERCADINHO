<body>
    <main class="main_login">
        <div class="container_login">
            <div class="header_login">
                <img src="assets/images/sistema/Logo_00.png" alt="Logo">
            </div>
            
            <div class="formulario_login">
                <div class="titulo_login">
                    <h3 >Redefinir Senha</h3>
                </div>
                        <!-- EXIBIR MENSAGENS DE ERRO -->
                    <?php if(isset($_SESSION['erro_redefinicao'])): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($_SESSION['erro_redefinicao']) ?>
                            <?php unset($_SESSION['erro_redefinicao']); ?>
                        </div>
                    <?php endif; ?>
                <form action="?a=redefinir_senha_submit" method="post">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <div class="input-grou">
                        <label for="nova_senha">Nova Senha:</label>
                        <input type="password" name="nova_senha" id="nova_senha" placeholder="Digite sua nova senha" required>
                    </div>
                     
                    <div class="input-grou">
                        <label for="confirmar_senha">Confirmar Senha:</label>
                        <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirme sua nova senha" required>
                    </div>
                    
                    <button type="submit" class="submit-btns mb-3">Atualizar Senha</button>
                    
                </form>
                
                <div class="submit-btn text-center ">
                    <a href="?a=login" class="text-white">← Voltar ao Login</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>