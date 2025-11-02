
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <footer class="footer py-5">
        <div class="container">
          <div class="row">
            <!-- COLUNA DO MINIMERCADO -->
            <div class="col-md-4 mb-4">
              <h5>Nosso Minimercado</h5>
              <p>
                Entregamos produtos frescos e de qualidade na sua porta. Faça seu pedido online e receba em até 1 horas ou agende para o horário mais conveniente.
              </p>
              <div class="horario mt-4">
                <h6>Horário de Funcionamento:</h6>
                <p>Segunda à Domingo: 24/7</p>
                <p class="mb-0">Entregas: Das <span>08h até as 22h</span></p>
              </div>
            </div>
            
            <!-- COLUNA DE CONTATOS -->
            <div class="col-md-4 mb-4">
              <h5>Fale Conosco</h5>
              <div class="contato-info">
                <i class="icon-contato bi bi-telephone-fill"></i>
                <span><?= APP_PHONE ?></span>
              </div>
              <div class="contato-info">
                <i class="icon-contato bi bi-whatsapp"></i>
                <span>
                  <a href="https://wa.me/244951224674" target="_blank" class="why" style="color: #333;">
                   <?= APP_WHATSAPP ?>
                  </a>
                </span>
              </div>
              <div class="contato-info">
                <i class="icon-contato bi bi-envelope-fill"></i>
                <span><?= EMAIL_FROM ?></span>
              </div>
              <div class="contato-info">
                <i class="icon-contato bi bi-geo-alt-fill"></i>
                <span><?= APP_LOCALIZADO ?></span>
              </div>
            </div>
            
            <!-- AJUDA E MÍDIAS SOCIAIS -->
            <div class="col-md-4 mb-4">
              <h5>Ajuda</h5>
              <ul class="list-unstyled links-uteis">
                <li><a href="#" class="letra_ajuda"><i class="icon-contato bi bi-arrow-right-short"></i> Como Comprar</a></li>
                <li><a href="#" class="letra_ajuda"><i class="icon-contato bi bi-arrow-right-short"></i> Formas de Pagamento</a></li>
                <li><a href="#" class="letra_ajuda"><i class="icon-contato bi bi-arrow-right-short"></i> Política de Entrega</a></li>
                <li><a href="#" class="letra_ajuda"><i class="icon-contato bi bi-arrow-right-short"></i> Perguntas Frequentes</a></li>
              </ul>
              
              <h5 class="mt-4">Siga-nos</h5>
              <div class="social-media">
                <a href="#" class="icon-contatos" target="_blank">
                  <i class="icon-contato bi bi-instagram"></i>
                </a>
                <a href="#" class="icon-contatos" target="_blank">
                  <i class="icon-contato bi bi-facebook"></i>
                </a>
                <a href="#" class="icon-contatos" target="_blank">
                  <i class="icon-contato bi bi-whatsapp"></i>
                </a>
              </div>
            </div>
          </div>
          
          <!-- NEWSLLETTER -->
          <div class="row">
            <div class="col-12">
              <div class="newsletter-section">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <h5>Receba nossas ofertas</h5>
                    <p class="mb-0" style="color: #fff;">Cadastre-se e receba promoções exclusivas</p>
                  </div>
                  <div class="col-md-6">
                    <div class="input-group">
                      <input type="email" class="form-control" placeholder="Seu e-mail">
                      <button class="btn btn-success" type="button">Inscrever</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- BARRA DE COPYRIGHT -->
        <div class="container">
          <div class="footer__bar border-top">
            Copyright &copy; <?= APP_NAME ?>, <?= date('Y') ?>. Todos os direitos reservados.
          </div>
        </div>
      </footer>
    </div>
  </div>
</div>