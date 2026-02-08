<?php include 'session_check.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lista de Criptomoedas</title>
  <style>
    /* Reset básico */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* Fonte e background geral */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d); /* Degradê futurista */
      color: #f4f7f6;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-attachment: fixed;
    }

    .container {
      max-width: 800px;
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 20px;
      text-align: center;
    }

    /* Estilo do cartão de criptomoeda */
    .crypto-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 20px;
      margin-bottom: 15px;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
    }

    .crypto-card:hover {
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
      transform: scale(1.02);
    }

    /* Título do cartão */
    .crypto-card h2 {
      margin: 0;
      font-size: 1.6em;
      color: #0ff;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 0 8px rgba(0, 255, 255, 0.7);
    }

    /* Estilo das informações do cartão */
    .crypto-info {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      font-size: 1.1em;
      color: #c2c9d1;
      border-bottom: 1px solid #444;
    }

    .crypto-info span {
      font-weight: 500;
    }

    .crypto-info span:last-child {
      font-weight: 700;
      color: #0ff;
    }

    /* Estilo para os pares de criptomoedas */
    .crypto-pairs {
      font-size: 1.1em;
      color: #5efc82;
      font-weight: 600;
      margin-top: 12px;
      text-shadow: 0 0 10px rgba(0, 255, 128, 0.7);
    }

    /* Estilo de botões ou chamadas de ação */
    .crypto-card button {
      background-color: #0ff;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      width: 100%;
      text-align: center;
      margin-top: 20px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .crypto-card button:hover {
      background-color: #00b3b3;
      transform: translateY(-3px);
    }

    /* Estilo para a seção FAQ */
    .faq-section {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      margin-top: 30px;
    }

    .faq-section h2 {
      font-size: 2em;
      color: #fff;
      margin-bottom: 20px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .faq-item {
      margin-bottom: 20px;
    }

    .faq-item h3 {
      font-size: 1.4em;
      color: #5efc82;
      margin-bottom: 10px;
      text-shadow: 0 0 5px rgba(94, 252, 130, 0.7);
    }

    .faq-item p {
      font-size: 1.1em;
      color: #c2c9d1;
    }

    /* Estilo para dispositivos móveis */
    @media (max-width: 768px) {
      .container {
        padding: 15px;
      }

      .crypto-card h2 {
        font-size: 1.3em;
      }

      .crypto-info {
        flex-direction: column;
        align-items: flex-start;
      }

      .crypto-info span {
        margin-bottom: 8px;
      }
    }

    /* Estilo para a mensagem "Esgotado" */
    #esgotadoMessage {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: rgba(0, 0, 0, 0.7);
      color: #ff4040;
      padding: 20px;
      border-radius: 8px;
      font-size: 1.5em;
      text-shadow: 0 0 10px rgba(255, 0, 0, 0.7);
    }

    /* Estilo do botão voltar */
    #backButton {
      background-color: #ff007f;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      width: 100%;
      text-align: center;
      margin-top: 20px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    #backButton:hover {
      background-color: #e6005c;
      transform: translateY(-3px);
    }
  </style>
</head>
<body>
  
  

  <div class="container">
    <div class="crypto-card">
      <h2>Bitcoin (BTC)</h2>
      <div class="crypto-info">
        <span>Rentabilidade</span>
        <span>7,80%</span>
      </div>
      <div class="crypto-info">
        <span>Duração (dias)</span>
        <span>Flexível</span>
      </div>
      <div class="crypto-pairs">Pares: BTC/USDT, BTC/ETH, BTC/XRP, BTC/LTC</div>
      <button onclick="exibirMensagemEsgotado()">Investir Agora</button>
    </div>

    <div class="crypto-card">
      <h2>Ethereum (ETH)</h2>
      <div class="crypto-info">
        <span>Rentabilidade</span>
        <span>12,50%</span>
      </div>
      <div class="crypto-info">
        <span>Duração (dias)</span>
        <span>Flexível</span>
      </div>
      <div class="crypto-pairs">Pares: ETH/USDT, ETH/BTC, ETH/LTC, ETH/XRP</div>
      <button onclick="exibirMensagemEsgotado()">Investir Agora</button>
    </div>

    <div class="crypto-card">
      <h2>Ripple (XRP)</h2>
      <div class="crypto-info">
        <span>Rentabilidade</span>
        <span>4,20% ~ 9,30%</span>
      </div>
      <div class="crypto-info">
        <span>Duração (dias)</span>
        <span>Flexível</span>
      </div>
      <div class="crypto-pairs">Pares: XRP/USDT, XRP/BTC, XRP/ETH</div>
      <button onclick="exibirMensagemEsgotado()">Investir Agora</button>
    </div>

    <div class="crypto-card">
      <h2>Litecoin (LTC)</h2>
      <div class="crypto-info">
        <span>Rentabilidade</span>
        <span>8,30%</span>
      </div>
      <div class="crypto-info">
        <span>Duração (dias)</span>
        <span>Flexível</span>
      </div>
      <div class="crypto-pairs">Pares: LTC/USDT, LTC/BTC, LTC/ETH</div>
      <button onclick="exibirMensagemEsgotado()">Investir Agora</button>
    </div>

    <div class="crypto-card">
      <h2>Cardano (ADA)</h2>
      <div class="crypto-info">
        <span>Rentabilidade</span>
        <span>9,00%</span>
      </div>
      <div class="crypto-info">
        <span>Duração (dias)</span>
        <span>Flexível</span>
      </div>
      <div class="crypto-pairs">Pares: ADA/USDT, ADA/BTC</div>
      <button onclick="exibirMensagemEsgotado()">Investir Agora</button>
    </div>

    <!-- Mensagem de Esgotado -->
    <div id="esgotadoMessage">Investimento Esgotado!</div>

    <!-- Botão Voltar -->
    <button id="backButton" onclick="window.history.back()">Voltar</button>

  </div>

  <script>
    function exibirMensagemEsgotado() {
      document.getElementById("esgotadoMessage").style.display = "block";
      setTimeout(function() {
        document.getElementById("esgotadoMessage").style.display = "none";
      }, 3000); // Mensagem desaparece após 3 segundos
    }
  </script>

</body>
</html>
