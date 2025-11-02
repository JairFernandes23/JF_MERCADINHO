
<body>
    <div class="conteudo-pagina">
        <div class="painel-conta">
            <!-- MENU LATERAL COM INFORMAÇÕES DO USUÁRIO -->
            <div class="buttons">
                <?php include(__DIR__ . '/perfil_navegacao.php')?>          
            </div>
            
            <!-- ÁREA DE CONTEÚDO PRINCIPAL -->
            <div class="conteudo-principal">
                <div class="topo-conteudo">
                    <h2 class="titulo-secao">Alterar a senha</h2>
                </div>

                <!-- MENSAGEM DE CONDICIONAL -->
                <?php if(isset($_SESSION['erro'])):?>
                    <div class="alert alert-danger text-center">
                        <?= $_SESSION['erro'] ?>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>
                
                <!-- FORMULÁRIO DE ALTERAR SENHA -->
                <div class="grade-informacoes_senha">
                    <form class="container_senha" action="?a=alterar_password_submit" method="post">
                        <div class="altera-dados">
                            <label for="senha_atual">Senha atual:</label>
                            <input type="password" maxlength="30" name="text_senha_atual" class="form-control" required >
                        </div>

                        <div class="altera-dados">
                            <label for="nova_senha">Nova senha:</label>
                            <input type="password" maxlength="30" name="text_nova_senha"  class="form-control" required >
                        </div>

                        <div class="altera-dados">
                            <label for="repetir_nova_senha">Repetir nova senha:</label>
                            <input type="password" maxlength="30" name="text_repetir_nova_senha"  class="form-control" required >
                        </div>


                        <div class="acoes-form my-3">
                            <a href="?a=perfil" class="btn_senha btn-primary_senha">Cancelar</a>
                            <button type="submit" class="btn_senha btn-success_senha">Salvar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</body>