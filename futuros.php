<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Gráfico Cripto em tempo real | CryptoDash</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://unpkg.com/lightweight-charts@4.1.1/dist/lightweight-charts.standalone.production.js"></script>
  <link rel="stylesheet" href="css/futuros.css">
</head>
<body>

<header class="dom" aria-label="Informações em tempo real do gráfico cripto">
  <div id="titulo-par">BTC/USDT</div>
  <div><div id="pares-container"></div></div>
  <div class="status">
    <div>Tempo:
      <select id="intervalSelect">
        <option value="1m">1m</option>
        <option value="5m" selected>5m</option>
        <option value="15m">15m</option>
        <option value="1h">1h</option>
        <option value="4h">4h</option>
        <option value="1d">1D</option>
      </select>
    </div>
  </div>
</header>

<div id="container-principal">
  <div id="grafico-container">
    <div id="info-grafico">
      <div>Open:<span id="open">--</span></div>
      <div>High:<span id="high">--</span></div>
      <div>Low:<span id="low">--</span></div>
      <div>Close:<span id="close">--</span></div>
    </div>
  </div>

  <div id="painel-controle">
    <h3>Painel Controle</h3>

    <label for="valor-operacao" class="label-input">Valor (mínimo 1 USDT)</label>
    <input type="number" id="valor-operacao" placeholder="Valor (mínimo 1 USDT)" min="1" step="0.01" />

    <div class="botoes-operacao">
      <button class="btn-compra">Comprar</button>
      <button class="btn-venda">Vender</button>
      <button class="btn-zerar">Zerar Posição</button>
    </div>

    <div id="configuracoes-stop-take">
      <div class="grupo-input-btn">
        <input type="number" id="take-profit" placeholder="Take Profit (ex: 66000)" step="0.01" />
        <button id="btn-take-profit">Enviar</button>
      </div>

      <div class="grupo-input-btn">
        <input type="number" id="stop-loss" placeholder="Stop Loss (ex: 62000)" step="0.01" />
        <button id="btn-stop-loss">Enviar</button>
      </div>
    </div>
  </div>
</div>

<script>
const container = document.getElementById('grafico-container');
const intervalSelect = document.getElementById('intervalSelect');
const tituloParEl = document.getElementById('titulo-par');
const openEl = document.getElementById('open');
const highEl = document.getElementById('high');
const lowEl = document.getElementById('low');
const closeEl = document.getElementById('close');

let chart, series, socket = null;
let candles = [];
let currentPair = 'BTCUSDT';
let currentInterval = '5m';
let ultimoPreco = null;
let pairSelect;

function atualizarTituloPar() {
  const base = currentPair.slice(0, -4);
  const quote = currentPair.slice(-4);
  tituloParEl.textContent = `${base}/${quote}`;
}

async function carregarPares() {
  const res = await fetch('pares.html');
  const html = await res.text();
  document.getElementById('pares-container').innerHTML = html;

  pairSelect = document.getElementById('pairSelect');
  pairSelect.value = currentPair;

  pairSelect.addEventListener('change', async (e) => {
    currentPair = e.target.value;
    await iniciarGrafico(currentInterval);
  });
}

function criarGrafico() {
  if (chart) chart.remove();
  chart = LightweightCharts.createChart(container, {
    layout: { background: { color: '#0d1117' }, textColor: '#c9d1d9' },
    grid: { vertLines: { visible: false }, horzLines: { visible: false } },
    timeScale: {
      timeVisible: true,
      secondsVisible: false,
      rightOffset: 10,
      timeFormatter: ts => {
        const date = new Date(ts * 1000);
        return new Intl.DateTimeFormat('pt-BR', {
          hour: '2-digit',
          minute: '2-digit',
          hour12: false,
          timeZone: 'America/Sao_Paulo'
        }).format(date);
      }
    }
  });

  series = chart.addCandlestickSeries({
    upColor: '#26a69a',
    downColor: '#ef5350',
    borderVisible: false,
    wickUpColor: '#26a69a',
    wickDownColor: '#ef5350',
  });
}

async function carregarHistorico(interval) {
  const url = `https://fapi.binance.com/fapi/v1/klines?symbol=${currentPair}&interval=${interval}&limit=500`;
  const res = await fetch(url);
  const data = await res.json();

  candles = data.map(c => ({
    time: c[0] / 1000,
    open: parseFloat(c[1]),
    high: parseFloat(c[2]),
    low: parseFloat(c[3]),
    close: parseFloat(c[4]),
  }));

  series.setData(candles);
  atualizarOHLC(candles[candles.length - 1]);
}

function conectarWebSocket(interval) {
  if (socket) {
    socket.close();
    socket = null;
  }

  socket = new WebSocket(`wss://fstream.binance.com/ws/${currentPair.toLowerCase()}@kline_${interval}`);
  socket.onmessage = e => {
    const msg = JSON.parse(e.data);
    const k = msg.k;
    const candle = {
      time: k.t / 1000,
      open: parseFloat(k.o),
      high: parseFloat(k.h),
      low: parseFloat(k.l),
      close: parseFloat(k.c),
    };

    const idx = candles.findIndex(c => c.time === candle.time);
    if (idx !== -1) candles[idx] = candle;
    else candles.push(candle);
    if (candles.length > 500) candles.shift();

    series.update(candle);
    ultimoPreco = candle.close;
    atualizarOHLC(candle);
  };
}

function atualizarOHLC(c) {
  if (!c) return;
  openEl.textContent = c.open.toFixed(2);
  highEl.textContent = c.high.toFixed(2);
  lowEl.textContent = c.low.toFixed(2);
  closeEl.textContent = c.close.toFixed(2);
}

async function iniciarGrafico(interval) {
  currentInterval = interval;
  criarGrafico();
  await carregarHistorico(interval);
  conectarWebSocket(interval);
  atualizarTituloPar();
}

window.addEventListener('load', async () => {
  await carregarPares();
  await iniciarGrafico(currentInterval);
});

intervalSelect.addEventListener('change', async e => {
  await iniciarGrafico(e.target.value);
});

// Adicionando a exibição da mensagem nos botões
const btnCompra = document.querySelector('.btn-compra');
const btnVenda = document.querySelector('.btn-venda');

// Simula operação de compra
btnCompra.addEventListener('click', () => {
  // Exibe a mensagem de nível
  alert('Seu nível deve ser igual ou superior a Traders Senior para realizar operações.');
});

// Simula operação de venda
btnVenda.addEventListener('click', () => {
  // Exibe a mensagem de nível
  alert('Seu nível deve ser igual ou superior a Traders Senior para realizar operações.');
});
</script>

</body>
</html>
