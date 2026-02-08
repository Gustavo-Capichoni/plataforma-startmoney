document.addEventListener('DOMContentLoaded', () => {
  const btnIniciar = document.getElementById('btnIniciar');
  const botoesTempo = document.querySelectorAll('.times button');
  const cronometro = document.getElementById('cronometro');
  const inputValor = document.getElementById('input');
  const modalIncremento = document.getElementById('modalIncremento');
  const valorIncrementadoSpan = document.getElementById('valorIncrementado');
  const porcentagemSpan = document.getElementById('porcentagemIncrementada');
  const simboloSpan = document.getElementById('simboloIncremento');
  const saldoSpan = document.getElementById('saldoUsuario');
  const historicoDiv = document.getElementById('history');

  let waitingInterval = null;
  let nextTriggerMinute = null;
  let tempoFinal = null;
  let tempoSelecionado = '1H';
  let valorInvestido = 0;
  let contagemIncrementos = 0;
  let proximoIntervaloPerda = Math.floor(Math.random() * 7) + 3;

  // ======= BLOQUEIO POR NÍVEL DO USUÁRIO =======
  const niveisPermitidos = ["Traders Senior", "Traders Expert", "Traders Elite", "Traders Master"];
  if (typeof nivelUsuario !== 'undefined') {
    if (!niveisPermitidos.includes(nivelUsuario)) {
      const botoesBloqueados = document.querySelectorAll('button[data-tempo="1D"], button[data-tempo="1S"], button[data-tempo="1M"]');
      botoesBloqueados.forEach(botao => {
        botao.disabled = true;
        botao.classList.add('botao-bloqueado');
        botao.title = "Disponível apenas para Traders Senior ou superior";
      });
    }
  }

  // ======= CARREGAR HISTÓRICO SALVO DO BANCO =======
  fetch('carregar_historicoIA.php')
    .then(res => res.json())
    .then(dados => {
      dados.forEach(trade => {
        const linha = document.createElement('div');
        const direcao = trade.direcao === 'UP' ? '↑' : '↓';
        const cor = trade.direcao === 'UP' ? '#0f0' : '#f44';

        // Aqui exibe DATA + HORA completos:
        const dataHora = new Date(trade.timestamp);
        const dataFormatada = dataHora.toLocaleDateString('pt-BR');
        const horaFormatada = dataHora.toLocaleTimeString('pt-BR', { hour12: false });

        linha.innerHTML = `
          <div style="display: flex; justify-content: space-between; padding: 2px 6px; font-size: 0.75rem; border-bottom: 1px solid #333; color: ${cor};">
            <span style="width: 20%">${dataFormatada} ${horaFormatada} ${direcao}</span>
            <span style="width: 20%">${parseFloat(trade.preco_entrada).toFixed(2)}</span>
            <span style="width: 20%">${parseFloat(trade.valor_investido).toFixed(2)}</span>
            <span style="width: 20%">${parseFloat(trade.preco_saida).toFixed(2)}</span>
            <span style="width: 20%">${parseFloat(trade.resultado).toFixed(8)}</span>
          </div>
        `;
        historicoDiv.appendChild(linha);
      });
    })
    .catch(() => {
      console.error('Erro ao carregar histórico inicial');
    });

  const valorSalvo = localStorage.getItem('valorInvestidoTemp');
  if (valorSalvo && saldoSpan) {
    const saldoAtual = parseFloat(saldoSpan.textContent.replace(' USDT', '').replace(',', '.'));
    const novoSaldo = saldoAtual + parseFloat(valorSalvo);
    saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT`;
    atualizarSaldoNoBanco(novoSaldo);
    localStorage.removeItem('valorInvestidoTemp');
  }

  botoesTempo.forEach(botao => {
    botao.addEventListener('click', () => {
      botoesTempo.forEach(b => b.classList.remove('active'));
      botao.classList.add('active');
      tempoSelecionado = botao.dataset.tempo;
    });
  });

  function calcularTempoFinal() {
    const agora = new Date();
    switch (tempoSelecionado) {
      case '1H': agora.setHours(agora.getHours() + 1); break;
      case '1D': agora.setDate(agora.getDate() + 1); break;
      case '1S': agora.setDate(agora.getDate() + 7); break;
      case '1M': agora.setMonth(agora.getMonth() + 1); break;
    }
    return agora;
  }

  function sorteiaProximoMinuto() {
    const now = new Date();
    const minutosAtuais = now.getUTCMinutes();
    const minutosAleatorios = Math.floor(Math.random() * 7) + 3;
    return (minutosAtuais + minutosAleatorios) % 60;
  }

  function formatarTempo(segundos) {
    const h = Math.floor(segundos / 3600);
    const m = Math.floor((segundos % 3600) / 60);
    const s = segundos % 60;
    return [h, m, s].map(v => v.toString().padStart(2, '0')).join(':');
  }

  function mostrarModal(valor, porcentagem, positivo = true) {
    valorIncrementadoSpan.textContent = valor.toFixed(8);
    porcentagemSpan.textContent = porcentagem.toFixed(2);
    simboloSpan.textContent = positivo ? '+' : '-';
    modalIncremento.style.color = positivo ? '#0f0' : '#f44';
    modalIncremento.style.background = positivo ? '#222' : '#400';
    modalIncremento.style.boxShadow = positivo ? '0 0 10px #0f0' : '0 0 10px #f44';
    modalIncremento.style.display = 'block';
    setTimeout(() => {
      modalIncremento.style.display = 'none';
    }, 15000);
  }

  function atualizarSaldoNoBanco(novoSaldo) {
    fetch('atualiza_saldo.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `saldo=${encodeURIComponent(novoSaldo)}`
    })
      .then(res => res.json())
      .then(data => {
        if (!data.success) {
          console.error('Erro ao atualizar saldo no banco:', data.error);
        }
      })
      .catch(() => {
        console.error('Erro de rede ao atualizar saldo no banco');
      });
  }

  btnIniciar.addEventListener('click', () => {
    const loader = document.getElementById('loader');
    const mensagemIA = document.getElementById('mensagemIA');

    const valorInput = inputValor.value.trim();
    const valorFloat = parseFloat(valorInput);

    if (waitingInterval !== null) {
      if (saldoSpan && valorInvestido > 0) {
        const saldoAtual = parseFloat(saldoSpan.textContent.replace(' USDT', '').replace(',', '.'));
        const novoSaldo = saldoAtual + valorInvestido;
        saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT`;
        atualizarSaldoNoBanco(novoSaldo);
        valorInvestido = 0;
        localStorage.removeItem('valorInvestidoTemp');
      }

      clearInterval(waitingInterval);
      waitingInterval = null;
      nextTriggerMinute = null;
      tempoFinal = null;
      cronometro.textContent = "00:00:00";

      btnIniciar.textContent = "Iniciar";
      btnIniciar.classList.remove('hover-active');
      loader.style.display = 'none';
      inputValor.disabled = false;

      mensagemIA.innerHTML = ''; // limpa a mensagem ao parar

      if (chartInstance && chartInstance.markerSeries) {
        chartInstance.markerSeries.setMarkers([]);
      }
      return;
    }

    if (valorInput === "" || valorFloat < 1 || isNaN(valorFloat)) {
      alert("Por favor, insira um valor mínimo de 1 USDT.");
      inputValor.focus();
      return;
    }

    if (saldoSpan) {
      const saldoTexto = saldoSpan.textContent.replace(' USDT', '').replace(',', '.');
      const saldoAtual = parseFloat(saldoTexto);
      if (saldoAtual < valorFloat) {
        alert("Saldo insuficiente.");
        return;
      }
      const novoSaldo = saldoAtual - valorFloat;
      saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT`;
      atualizarSaldoNoBanco(novoSaldo);
      valorInvestido = valorFloat;
      localStorage.setItem('valorInvestidoTemp', valorFloat);
    }

    inputValor.disabled = true;

    if (typeof chartInstance === 'undefined' || !Array.isArray(chartInstance.candles)) {
      alert("Gráfico ainda não carregado.");
      return;
    }

    const candles = chartInstance.candles;
    if (candles.length < 2) {
      alert("Aguardando mais candles para inserir setas.");
      return;
    }

    btnIniciar.textContent = "Parar";
    btnIniciar.classList.add('hover-active');
    loader.style.display = 'inline-block';
    nextTriggerMinute = sorteiaProximoMinuto();
    tempoFinal = calcularTempoFinal();

    mensagemIA.innerHTML = `<div style="color: rgba(6, 240, 228, 0.67); font-size: 0.9rem;">Não saia e nem feche a página enquanto a I.A trabalha.</div>`;

    let jaMarcado = false;

    waitingInterval = setInterval(() => {
      const agora = new Date();
      let diffSegundos = Math.floor((tempoFinal - agora) / 1000);
      cronometro.textContent = formatarTempo(Math.max(diffSegundos, 0));

      if (agora >= tempoFinal) {
        clearInterval(waitingInterval);
        waitingInterval = null;
        nextTriggerMinute = null;
        tempoFinal = null;
        cronometro.textContent = "00:00:00";

        btnIniciar.textContent = "Iniciar";
        btnIniciar.classList.remove('hover-active');
        loader.style.display = 'none';
        mensagemIA.innerHTML = ''; // limpa ao terminar

        inputValor.disabled = false;

        if (saldoSpan && valorInvestido > 0) {
          const saldoAtual = parseFloat(saldoSpan.textContent.replace(' USDT', '').replace(',', '.'));
          const novoSaldo = saldoAtual + valorInvestido;
          saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT`;
          atualizarSaldoNoBanco(novoSaldo);
          valorInvestido = 0;
          localStorage.removeItem('valorInvestidoTemp');
        }

        if (chartInstance && chartInstance.markerSeries) {
          chartInstance.markerSeries.setMarkers([]);
        }

        alert("Tempo finalizado.");
        return;
      }

      const segundosUTC = agora.getUTCSeconds();
      const minutosUTC = agora.getUTCMinutes();

      if (minutosUTC === nextTriggerMinute && segundosUTC >= 1 && segundosUTC <= 3 && !jaMarcado) {
        jaMarcado = true;

        const penultimo = candles[candles.length - 2];

        if (!chartInstance.markerSeries) {
          chartInstance.markerSeries = chartInstance.candleSeries;
        }

        const variacao = penultimo.high - penultimo.low;
        const porcentagem = variacao;
        let incremento = (porcentagem / 100) * valorInvestido;
        let positivo = true;

        contagemIncrementos++;

        if (contagemIncrementos === proximoIntervaloPerda) {
          incremento *= -1;
          positivo = false;
          proximoIntervaloPerda = contagemIncrementos + Math.floor(Math.random() * 7) + 3;
        }

        const saldoAtual = parseFloat(saldoSpan.textContent.replace(' USDT', '').replace(',', '.'));
        const novoSaldo = saldoAtual + incremento;
        saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT`;
        atualizarSaldoNoBanco(novoSaldo);

        mostrarModal(Math.abs(incremento), porcentagem, positivo);

        const markers = [
          {
            time: penultimo.time,
            position: 'aboveBar',
            color: 'green',
            shape: 'arrowDown',
            text: `Entry: ${penultimo.high.toFixed(2)}`
          },
          {
            time: penultimo.time,
            position: 'belowBar',
            color: 'red',
            shape: 'arrowUp',
            text: `Entry: ${penultimo.low.toFixed(2)}`
          }
        ];

        chartInstance.markerSeries.setMarkers(markers);
        const agoraTexto = new Date().toLocaleDateString('pt-BR') + ' ' + new Date().toLocaleTimeString('pt-BR', { hour12: false });

        const direcao = positivo ? '↑' : '↓';
        const cor = positivo ? '#0f0' : '#f44';
        const realizado = incremento.toFixed(8);
        const quantidade = valorInvestido.toFixed(2);

        let preco, saida;
        if (penultimo.close > penultimo.open) {
          preco = penultimo.low.toFixed(2);
          saida = (penultimo.high - 1).toFixed(2);
        } else {
          preco = penultimo.high.toFixed(2);
          saida = (penultimo.low + 1).toFixed(2);
        }

        const linhaHistorico = document.createElement('div');
        linhaHistorico.innerHTML = `
          <div style="display: flex; justify-content: space-between; padding: 2px 6px; font-size: 0.75rem; border-bottom: 1px solid #333; color: ${cor};">
            <span style="width: 20%">${agoraTexto} ${direcao}</span>
            <span style="width: 20%">${preco}</span>
            <span style="width: 20%">${quantidade}</span>
            <span style="width: 20%">${saida}</span>
            <span style="width: 20%">${realizado}</span>
          </div>
        `;
        historicoDiv.prepend(linhaHistorico);

        // Enviar para o banco
        fetch('salvar_historicoIA.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: new URLSearchParams({
            trader_id: 'IA001',
            direcao: positivo ? 'UP' : 'DOWN',
            preco_entrada: preco,
            valor_investido: valorInvestido,
            preco_saida: saida,
            resultado: incremento.toFixed(8),
            percentual: porcentagem.toFixed(2)
          })
        })
        .then(res => res.json())
        .then(data => {
          if (!data.success) {
            console.error('Erro ao salvar histórico:', data.error);
          }
        })
        .catch(() => {
          console.error('Erro de rede ao salvar histórico');
        });

        nextTriggerMinute = sorteiaProximoMinuto();

        setTimeout(() => {
          jaMarcado = false;
        }, 4000);
      }
    }, 1000);
  });
});
