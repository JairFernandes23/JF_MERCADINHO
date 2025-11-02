
<body>
  <div class="container">
    
    <!-- SEÇÃO SLIDER -->
    <section>
      <div class="slider">
        <div class="slides">
          <div class="slide">
            <img src="assets/images/sistema/Slides_1.jpg" alt="Promoção de Frutas">
            <div class="slide-content">
              <h2> Frutas, verduras e legumes 🥬🥦</h2>
              <p>Verduras e frutas saborosas, tudo do bom e do melhor!</p>
            </div>
          </div>

          <div class="slide">
            <img src="assets/images/sistema/Slides_2.jpg" alt="Padaria">
            <div class="slide-content">
              <h2>Produtos da prateleira 🔔🪄</h2>
              <p>Qualidade que cabe no seu bolso...!</p>
            </div>
          </div>

          <div class="slide">
            <img src="assets/images/sistema/Slides_5.jpg" alt="Carnes">
            <div class="slide-content">
              <h2>Promoção do dia dos Clientes 🎊💸</h2>
              <p>Aqui a economia é garantida todo dia!</p>
            </div>
          </div>
        </div>

        <div class="slider-controls">
          <button onclick="moveHeroSlide(-1)">❮</button>
          <button onclick="moveHeroSlide(1)">❯</button>
        </div>

        <div class="dots" id="hero-dots"></div>
      </div>
    </section>

    <!-- SEÇÃO CORPO  -->
    <section class="section">
      <div class="header">
        <div class="header__content">
          <h2><?=APP_NAME ?></h2>
          <p>
            Bem-vindo ao <strong><?=APP_NAME ?></strong>! Na nossa Mercearia Online você 
            encontra produtos frescos, de qualidade e com os melhores preços. Faça suas 
            compras com facilidade e receba tudo no conforto da sua casa.
          </p>
          <p class="slogan">O SEU MERCADO, EM UM CLIQUE DE DISTÂNCIA</p>

          <div class="header__btns">
            <a href="#sobre" class="btn btn__primary">Saber mais</a>
          </div>
        </div>
        
        <div class="header__image">
          <img src="assets/images/sistema/header_1.png" alt="Mercado Online">
        </div>
      </div>
    </section>

    <!-- SEÇÃO SOBRE -->
    <section class="section" id="sobre">
      <h2 class="section-title">Conheça o <?=APP_NAME ?></h2>
      
      <div class="about-container">
        <!-- Feature Cards -->
        <div class="feature-cards">
          <div class="feature-card">
            <div class="feature-icon">🛒</div>
            <h3>Qualidade</h3>
            <p>Produtos selecionados com rigoroso controle de qualidade</p>
          </div>
          
          <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <h3>Entrega</h3>
            <p>Receba suas compras no conforto da sua casa</p>
          </div>
          
          <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Preço Justo</h3>
            <p>Economia e transparência em todos os produtos</p>
          </div>
        </div>
        
        <!-- CONTEINER SOBRE -->
        <div class="about-content">
          <div class="about-text">
            <h3 class="about-subtitle">Sobre</h3>
            <h2 class="about-title"> Qualidade e Conveniência</h2>
            <p class="about-description">
              Nosso compromisso é oferecer uma experiência de compra simples e prática, 
              levando até você produtos frescos e essenciais para o seu dia a dia. 
              Acreditamos que todos merecem acesso a alimentos de qualidade com preços justos.
            </p>
            
            <div class="product-categories">
              <h4 class="categories-title">O Que Oferecemos:</h4>
              <div class="category-tags">
                <span class="category-tag">Bebidas</span>
                <span class="category-tag">Itens Especiais</span>
                <span class="category-tag">Produtos Frescos</span>
                <span class="category-tag">Alimentos Não Perecíveis</span>
                <span class="category-tag">Produtos de Limpeza</span>
                <span class="category-tag">Produtos Orgânicos</span>
                <span class="category-tag">Itens de Conveniência</span>
              </div>
            </div>
            
            <a href="?a=loja" class="btn btn__primary about-cta">Ver Produtos</a>
          </div>
          
          <div class="about-image">
            <img src="assets/images/sistema/iPhone_15_Mockup.png" alt="Sobre nossa mercearia">
          </div>
        </div>
      </div>
    </section>
    
    <!--SEÇÃO APP DOWNLOAD QR CODE -->
    <section class="app-download">
      <div class="app-bg-circle circle-1"></div>
      <div class="app-bg-circle circle-2"></div>
      
      <div class="app-content">
        <h2>Baixe o Nosso App</h2>
        <p>Faça suas compras de forma ainda mais rápida e prática! Com o app do <?= APP_NAME ?>, você pode aproveitar ofertas exclusivas, acompanhar seus pedidos em tempo real e criar listas de compras personalizadas.</p>
        
        <div class="app-buttons">
          <a href="#" class="app-btn">
            <i class="fab fa-google-play"></i>
            <div class="app-btn-content">
              <span class="app-btn-small">Disponível no</span>
              <span class="app-btn-large">Google Play</span>
            </div>
          </a>
          
          <a href="#" class="app-btn">
            <i class="fab fa-apple"></i>
            <div class="app-btn-content">
              <span class="app-btn-small">Baixe na</span>
              <span class="app-btn-large">App Store</span>
            </div>
          </a>
        </div>
      </div>
      
      <!-- IMAGEM QR CODE -->
      <div class="app-image">
        <img src="assets/images/sistema/QR_0.png" alt="App do JF Mercadinho">
      </div>
    </section>
  </div>
  
