<?php include 'session_check.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gráfico BTCUSDT Futuros</title>

  <link rel="stylesheet" href="css/I.A_negociacao.css">
  <link rel="stylesheet" href="css/realizadosIA.css">

  
</head>
<body>

  <div id="page-container">
    <div id="btc-chart">
      <div class="label" id="label-btc">BTCUSDT</div>
    </div>

    <div class="chart-controls">
      <div class="chart-content">
        
        <h2>
          Painel I.A BTC Pro
          <img src="imagens/inteligencia-artificial.png" alt="" style="width: 30px; height: 30px; margin-top: 5px;" />
        </h2>
      
        <div class="times">
          <button data-tempo="1H" class="active">1H</button>
          <button data-tempo="1D">1D</button>
          <button data-tempo="1S">1S</button>
          <button data-tempo="1M">1M</button>

          <div id="cronometro" style="display:inline-block; margin-left: 15px; font-weight: bold;">00:00:00</div>

        </div>

        <div class="send">
          <input id="input" type="number" min="1" step="0.01" placeholder="mínimo USDT 1" required />
          <div id="loader" style="display: none; margin-left: 10px;"></div>
          <button id="btnIniciar"><strong>Iniciar</strong></button>
          <div id="mensagemIA" style="margin-top: 10px;"></div>
        </div>
        <div class="mini-line-separator"></div>
        
        <h3>Rentabilidade últimas 24h</h3>

        <div class="mini-chart">
          <svg viewBox="0 0 100 40" preserveAspectRatio="none">
            <polygon class="area" points="0,30 10,25 20,28 30,20 40,18 50,22 60,15 70,17 80,12 90,14 100,10 100,40 0,40" />
            <polyline class="line" points="0,30 10,25 20,28 30,20 40,18 50,22 60,15 70,17 80,12 90,14 100,10" />
          </svg>
        </div>
        <div class="percentual" id="percentualDisplay">--%</div>
        
        <div id="volumeBox" aria-live="polite" aria-atomic="true" role="region">
          <h3>Volume 24h BTCUSDT Futuro</h3>
          <div id="volumeValue">Carregando...</div>
          <div id="lastUpdated"></div>
        </div>
        
      </div>
    </div>
  </div>
  

<!-- Modal de incremento/perda (Único e correto) -->
<div id="modalIncremento" style="
  display: none;
  position: fixed;
  top: 20%;
  left: 50%;
  transform: translateX(-50%);
  background: #222;
  color: #0f0;
  padding: 20px 30px;
  font-size: 1.2rem;
  font-weight: bold;
  border-radius: 8px;
  box-shadow: 0 0 10px #0f0;
  z-index: 9999;
">
  <span id="simboloIncremento">+</span><span id="valorIncrementado"></span> USDT
  (<span id="porcentagemIncrementada"></span>%)!
</div>

<div class="blocos-flex">
  <!-- Bloco da esquerda -->
  <div class="containerkl">
    <div class="menukl">
      <div><span class="labelkl">UID</span></div>
      <div><span style="margin-right: -6px;" class="labelkl">Ativos agora</span></div>
      <div><span class="labelkl">Valor IN</span></div>
      <div><span class="labelkl">Realizados</span></div>
    </div>
    <div class="scroll-areakl">
      <ul class="name-listkl" id="nameListkl"></ul>
    </div>
  </div>

  <!-- Bloco da direita -->
  <div class="histBackground">
    <div class="menuHistory" >
      
      <div><a style="color: #d1d4dc;" href="visualizar_historicoIA.php">📊 Histórico</a></div>
      <div><span class="labelkl">preço</span></div>
      <div><span style="margin-right: -6px;" class="labelkl">quantidade</span></div>
      <div><span class="labelkl">saida</span></div>
      <div><span class="labelkl">Realizado</span></div>
    </div>
    <div class="history" id="history"></div>
  </div>
</div>

  <script src="https://unpkg.com/lightweight-charts@4.1.1/dist/lightweight-charts.standalone.production.js"></script>
