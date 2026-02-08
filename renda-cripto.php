<?php include 'session_check.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Renda Cripto - Ganhos Inteligentes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/renda-cripto.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #0d0d0d, #1a1a1a);
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    h1 {
  text-align: center;
  margin-top: 30px;
  font-size: 32px;
  background: linear-gradient(to right, #00ffd5, #00aaff);
  background-clip: text; /* Adicionado */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}


    .modal-container {
      display: flex;
      justify-content: center;
      align-items: start;
      gap: 30px;
      flex-wrap: wrap;
      padding: 40px 20px;
    }

    .modal-box {
      background: #151515;
      box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
      border-radius: 12px;
      padding: 25px;
      width: 420px;
      min-height: 250px;
      position: relative;
      transition: 0.3s ease-in-out;
    }

    .modal-box:hover {
      box-shadow: 0 0 30px rgba(0, 255, 255, 0.4);
    }

    .modal-title {
      font-size: 22px;
      margin-bottom: 15px;
      border-left: 4px solid #00aaff;
      padding-left: 10px;
      
    }

    canvas {
      width: 100% !important;
      height: 260px !important;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    input, button {
      margin: 8px 0;
      padding: 12px;
      border-radius: 6px;
      border: none;
      font-size: 15px;
    }

    input {
      background: #222;
      color: #fff;
    }

    button {
      background: linear-gradient(45deg, #00ffd5, #00aaff);
      color: #000;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      opacity: 0.85;
    }

    .info-extra {
      font-size: 14px;
      margin-top: 10px;
      color: #0f0;
    }

    @media (max-width: 900px) {
      .modal-container {
        flex-direction: column;
        align-items: center;
      }

      .modal-box {
        width: 90%;
      }
    }
  </style>
</head>
<body>

<h1>Ganhe com Cripto Todos os Dias!</h1>

<div class="modal-container">

  <!-- Modal do Gráfico -->
  <div class="modal-box">
    <div class="modal-title">Rendimento em Tempo Real</div>
    <canvas id="graficoRenda"></canvas>
  </div>

  <!-- Modal do Formulário -->
  <div class="modal-box">
    <div class="modal-title">Inscreva-se na Renda Diária</div>
    <p><strong>Renda em USDT de 9% com resgate diário</strong></p>
    <form id="formInscricao">
      <input type="number" name="valor" min="10" step="0.01" placeholder="Valor mínimo: 10.00 USDT" required>
      <button type="submit">Subscrever</button>
    </form>
    <div id="mensagemSucesso" class="info-extra"></div>
  </div>

</div>

<button style="width: 50%; margin-left: 20%;" id="backButton" onclick="window.history.back()">Voltar</button>

<script>
const ctx = document.getElementById('graficoRenda').getContext('2d');
let labels = [];
let dados = [];
for (let i = 1; i <= 30; i++) {
  labels.push("Dia " + i);
  dados.push((Math.random() * 10 + 1).toFixed(2));
}

new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [{
      label: 'Retorno diário (USDT)',
      data: dados,
      borderColor: '#00aaff',
      backgroundColor: 'rgba(0,170,255,0.1)',
      tension: 0.3,
      fill: true,
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: false
      }
    }
  }
});

document.getElementById("formInscricao").addEventListener("submit", function(e) {
  e.preventDefault();
  const valor = parseFloat(this.valor.value);

  if (valor < 10) {
    document.getElementById("mensagemSucesso").textContent = "O valor mínimo para inscrição é 10.00 USDT.";
    return;
  }

  document.getElementById("mensagemSucesso").textContent = "Inscrição realizada com sucesso! Em breve entraremos em contato.";
});
</script>

</body>
</html>