<!-- SCROLL TOP E FIM -->
  <div class="scroll-buttons">
    <button id="scrollTopBtn" class="scroll-button scroll-top-hidden" title="Ir para o topo">
      <i class="fas fa-arrow-up"></i>
    </button>
    <button id="scrollBottomBtn" class="scroll-button" title="Ir para o fim">
      <i class="fas fa-arrow-down"></i>
    </button>
</div>

<!-- BOTÃO WHATSAPP -->
<a href="https://wa.me/244951224674" target="_blank" class="btn-whatsapp">
  <img src="assets/images/sistema/btn-whatsapp.png" alt="WhatsApp">
</a>

<!-- AVISO PROMOÇÃO -->
<div class="promo-popup" id="promo-popup">
  <div class="promo-header">
    <h4>Desconto à caminho !</h4>
    <button class="promo-close" onclick="closePromo()">×</button>
  </div>
  <div class="promo-content">
    <img src="assets/images/sistema/20_desconto.jpg" alt="Promoção" class="promo-img">
    <div class="promo-info">
      <h5 class="promo-title">Dia dos Clientes</h5>
      <p class="promo-desc">Use o cupom FRUTAS20 e ganhe 20% OFF!</p>
      <div class="promo-timer">Começa em: <span id="countdown">23:55:02</span></div>
    </div>
  </div>
</div>
  
  <!-- Scripts -->
  <script>
    // Slider principal
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
    
    // Criar os pontos de navegação do slider
    const dotsContainer = document.getElementById('hero-dots');
    for (let i = 0; i < totalSlides; i++) {
      const dot = document.createElement('span');
      dot.addEventListener('click', () => {
        currentSlide = i;
        updateSlidePosition();
      });
      dotsContainer.appendChild(dot);
    }
    
    function updateSlidePosition() {
      const slidesContainer = document.querySelector('.slides');
      slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
      
      // Atualizar os pontos
      const dots = dotsContainer.querySelectorAll('span');
      dots.forEach((dot, index) => {
        if (index === currentSlide) {
          dot.classList.add('active');
        } else {
          dot.classList.remove('active');
        }
      });
    }
    
    function moveHeroSlide(direction) {
      currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
      updateSlidePosition();
    }
    
    // Auto-slide
    setInterval(() => {
      moveHeroSlide(1);
    }, 5000);
    
    // Inicializar o slider
    updateSlidePosition();
    
    // Popup de promoção
    setTimeout(() => {
      document.getElementById('promo-popup').classList.add('show');
    }, 5000);
    
    function closePromo() {
      document.getElementById('promo-popup').classList.remove('show');
    }
    
    // Countdown para promoção
    function updateCountdown() {
      const countElement = document.getElementById('countdown');
      const parts = countElement.textContent.split(':');
      let hours = parseInt(parts[0]);
      let minutes = parseInt(parts[1]);
      let seconds = parseInt(parts[2]);
      
      seconds--;
      
      if (seconds < 0) {
        seconds = 59;
        minutes--;
        
        if (minutes < 0) {
          minutes = 59;
          hours--;
          
          if (hours < 0) {
            countElement.textContent = "Oferta encerrada!";
            return;
          }
        }
      }
      
      countElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }
    
    // Atualizar o countdown a cada segundo
    setInterval(updateCountdown, 1000);


    //SCROLL
    const scrollTopBtn = document.getElementById("scrollTopBtn");
    const scrollBottomBtn = document.getElementById("scrollBottomBtn");
    
    // When the user scrolls down 100px from the top, show the "scroll to top" button
    window.onscroll = function() {
        // For scroll to top button
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        scrollTopBtn.classList.remove("scroll-top-hidden");
        } else {
        scrollTopBtn.classList.add("scroll-top-hidden");
        }
        
        // For scroll to bottom button - hide when near bottom
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
        scrollBottomBtn.classList.add("scroll-bottom-hidden");
        } else {
        scrollBottomBtn.classList.remove("scroll-bottom-hidden");
        }
    };
    
    // Scroll to top when the user clicks on the button
    scrollTopBtn.addEventListener("click", function() {
        window.scrollTo({
        top: 0,
        behavior: "smooth"
        });
    });
    
    // Scroll to bottom when the user clicks on the button
    scrollBottomBtn.addEventListener("click", function() {
        window.scrollTo({
        top: document.body.scrollHeight,
        behavior: "smooth"
        });
    });
</script>