<script>
  let priceLine = null;
  let lastPrice = null;

  class CryptoChart {
    constructor(container, symbol, interval = '1m') {
      this.chartContainer = container;
      this.symbol = symbol;
      this.interval = interval;
      this.label = document.getElementById('label-btc');

      this.chart = LightweightCharts.createChart(this.chartContainer, {
        layout: {
          background: { color: '#1e1e1e' },
          textColor: '#ccc',
        },
        grid: {
          vertLines: { visible: false },
          horzLines: { visible: false },
        },
        timeScale: {
          timeVisible: true,
          secondsVisible: false,
          rightOffset: 10,

          // ✅ Corrigido para exibir horário de Brasília (UTC-3)
          timeFormatter: timestamp => {
            const date = new Date((timestamp - 3 * 3600) * 1000);
            return date.toLocaleTimeString('pt-BR', {
              hour: '2-digit',
              minute: '2-digit',
              hour12: false
            });
          }
        },
        crosshair: { mode: 1 },
      });

      this.candleSeries = this.chart.addCandlestickSeries({
        upColor: '#26a69a',
        downColor: '#ef5350',
        borderVisible: false,
        wickUpColor: '#26a69a',
        wickDownColor: '#ef5350',
      });

      this.candles = [];
      this.loadHistoricalData();
      this.setupResizeObserver();

      this.chart.subscribeCrosshairMove(param => {
        if (!param || !param.time || !param.point) {
          this.label.textContent = `${this.symbol}`;
          return;
        }

        const candle = this.candles.find(c => c.time === param.time);
        if (candle) {
          this.label.textContent = `${this.symbol} abertura: ${candle.open.toFixed(4)}, máxima: ${candle.high.toFixed(4)}, mínima: ${candle.low.toFixed(4)}, fechamento: ${candle.close.toFixed(4)}`;
        } else {
          this.label.textContent = `${this.symbol} Futuros - Gráfico 1 Minuto`;
        }
      });
    }

    async loadHistoricalData() {
      try {
        const url = `https://fapi.binance.com/fapi/v1/klines?symbol=${this.symbol}&interval=${this.interval}&limit=1440`;
        const res = await fetch(url);
        const data = await res.json();
        this.candles = data.map(c => ({
          time: c[0] / 1000,
          open: parseFloat(c[1]),
          high: parseFloat(c[2]),
          low: parseFloat(c[3]),
          close: parseFloat(c[4]),
        }));
        this.candleSeries.setData(this.candles);
        this.connectWebSocket();
      } catch (error) {
        console.error(`Erro carregando dados para ${this.symbol}`, error);
      }
    }

    connectWebSocket() {
      const url = `wss://fstream.binance.com/ws/${this.symbol.toLowerCase()}@kline_${this.interval}`;
      const socket = new WebSocket(url);

      socket.onmessage = (event) => {
        const msg = JSON.parse(event.data);
        if (!msg.k) return;
        const k = msg.k;
        const candle = {
          time: k.t / 1000,
          open: parseFloat(k.o),
          high: parseFloat(k.h),
          low: parseFloat(k.l),
          close: parseFloat(k.c),
        };

        const idx = this.candles.findIndex(c => c.time === candle.time);
        if (idx !== -1) this.candles[idx] = candle;
        else this.candles.push(candle);

        this.candleSeries.update(candle);
        lastPrice = candle.close;
      };

      socket.onclose = () => setTimeout(() => this.connectWebSocket(), 3000);
    }

    setupResizeObserver() {
      const ro = new ResizeObserver(() => {
        this.chart.applyOptions({
          width: this.chartContainer.clientWidth,
          height: this.chartContainer.clientHeight
        });
        this.chart.timeScale().fitContent();
      });
      ro.observe(this.chartContainer);
    }

    forceResize() {
      this.chart.applyOptions({
        width: this.chartContainer.clientWidth,
        height: this.chartContainer.clientHeight
      });
      this.chart.timeScale().fitContent();
    }
  }

  const chartInstance = new CryptoChart(document.getElementById('btc-chart'), 'BTCUSDT');

  // ⏱ Cronômetro com linha de preço
  function startCandleCountdownWithPrice(chart, series) {
    function updateCountdown() {
      const now = new Date();
      const secondsUTC = now.getUTCSeconds();
      const remaining = 60 - secondsUTC;
      const min = Math.floor(remaining / 60);
      const sec = remaining % 60;
      const timerText = `${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;

      if (lastPrice !== null) {
        if (priceLine) {
          series.removePriceLine(priceLine);
        }

        priceLine = series.createPriceLine({
          price: lastPrice,
          color: 'rgba(0,0,0,0)',
          lineWidth: 1,
          lineStyle: 0,
          axisLabelVisible: true,
          title: `⏱ ${timerText}`,
        });
      }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  }

  window.addEventListener('load', () => {
    setTimeout(() => {
      chartInstance.forceResize();
      startCandleCountdownWithPrice(chartInstance.chart, chartInstance.candleSeries);
    }, 200);
  });
</script>



  <script src="js/iniciar.js"></script>
  <script src="js/realizadosIA.js"></script>
  <script src="js/volumePorc.js"></script>
</body>
</html>
