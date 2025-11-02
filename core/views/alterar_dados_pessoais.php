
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
                    <h2 class="titulo-secao">Alterar dados pessoais</h2>
                </div>

                <!-- Mensagem de erro condicional -->
                <?php if(isset($_SESSION['erro'])):?>
                    <div class="alert alert-danger text-center">
                        <?= $_SESSION['erro'] ?>
                        <?php unset($_SESSION['erro']) ?>
                    </div>
                <?php endif; ?>       
                
                <!-- FORMULÁRIO DE ALTERAR DADOS -->
                <div class="grade-informacoes_dados">
                    <form class="container_editar_dados" action="?a=alterar_dados_pessoais_submit" method="post" id="formAlterarDados" novalidate>
                        <div class="altera-dados">
                            <label for="email">Email</label>
                            <input type="email" id="email" maxlength="50" name="text_email" class="form-control" required value="<?= $dados_pessoais->email ?>">
                            <div class="erro-validacao" id="erro-email"></div>
                        </div>
                                         
                        <div class="altera-dados">
                            <label for="nome_completo">Nome completo</label>
                            <input type="text" id="nome_completo" maxlength="50" name="text_nome_completo" class="form-control" required value="<?= $dados_pessoais->nome_completo ?>">
                            <div class="erro-validacao" id="erro-nome"></div>
                        </div>
                                         
                        <div class="altera-dados">
                            <label for="morada">Morada</label>
                            <input type="text" id="morada" maxlength="100" name="text_morada" class="form-control" required value="<?= $dados_pessoais->morada ?>">
                            <div class="erro-validacao" id="erro-morada"></div>
                        </div>
                                         
                        <div class="altera-dados">
                            <label for="cidade">Cidade</label>
                            <input type="text" id="cidade" maxlength="50" name="text_cidade" class="form-control" required value="<?= $dados_pessoais->cidade ?>">
                            <div class="erro-validacao" id="erro-cidade"></div>
                        </div>
                                         
                        <div class="altera-dados">
                            <label for="telefone">Telefone</label>
                            <input type="text" id="telefone" maxlength="11" name="text_telefone" class="form-control" placeholder="9XX-XXX-XXX" value="<?= $dados_pessoais->telefone ?>">
                            <div class="erro-validacao" id="erro-telefone"></div>
                        </div>
                                         
                        <div class="acoes-form my-3">
                            <a href="?a=perfil" class="btn_dados btn-primary_dados">Cancelar</a>
                            <button type="submit" class="btn_dados btn-success_dados">Salvar</button>
                        </div>
                    </form>
                             
                </div>
            </div>
        </div>
    </div>

    <style>
        .erro-validacao {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
            display: none;
        }
        
        .campo-erro {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        
        .campo-sucesso {
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }
 
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formAlterarDados');
            const campos = {
                email: document.getElementById('email'),
                nome_completo: document.getElementById('nome_completo'),
                morada: document.getElementById('morada'),
                cidade: document.getElementById('cidade'),
                telefone: document.getElementById('telefone')
            };
            
            const erros = {
                email: document.getElementById('erro-email'),
                nome: document.getElementById('erro-nome'),
                morada: document.getElementById('erro-morada'),
                cidade: document.getElementById('erro-cidade'),
                telefone: document.getElementById('erro-telefone')
            };

            // Função para mostrar erro
            function mostrarErro(campo, mensagem, elemento) {
                campo.classList.add('campo-erro');
                campo.classList.remove('campo-sucesso');
                elemento.textContent = mensagem;
                elemento.style.display = 'block';
            }

            // Função para mostrar sucesso
            function mostrarSucesso(campo, elemento) {
                campo.classList.remove('campo-erro');
                campo.classList.add('campo-sucesso');
                elemento.style.display = 'none';
            }

            // Função para limpar validação
            function limparValidacao(campo, elemento) {
                campo.classList.remove('campo-erro', 'campo-sucesso');
                elemento.style.display = 'none';
            }

            // Validação de email
            function validarEmail(email) {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(email);
            }

            // Validação de nome completo - CORRIGIDA
            function validarNomeCompleto(nome) {
                const nomeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
                const nomeTrimmed = nome.trim();
                
                // Verificar se contém apenas letras e espaços
                if (!nomeRegex.test(nomeTrimmed)) {
                    return false;
                }
                
                // Verificar se tem pelo menos 2 palavras (nome e sobrenome)
                const palavras = nomeTrimmed.split(/\s+/).filter(palavra => palavra.length > 0);
                return palavras.length >= 2;
            }

            // Validação de cidade 
            function validarCidade(cidade) {
                const cidadeRegex = /^[a-zA-ZÀ-ÿ\s]{2,}$/;
                return cidadeRegex.test(cidade.trim());
            }

            // Validação de morada 
            function validarMorada(morada) {
                return morada.trim().length >= 5;
            }

            // Validação de telefone angolano 
            function validarTelefoneAngolano(telefone) {
                const numeroLimpo = telefone.replace(/\D/g, '');
                const telefoneRegex = /^9[0-9]{8}$/;
                return telefoneRegex.test(numeroLimpo);
            }

            // Função para formatar telefone
            function formatarTelefone(value) {
                const numeroLimpo = value.replace(/\D/g, '');
                if (numeroLimpo.length <= 3) {
                    return numeroLimpo;
                } else if (numeroLimpo.length <= 6) {
                    return numeroLimpo.replace(/(\d{3})(\d+)/, '$1-$2');
                } else {
                    return numeroLimpo.replace(/(\d{3})(\d{3})(\d+)/, '$1-$2-$3');
                }
            }

            // Variável para controlar se é a primeira interação
            let primeiraInteracao = {
                email: true,
                nome_completo: true,
                morada: true,
                cidade: true,
                telefone: true
            };

            // Validação em tempo real para email
            campos.email.addEventListener('input', function() {
                primeiraInteracao.email = false;
                const valor = this.value.trim();
                
                if (valor === '') {
                    mostrarErro(this, 'Email é obrigatório', erros.email);
                } else if (!validarEmail(valor)) {
                    mostrarErro(this, 'Digite um email válido', erros.email);
                } else {
                    mostrarSucesso(this, erros.email);
                }
            });

            // Validação para nome completo - CORRIGIDA
            campos.nome_completo.addEventListener('input', function() {
                primeiraInteracao.nome_completo = false;
                const valor = this.value.trim();
                
                if (valor === '') {
                    mostrarErro(this, 'Nome completo é obrigatório', erros.nome);
                } else if (!validarNomeCompleto(valor)) {
                    mostrarErro(this, 'Digite um nome e sobrenome válidos (apenas letras)', erros.nome);
                } else {
                    mostrarSucesso(this, erros.nome);
                }
            });

            // Validação para nome completo no blur - ADICIONADA
            campos.nome_completo.addEventListener('blur', function() {
                if (!primeiraInteracao.nome_completo) {
                    const valor = this.value.trim();
                    
                    if (valor === '') {
                        mostrarErro(this, 'Nome completo é obrigatório', erros.nome);
                    } else if (!validarNomeCompleto(valor)) {
                        mostrarErro(this, 'Digite um nome e sobrenome válidos (apenas letras)', erros.nome);
                    } else {
                        mostrarSucesso(this, erros.nome);
                    }
                }
            });

            // Validação para morada
            campos.morada.addEventListener('input', function() {
                primeiraInteracao.morada = false;
                const valor = this.value.trim();
                
                if (valor === '') {
                    mostrarErro(this, 'Morada é obrigatória', erros.morada);
                } else if (!validarMorada(valor)) {
                    mostrarErro(this, 'Digite uma morada válida (mínimo 5 caracteres)', erros.morada);
                } else {
                    mostrarSucesso(this, erros.morada);
                }
            });

            // Validação para cidade
            campos.cidade.addEventListener('input', function() {
                primeiraInteracao.cidade = false;
                const valor = this.value.trim();
                
                if (valor === '') {
                    mostrarErro(this, 'Cidade é obrigatória', erros.cidade);
                } else if (!validarCidade(valor)) {
                    mostrarErro(this, 'Digite uma cidade válida', erros.cidade);
                } else {
                    mostrarSucesso(this, erros.cidade);
                }
            });

            // Formatação e validação do telefone
            campos.telefone.addEventListener('input', function() {
                const valor = this.value;
                this.value = formatarTelefone(valor);
                primeiraInteracao.telefone = false;
            });

            campos.telefone.addEventListener('blur', function() {
                if (!primeiraInteracao.telefone) {
                    const telefone = this.value.trim();
                    if (telefone && !validarTelefoneAngolano(telefone)) {
                        mostrarErro(this, 'Digite um número angolano válido (9XXXXXXXX)', erros.telefone);
                    } else if (telefone) {
                        mostrarSucesso(this, erros.telefone);
                    } else {
                        limparValidacao(this, erros.telefone);
                    }
                }
            });

            // Validação no envio do formulário
            form.addEventListener('submit', function(e) {
                let formularioValido = true;

                // Validar email
                const email = campos.email.value.trim();
                if (email === '') {
                    mostrarErro(campos.email, 'Email é obrigatório', erros.email);
                    formularioValido = false;
                } else if (!validarEmail(email)) {
                    mostrarErro(campos.email, 'Digite um email válido', erros.email);
                    formularioValido = false;
                }

                // Validar nome completo
                const nome = campos.nome_completo.value.trim();
                if (nome === '') {
                    mostrarErro(campos.nome_completo, 'Nome completo é obrigatório', erros.nome);
                    formularioValido = false;
                } else if (!validarNomeCompleto(nome)) {
                    mostrarErro(campos.nome_completo, 'Digite um nome e sobrenome válidos (apenas letras)', erros.nome);
                    formularioValido = false;
                }

                // Validar morada
                const morada = campos.morada.value.trim();
                if (morada === '') {
                    mostrarErro(campos.morada, 'Morada é obrigatória', erros.morada);
                    formularioValido = false;
                } else if (!validarMorada(morada)) {
                    mostrarErro(campos.morada, 'Digite uma morada válida (mínimo 5 caracteres)', erros.morada);
                    formularioValido = false;
                }

                // Validar cidade
                const cidade = campos.cidade.value.trim();
                if (cidade === '') {
                    mostrarErro(campos.cidade, 'Cidade é obrigatória', erros.cidade);
                    formularioValido = false;
                } else if (!validarCidade(cidade)) {
                    mostrarErro(campos.cidade, 'Digite uma cidade válida', erros.cidade);
                    formularioValido = false;
                }

                // Validar telefone (opcional, mas se preenchido deve ser válido)
                const telefone = campos.telefone.value.trim();
                if (telefone && !validarTelefoneAngolano(telefone)) {
                    mostrarErro(campos.telefone, 'Digite um número angolano válido (9XXXXXXXX)', erros.telefone);
                    formularioValido = false;
                }

                // Se o formulário não for válido, impedir o envio
                if (!formularioValido) {
                    e.preventDefault();
                    
                    // Focar no primeiro campo com erro
                    const primeiroErro = document.querySelector('.campo-erro');
                    if (primeiroErro) {
                        primeiroErro.focus();
                        primeiroErro.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });

            // Limpar validação quando o usuário fizer focus após um erro - REMOVIDA A DUPLICAÇÃO
            Object.keys(campos).forEach(chave => {
                campos[chave].addEventListener('focus', function() {
                    if (this.classList.contains('campo-erro')) {
                        const erroId = 'erro-' + (this.id === 'nome_completo' ? 'nome' : this.id);
                        const elementoErro = document.getElementById(erroId);
                        if (elementoErro) {
                            // Apenas remove as classes visuais, mantém a validação
                            this.classList.remove('campo-erro');
                            elementoErro.style.display = 'none';
                        }
                    }
                });
            });
        });
    </script>
</body>
