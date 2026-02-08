(() => {
  const modal = document.createElement('div');
  modal.id = 'copy-modal';
  Object.assign(modal.style, {
    display: 'none',
    position: 'fixed',
    top: '0', left: '0',
    width: '100%', height: '100%',
    backgroundColor: 'rgba(10, 10, 30, 0.85)',
    justifyContent: 'center',
    alignItems: 'center',
    zIndex: '10000',
    backdropFilter: 'blur(8px)',
    fontFamily: "'Orbitron', sans-serif",
  });

  modal.innerHTML = `
    <div id="modal-content" style="
      background: #0f1422;
      border-radius: 16px;
      box-shadow: 0 0 20px #00fce7;
      max-width: 420px;
      width: 90%;
      padding: 30px 25px 25px 25px;
      color: #00fce7;
      position: relative;
      text-align: center;
      user-select: none;
    ">
      <button id="close-copy-modal" style="
        position: absolute;
        top: 12px;
        right: 12px;
        background: transparent;
        border: none;
        font-size: 28px;
        color: #00fce7;
        cursor: pointer;
        font-weight: bold;
        line-height: 1;
      ">&times;</button>

      <h2 style="margin-bottom: 6px; font-weight: 700; font-size: 1.8rem;">Copiar Trader</h2>
      <div id="trader-info" style="margin-bottom: 20px; font-size: 1.1rem;">
        <strong id="trader-name"></strong><br>
        <span>PnL 30d: <span id="trader-pnl"></span></span><br>
        <span>ROI: <span id="trader-roi"></span></span>
      </div>
      <p style="margin-bottom: 6px; font-weight: 700; font-size: 0.8rem;">proximo vencimento 5D</p>
      <canvas id="performance-chart" width="350" height="120" style="margin-bottom: 25px; border-radius: 8px; background: #01091f;"></canvas>
      <p style="font-size: 0.9rem; margin-bottom: 6px;">valor mínimo para copiar (20:00 USDT):</p>
      <input id="copy-amount" type="number" min="20" value="20" style="
        width: 100%; 
        padding: 12px; 
        margin-bottom: 15px; 
        border-radius: 8px;
        border: none;
        font-size: 1.1rem;
        font-weight: 700;
        background: #02132e;
        color: #00fce7;
        text-align: center;
      " />
      <button id="subscribe-btn" style="
        background: linear-gradient(90deg, #00fce7, #0077ff);
        border: none;
        padding: 12px 0;
        border-radius: 10px;
        color: #000;
        font-weight: 900;
        font-size: 1.2rem;
        cursor: pointer;
        transition: background 0.3s ease;
      ">Subscrever</button>
    </div>
  `;

  document.body.appendChild(modal);

  const closeBtn = modal.querySelector('#close-copy-modal');
  const subscribeBtn = modal.querySelector('#subscribe-btn');
  const inputAmount = modal.querySelector('#copy-amount');
  const traderNameElem = modal.querySelector('#trader-name');
  const traderPnlElem = modal.querySelector('#trader-pnl');
  const traderRoiElem = modal.querySelector('#trader-roi');
  const chartCanvas = modal.querySelector('#performance-chart');
  let chartInstance = null;
  let currentTrader = null;

  function parsePnlToNumber(pnlStr) {
    if (!pnlStr) return 0;
    let numStr = pnlStr.replace(/[+.]/g, '').replace(',', '.').trim();
    let num = parseFloat(numStr);
    return isNaN(num) ? 0 : num;
  }

  function gerarDadosDesempenho(basePnl) {
    const data = [];
    for (let i = 0; i < 5; i++) {
      const variation = (Math.random() * 0.05) * basePnl;
      const val = basePnl - variation - (5 - i) * basePnl * 0.01;
      data.push(parseFloat(Math.max(0, val).toFixed(2)));
    }
    data.push(parseFloat(basePnl.toFixed(2)));
    return data;
  }

  function criarGrafico(dados) {
    if (chartInstance) chartInstance.destroy();
    chartInstance = new Chart(chartCanvas, {
      type: 'line',
      data: {
        labels: ['-5d', '-4d', '-3d', '-2d', '-1d', 'Hoje'],
        datasets: [{
          label: 'Desempenho',
          data: dados,
          borderColor: '#00fce7',
          backgroundColor: 'rgba(0, 252, 231, 0.2)',
          borderWidth: 2,
          pointRadius: 3,
          pointBackgroundColor: '#00fce7',
          tension: 0.3,
        }]
      },
      options: {
        responsive: false,
        animation: { duration: 700 },
        plugins: { legend: { display: false } },
        scales: {
          x: {
            display: true,
            ticks: { color: '#00fce7', font: { family: "'Orbitron', sans-serif" } },
            grid: { display: false }
          },
          y: { display: false, beginAtZero: true }
        },
        elements: { line: { borderJoinStyle: 'round' } },
        maintainAspectRatio: false,
      }
    });
  }

  function openModal(trader) {
    currentTrader = trader;
    traderNameElem.textContent = trader.nome;
    traderPnlElem.textContent = trader.pnl;
    traderRoiElem.textContent = trader.roi;

    const pnlNumber = parsePnlToNumber(trader.pnl);
    const dadosGrafico = gerarDadosDesempenho(pnlNumber);
    criarGrafico(dadosGrafico);

    inputAmount.value = 20;
    modal.style.display = 'flex';
    inputAmount.focus();
  }

  function closeModal() {
    modal.style.display = 'none';
  }

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

  // ✅ Subtrai saldo ao subscrever
  subscribeBtn.addEventListener('click', () => {
  const valor = parseFloat(inputAmount.value);
  if (isNaN(valor) || valor < 20) {
    alert('Por favor, digite um valor mínimo de 20 USDT.');
    inputAmount.focus();
    return;
  }

  const saldoSpan = document.getElementById('saldoUsuario');
  const saldoTexto = saldoSpan.textContent.replace(/[^\d.,]/g, '').replace(',', '.');
  const saldoAtual = parseFloat(saldoTexto);

  if (isNaN(saldoAtual) || saldoAtual < valor) {
    alert('Saldo insuficiente para copiar esse trader.');
    return;
  }

  const novoSaldo = saldoAtual - valor;
  const traderPnlNum = parsePnlToNumber(currentTrader.pnl);

  // 1. Atualiza saldo
  fetch('atualiza_saldo.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `saldo=${encodeURIComponent(novoSaldo.toFixed(8))}`
  })
  .then(res => res.json())
  .then(data => {
    if (!data.success) {
      alert('Erro ao atualizar saldo: ' + (data.error || 'erro desconhecido'));
      return;
    }

    // Atualiza saldo visualmente
    saldoSpan.textContent = `${data.saldo.toFixed(8)} USDT💼`;

    // 2. Registra subscrição no banco
    return fetch('registrar_subscricao.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `trader_id=${encodeURIComponent(currentTrader.id)}&valor_copiado=${encodeURIComponent(valor)}&pnl_original=${encodeURIComponent(traderPnlNum)}`
    });
  })
  .then(res => res?.json())
  .then(data => {
    if (data?.success) {
      alert(`Você subscreveu ${valor} USDT para copiar o trader: ${currentTrader.nome}`);
      closeModal();
    } else if (data) {
      alert('Erro ao registrar subscrição: ' + (data.error || 'erro desconhecido'));
    }
  })
  .catch(err => {
    console.error('Erro na requisição:', err);
    alert('Erro de rede ao tentar concluir a subscrição.');
  });
});


  document.addEventListener('click', e => {
    if (e.target.classList.contains('btn') && e.target.textContent.trim() === 'COPY') {
      const card = e.target.closest('.trader-card');
      if (!card) return;
      const traderId = card.querySelector('h3 small').textContent.replace('#', '').trim();
      if (window.traders) {
        const trader = window.traders.find(t => t.id === traderId);
        if (trader) openModal(trader);
      }
    }
  });
})();
