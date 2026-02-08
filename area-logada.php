<?php include 'session_check.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CryptoDash - Painel do Cliente</title>
  <link rel="stylesheet" href="css/area-logada.css">
  <link rel="stylesheet" href="css/anuncios.css">
  
</head>
<body>
  
  <div class="carousel-containerRJ">
    <div class="carouselRJ" id="carouselRJ">
      <div class="slidesRJ" id="slidesRJ">
        <a href="copytrader.php"><img src="imagens/copytrader.png" alt="Copy Trader"></a>
        <a href="rendimentos.php"><img src="imagens/emprestimo.png" alt="Empréstimo"></a>
        <a href="I.A_negociacao.php"><img src="imagens/rendaIA.png" alt="Renda com I.A."></a>
        <a href="renda-cripto.php"><img src="imagens/rendaVariavel.png" alt="Renda Variável"></a>
      </div>
    </div>
    <div class="indicatorsRJ" id="indicatorsRJ"></div>
  </div>
  <main>
    <section class="profile-card" aria-label="Perfil do usuário">
      <div class="info-grid">
        <div class="info-item">
          <a class="pagina" href="I.A_negociacao.php">🤖 I.A Personalizada</a>
        </div>
        <div class="info-item">
          <a class="pagina" href="copytrader.php">📋 Copy</a>
        </div>
        <div class="info-item">
          <a class="pagina" href="futuros.php">Futuros</a>
        </div>
        <div class="info-item">
          <a class="pagina" href="renda-cripto.php">Empréstimos</a>
        </div>
        <div class="info-item">
          <a class="pagina" href="rendimentos.php">💹 Rendimentos</a>
        </div>
        <div class="info-item">
          <div class="info-title">Seguidores</div>
          <div class="info-value">0</div>
        </div>
      </div>
    </section>
  </main>

<div>
<!-- Seção de banners publicitários (carrossel) -->
<section class="banner-anuncios" aria-label="Anúncios promocionais">
  <div class="anuncio active">🔔 Promoção exclusiva: Ganhe 10 USDT no 1º depósito!</div>
  <div class="anuncio">💳 Cartão CryptoDash: solicite já o seu!</div>
  <div class="anuncio">📈 Invista com I.A e maximize seus lucros hoje mesmo!</div>
</section>
</div>
  <footer>
    © 2018 CryptoDash   -  Preferências de Cookies
  </footer>

<script>
    const slidesRJ = document.getElementById('slidesRJ');
    const carouselRJ = document.getElementById('carouselRJ');
    const totalSlidesRJ = slidesRJ.children.length;
    const indicatorsContainerRJ = document.getElementById('indicatorsRJ');
    let indexRJ = 0;

    // Criar os indicadores
    for (let i = 0; i < totalSlidesRJ; i++) {
      const dot = document.createElement('div');
      dot.classList.add('indicatorRJ');
      if (i === 0) dot.classList.add('activeRJ');
      indicatorsContainerRJ.appendChild(dot);
    }

    const indicatorsRJ = indicatorsContainerRJ.children;

    function updateSlidePositionRJ() {
      const slideWidthRJ = carouselRJ.offsetWidth;
      slidesRJ.style.transform = `translateX(-${indexRJ * slideWidthRJ}px)`;

      // Atualiza os indicadores
      for (let i = 0; i < indicatorsRJ.length; i++) {
        indicatorsRJ[i].classList.toggle('activeRJ', i === indexRJ);
      }
    }

    setInterval(() => {
      indexRJ = (indexRJ + 1) % totalSlidesRJ;
      updateSlidePositionRJ();
    }, 5000);

    window.addEventListener('resize', updateSlidePositionRJ);
  </script>
<script>
  const anuncios = document.querySelectorAll('.banner-anuncios .anuncio');
  let idx = 0;

  function mostrarAnuncio(index) {
    anuncios.forEach((anuncio, i) => {
      anuncio.classList.toggle('active', i === index);
    });
  }

  setInterval(() => {
    idx = (idx + 1) % anuncios.length;
    mostrarAnuncio(idx);
  }, 5000); 
</script>
</body>
</html>
