<script>

    document.addEventListener('DOMContentLoaded', function() {
    // Elementos
    const toggleBtn = document.getElementById('categorias-toggle');
    const sidebar = document.querySelector('.categorias-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    // Função para abrir sidebar
    function abrirSidebar() {
        sidebar.classList.add('mostrar');
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Previne scroll
    }
    
    // Função para fechar sidebar
    function fecharSidebar() {
        sidebar.classList.remove('mostrar');
        overlay.style.display = 'none';
        document.body.style.overflow = ''; // Restaura scroll
    }
    
    // Event listeners
    if (toggleBtn) {
        toggleBtn.addEventListener('click', abrirSidebar);
    }
    
    if (overlay) {
        overlay.addEventListener('click', fecharSidebar);
    }
    
    // Adicionar botão de fechar dentro da sidebar
    if (sidebar) {
        // Verificar se o botão já existe para evitar duplicação
        if (!document.querySelector('.btn-fechar-sidebar')) {
        const fecharBtn = document.createElement('button');
        fecharBtn.className = 'btn-fechar-sidebar';
        fecharBtn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
            </svg>
        `;
        fecharBtn.addEventListener('click', fecharSidebar);
        sidebar.insertBefore(fecharBtn, sidebar.firstChild);
        }
    }
    
    // Lidar com redimensionamento da janela
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('mostrar')) {
        fecharSidebar();
        }
    });
    
    // Fechar ao clicar em um link da categoria
    document.querySelectorAll('.categoria-item').forEach(item => {
        item.addEventListener('click', function() {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('mostrar')) {
            fecharSidebar();
        }
        });
    });
    
    // Preservar parâmetros da URL ao alterar a ordenação

    
    });
    // Função para alterar a ordenação (complemento do que já existe)
    function alterarOrdenacao(valor) {
    // Obter URL atual
    let url = new URL(window.location.href);
    
    // Atualizar parâmetro de ordenação
    url.searchParams.set('ordem', valor);
    
    // Redirecionar para a nova URL
    window.location.href = url.toString();
    }



    document.addEventListener('DOMContentLoaded', function() {
    const botaoTopo = document.getElementById('botao-topo');

    // Exibir o botão quando a página rolar para baixo
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
        botaoTopo.classList.add('mostrar');
        } else {
        botaoTopo.classList.remove('mostrar');
        }
    });

    // Rolar suavemente para o topo ao clicar no botão
    botaoTopo.addEventListener('click', function() {
        window.scrollTo({
        top: 0,
        behavior: 'smooth'
        });
    });
    });
</script>




<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/axios.min.js"></script>
<script src="assets/js/Todo_scripts.js"></script>

</body>
</html>