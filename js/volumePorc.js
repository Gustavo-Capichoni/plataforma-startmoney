

    function gerarPercentual() {
      const min = 60;
      const max = 86;
      return (Math.random() * (max - min) + min).toFixed(1);
    }

    function atualizarPercentual() {
      const valor = gerarPercentual();
      document.getElementById('percentualDisplay').textContent = `${valor}%`;
    }

    // Atualizado em ao carregar a página
    atualizarPercentual();

    // Atualiza a cada 20 minutos
    setInterval(atualizarPercentual, 20 * 60 * 1000);

      async function fetchVolume() {
      try {
        const res = await fetch('https://fapi.binance.com/fapi/v1/ticker/24hr?symbol=BTCUSDT');
        const data = await res.json();
        const volume = parseFloat(data.volume).toLocaleString('pt-BR', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });

        document.getElementById('volumeValue').textContent = `${volume} contratos`;

        const now = new Date();
        document.getElementById('lastUpdated').textContent = `Atualizado: ${now.toLocaleTimeString('pt-BR')}`;
      } catch (error) {
        document.getElementById('volumeValue').textContent = 'Erro ao carregar dados';
        document.getElementById('lastUpdated').textContent = '';
        console.error('Erro ao buscar volume:', error);
      }
    }

    fetchVolume();

    // Atualiza a cada 1 hora
    setInterval(fetchVolume, 3600000);