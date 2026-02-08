<?php include 'session_check.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>CopyTrader - Desempenho de Traders</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <link rel="stylesheet" href="css/copytrader.css">

</head>
<body>
  <div class="content">
    <div class="filter-section">
      <label for="search">Nome:</label>
      <input id="search" type="text" placeholder="Buscar trader...">
      <label for="roi">ROI:</label>
      <select id="roi">
        <option>Todos</option>
        <option>Positivo</option>
        <option>Negativo</option>
        <option>Zero</option>
      </select>
      <a style="color:rgb(142, 145, 143);font-size: 18;" href="subscricoes.php"> Subscricoes</a>
      <button onclick="window.history.back()" style=" color: #00fce7; background-color: #0f1422; font-size: 16px;">Voltar</button>
    </div>
    
    <h1>Copy Trading - Desempenho dos Traders</h1>

    <!-- Primeira Seção de Traders -->
    <section class="trader-section">
      <h2>Top Traders Master</h2>
      <div class="traders-container" id="traders-container">
        <!-- Traders serão gerados aqui via JS -->
      </div>
    </section>

    <!-- Segunda Seção de Traders -->
    <section class="trader-section">
      <h2>Traders Expert</h2>
      <div class="traders-container" id="traders-container-2">
        <!-- Traders da segunda seção serão gerados aqui via JS -->
      </div>
    </section>

    <!-- Terceira Seção de Traders -->
    <section class="trader-section">
      <h2>Traders Elite</h2>
      <div class="traders-container" id="traders-container-3">
        <!-- Traders da terceira seção serão gerados aqui via JS -->
      </div>
    </section>
    
  </div>

 <section class="faq-section" style="margin: 20px auto; max-width: 700px; padding: 20px; background-color: #121a2a; color: #00fce7; border-radius: 8px; font-family: Arial, sans-serif;">
  <h2 style="margin-bottom: 20px; font-size: 24px;">Perguntas Frequentes (FAQ)</h2>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      1. O que é copy trading?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      Copy trading é uma estratégia onde investidores copiam automaticamente as operações de traders experientes, replicando suas decisões e resultados em suas próprias contas.
    </div>
  </div>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      2. Quais são os benefícios do Copy Trading?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      Permite que investidores iniciantes ou ocupados aproveitem a experiência de traders profissionais, diversifiquem investimentos e reduzam a necessidade de monitoramento constante do mercado.
    </div>
  </div>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      3. Como posso me tornar um Trader Líder?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      Você precisa criar um histórico consistente de bons resultados, cadastrar-se na plataforma como trader e aceitar ter seus trades copiados por outros usuários.
    </div>
  </div>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      4. Qual é o Índice de Sharpe para um Copy Trade?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      O Índice de Sharpe mede o retorno ajustado ao risco de um investimento, indicando se o retorno compensa o risco assumido pelo trader.
    </div>
  </div>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      5. Como calculamos os Ativos Sob Gestão (AUM) para o Copy Trading Spot?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      Os AUM representam o total de fundos que os traders líderes gerenciam diretamente nas contas copiadas, considerando o valor investido pelos seguidores na plataforma.
    </div>
  </div>

  <div class="faq-item" style="margin-bottom: 15px;">
    <button class="faq-question" style="background: none; border: none; color: #00fce7; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; text-align: left; padding: 10px 0;">
      6. Qual é o modelo de participação nos lucros?
    </button>
    <div class="faq-answer" style="display: none; padding-left: 15px; font-size: 16px; line-height: 1.5; color: #a0dfff;">
      Normalmente, a plataforma cobra uma porcentagem dos lucros obtidos pelos seguidores, que é compartilhada entre os traders líderes e o serviço da plataforma.
    </div>
  </div>
</section>

<script>
  // Código simples para abrir/fechar as respostas
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const answer = button.nextElementSibling;
      const isVisible = answer.style.display === 'block';
      answer.style.display = isVisible ? 'none' : 'block';
    });
  });
</script>

  <footer>
    © 2025 CryptoDash   -  Preferências de Cookies
  </footer>

  <script src="js/copytrader.js"></script>
  <script src="js/copyModal.js"></script>

</body>
</html>
