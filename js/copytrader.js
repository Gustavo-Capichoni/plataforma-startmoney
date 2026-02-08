 // copytrader.js

  const traders = [
    {
      id: "0xxx521",
      nome: "Lenget",
      avatar: "https://i.pravatar.cc/220?img=1",
      badge: true,
      seguidores: "322 / 500",
      pnl: "+25.278,52",
      roi: "+14,00%",
      aum: "187.484,76",
      mdd: "12,00%",
      sharpe: "2,49"
    },
    //-----------
    {
    id: "0xxx307",
    nome: "Thiago Mendes",
    avatar: "https://i.pravatar.cc/220?img=2",
    badge: true,
    seguidores: "280 / 400",
    pnl: "+33.450,00",
    roi: "+10,20%",
    aum: "125.000,00",
    mdd: "5,40%",
    sharpe: "2,01"
  },
  {
    id: "0xxx308",
    nome: "Ana Beatriz",
    avatar: "https://i.pravatar.cc/220?img=3",
    badge: false,
    seguidores: "260 / 350",
    pnl: "+18.600,00",
    roi: "+8,60%",
    aum: "97.000,00",
    mdd: "6,90%",
    sharpe: "1,55"
  },
  {
    id: "0xxx309",
    nome: "Carlos Nunes",
    avatar: "https://i.pravatar.cc/220?img=4",
    badge: true,
    seguidores: "410 / 500",
    pnl: "+45.900,00",
    roi: "+15,00%",
    aum: "230.000,00",
    mdd: "8,20%",
    sharpe: "2,87"
  },
  {
    id: "0xxx310",
    nome: "Beatriz Luz",
    avatar: "https://i.pravatar.cc/220?img=5",
    badge: false,
    seguidores: "300 / 350",
    pnl: "+20.300,00",
    roi: "+7,00%",
    aum: "110.000,00",
    mdd: "4,80%",
    sharpe: "1,62"
  },
  {
    id: "0xxx311",
    nome: "Henrique Silva",
    avatar: "https://i.pravatar.cc/220?img=6",
    badge: true,
    seguidores: "390 / 450",
    pnl: "+39.500,00",
    roi: "+12,40%",
    aum: "175.000,00",
    mdd: "5,90%",
    sharpe: "2,20"
  },
  {
    id: "0xxx312",
    nome: "Cláudia Campos",
    avatar: "https://i.pravatar.cc/220?img=7",
    badge: true,
    seguidores: "340 / 400",
    pnl: "+29.100,00",
    roi: "+9,80%",
    aum: "142.000,00",
    mdd: "3,70%",
    sharpe: "1,98"
  },
  {
    id: "0xxx313",
    nome: "Eduardo Vasques",
    avatar: "https://i.pravatar.cc/220?img=8",
    badge: false,
    seguidores: "310 / 380",
    pnl: "+26.700,00",
    roi: "+8,20%",
    aum: "135.000,00",
    mdd: "4,60%",
    sharpe: "1,73"
  },
  {
    id: "0xxx314",
    nome: "Paula Fernandes",
    avatar: "https://i.pravatar.cc/220?img=9",
    badge: true,
    seguidores: "305 / 360",
    pnl: "+19.400,00",
    roi: "+7,70%",
    aum: "108.000,00",
    mdd: "3,20%",
    sharpe: "1,66"
  },
  {
    id: "0xxx315",
    nome: "Diego Ramos",
    avatar: "https://i.pravatar.cc/220?img=10",
    badge: false,
    seguidores: "270 / 320",
    pnl: "+23.800,00",
    roi: "+6,90%",
    aum: "95.000,00",
    mdd: "5,60%",
    sharpe: "1,49"
  },
  {
    id: "0xxx316",
    nome: "Larissa Monteiro",
    avatar: "https://i.pravatar.cc/220?img=11",
    badge: true,
    seguidores: "290 / 330",
    pnl: "+31.200,00",
    roi: "+10,00%",
    aum: "120.000,00",
    mdd: "4,10%",
    sharpe: "1,95"
  },

    //----

    {
      id: "0xxx522",
      nome: "Vince",
      avatar: "https://i.pravatar.cc/220?img=12",
      badge: true,
      seguidores: "415 / 600",
      pnl: "+32.492,10",
      roi: "+18,00%",
      aum: "215.320,90",
      mdd: "10,50%",
      sharpe: "3,12"
    },
    {
      id: "0xxx523",
      nome: "Marta Silva",
      avatar: "https://i.pravatar.cc/220?img=13",
      badge: false,
      seguidores: "233 / 300",
      pnl: "+12.540,00",
      roi: "+9,50%",
      aum: "123.125,70",
      mdd: "7,80%",
      sharpe: "1,92"
    },
    {
      id: "0xxx524",
      nome: "Joaquim Pereira",
      avatar: "https://i.pravatar.cc/221?img=14",
      badge: true,
      seguidores: "512 / 700",
      pnl: "+40.578,90",
      roi: "+21,00%",
      aum: "301.478,40",
      mdd: "11,00%",
      sharpe: "2,68"
    },
    {
      id: "0xxx525",
      nome: "Carla Rocha",
      avatar: "https://i.pravatar.cc/220?img=15",
      badge: false,
      seguidores: "198 / 250",
      pnl: "+8.726,30",
      roi: "+6,00%",
      aum: "95.657,90",
      mdd: "6,30%",
      sharpe: "1,35"
    },
    {
      id: "0xxx526",
      nome: "Lucas Almeida",
      avatar: "https://i.pravatar.cc/220?img=16",
      badge: true,
      seguidores: "634 / 800",
      pnl: "+55.432,00",
      roi: "+27,00%",
      aum: "402.340,00",
      mdd: "13,50%",
      sharpe: "3,11"
    },
    {
      id: "0xxx627",
      nome: "Sofia Lima",
      avatar: "https://i.pravatar.cc/220?img=17",
      badge: true,
      seguidores: "460 / 600",
      pnl: "+30.380,40",
      roi: "+18,50%",
      aum: "274.800,10",
      mdd: "10,20%",
      sharpe: "2,89"
    },
    {
      id: "0xxx548",
      nome: "Tiago Costa",
      avatar: "https://i.pravatar.cc/220?img=18",
      badge: false,
      seguidores: "350 / 450",
      pnl: "+15.700,00",
      roi: "+12,00%",
      aum: "168.120,00",
      mdd: "8,00%",
      sharpe: "2,21"
    },
    {
      id: "0xxx529",
      nome: "Renato Souza",
      avatar: "https://i.pravatar.cc/220?img=19",
      badge: true,
      seguidores: "489 / 650",
      pnl: "+38.920,80",
      roi: "+22,30%",
      aum: "315.002,50",
      mdd: "9,80%",
      sharpe: "2,56"
    },
    {
      id: "0xxx530",
      nome: "Daniela Martins",
      avatar: "https://i.pravatar.cc/220?img=20",
      badge: true,
      seguidores: "412 / 500",
      pnl: "+27.180,00",
      roi: "+16,00%",
      aum: "249.130,80",
      mdd: "10,10%",
      sharpe: "2,42"
    },
    {
      id: "0xxx531",
      nome: "Victor Pereira",
      avatar: "https://i.pravatar.cc/220?img=21",
      badge: false,
      seguidores: "320 / 400",
      pnl: "+22.510,00",
      roi: "+14,30%",
      aum: "180.950,40",
      mdd: "6,80%",
      sharpe: "2,15"
    },

        
    {
      id: "0xxx361",
      nome: "ISadoro",
      avatar: "https://i.pravatar.cc/220?img=22",
      badge: true,
      seguidores: "346 / 500",
      pnl: "+48.228,00",
      roi: "+18,00%",
      aum: "233.426,06",
      mdd: "10,00%",
      sharpe: "3,29"
    },
    {
      id: "0xxx691",
      nome: "Mailhi",
      avatar: "https://i.pravatar.cc/220?img=23",
      badge: true,
      seguidores: "249 / 500",
      pnl: "+11.852,50",
      roi: "+17,00%",
      aum: "224.397,00",
      mdd: "10,00%",
      sharpe: "1,99"
    },
    {
      id: "0xxx11",
      nome: "Docc fernades",
      avatar: "https://i.pravatar.cc/220?img=24",
      badge: true,
      seguidores: "297 / 500",
      pnl: "+35.440,50",
      roi: "+17,00%",
      aum: "224.266,30",
      mdd: "10,00%",
      sharpe: "2,79"
    },
    {
      id: "0xxx42",
      nome: "Ismail Salehi",
      avatar: "https://i.pravatar.cc/220?img=25",
      badge: true,
      seguidores: "376 / 500",
      pnl: "+49.580,50",
      roi: "+16,00%",
      aum: "433.262,00",
      mdd: "9,00%",
      sharpe: "2,33"
    },
    {
      id: "0xxx51",
      nome: "ferny costa",
      avatar: "https://i.pravatar.cc/220?img=26",
      badge: true,
      seguidores: "296 / 500",
      pnl: "+60.200,00",
      roi: "+22,00%",
      aum: "287.000,00",
      mdd: "17,00%",
      sharpe: "3,29"
    },
    {
      id: "0xxx62",
      nome: "D-Trump",
      avatar: "https://i.pravatar.cc/220?img=27",
      badge: true,
      seguidores: "300 / 300",
      pnl: "+20.137,57",
      roi: "+45,45%",
      aum: "115.278,00",
      mdd: "19,52%",
      sharpe: "0,15"
    },
    {
      id: "0xxx13",
      nome: "Legião Comercial",
      avatar: "https://i.pravatar.cc/220?img=28",
      badge: true,
      seguidores: "298 / 300",
      pnl: "+15.801,27",
      roi: "+20,80%",
      aum: "147.845,65",
      mdd: "7,72%",
      sharpe: "1,20"
    },
    {
      id: "0xxx44",
      nome: "MoneyDouble",
      avatar: "https://i.pravatar.cc/220?img=29",
      badge: true,
      seguidores: "185 / 300",
      pnl: "+6.617,95",
      roi: "+2,44%",
      aum: "333.166,74",
      mdd: "2,28%",
      sharpe: "2,35"
    },
    {
      id: "0xxx175",
      nome: "Melissa",
      avatar: "https://i.pravatar.cc/220?img=30",
      badge: false,
      seguidores: "200 / 300",
      pnl: "+10.000,00",
      roi: "+5,00%",
      aum: "80.000,00",
      mdd: "3,00%",
      sharpe: "1,10"
    },
    {
      id: "0xxx226",
      nome: "Janaina",
      avatar: "https://i.pravatar.cc/220?img=31",
      badge: true,
      seguidores: "280 / 300",
      pnl: "+18.000,00",
      roi: "+12,00%",
      aum: "90.000,00",
      mdd: "4,50%",
      sharpe: "1,30"
    },
    {
      id: "0xxx217",
      nome: "Garfild",
      avatar: "https://i.pravatar.cc/220?img=35",
      badge: true,
      seguidores: "310 / 350",
      pnl: "+22.000,00",
      roi: "+15,50%",
      aum: "120.000,00",
      mdd: "6,00%",
      sharpe: "1,60"
    },
    {
      id: "0xxx258",
      nome: "Marcola",
      avatar: "https://i.pravatar.cc/220?img=40",
      badge: false,
      seguidores: "150 / 200",
      pnl: "+7.000,00",
      roi: "+4,50%",
      aum: "60.000,00",
      mdd: "2,00%",
      sharpe: "1,00"
    },
    {
      id: "0xxx301",
      nome: "Marcela Ribeiro",
      avatar: "https://i.pravatar.cc/220?img=45",
      badge: true,
      seguidores: "400 / 500",
      pnl: "+35.000,00",
      roi: "+8,00%",
      aum: "130.000,00",
      mdd: "5,00%",
      sharpe: "1,80"
    },
    {
      id: "0xxx302",
      nome: "Patrícia Costa",
      avatar: "https://i.pravatar.cc/220?img=50",
      badge: false,
      seguidores: "350 / 450",
      pnl: "+25.000,00",
      roi: "+6,50%",
      aum: "100.000,00",
      mdd: "6,50%",
      sharpe: "1,40"
    },
    {
      id: "0xxx303",
      nome: "Rica Alves",
      avatar: "https://i.pravatar.cc/220?img=55",
      badge: true,
      seguidores: "320 / 400",
      pnl: "+40.000,00",
      roi: "+11,00%",
      aum: "150.000,00",
      mdd: "4,00%",
      sharpe: "2,00"
    },
    {
      id: "0xxx304",
      nome: "Martins",
      avatar: "https://i.pravatar.cc/220?img=60",
      badge: false,
      seguidores: "280 / 350",
      pnl: "+15.000,00",
      roi: "+5,50%",
      aum: "90.000,00",
      mdd: "7,00%",
      sharpe: "1,10"
    },
    {
      id: "0xxx305",
      nome: "Souza",
      avatar: "https://i.pravatar.cc/220?img=65",
      badge: true,
      seguidores: "360 / 500",
      pnl: "+30.000,00",
      roi: "+9,00%",
      aum: "110.000,00",
      mdd: "3,50%",
      sharpe: "1,70"
    },
    {
      id: "0xxx306",
      nome: "Juliana Dias",
      avatar: "https://i.pravatar.cc/220?img=69",
      badge: false,
      seguidores: "310 / 400",
      pnl: "+28.000,00",
      roi: "+7,80%",
      aum: "105.000,00",
      mdd: "4,50%",
      sharpe: "1,50"
    },
  ];

window.traders = traders;

const container1 = document.getElementById('traders-container');
const container2 = document.getElementById('traders-container-2');
const container3 = document.getElementById('traders-container-3');
const searchInput = document.getElementById('search');
const roiSelect = document.getElementById('roi');

function shuffleArray(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
}

function criarCard(trader) {
  const card = document.createElement('div');
  card.className = 'trader-card';
  card.dataset.traderId = trader.id;

  card.innerHTML = `
    <img src="${trader.avatar}" alt="Avatar" class="avatar">
    <h3>
      ${trader.nome} <small>#${trader.id}</small>
      ${trader.badge ? '<span style="color:#00fce7; font-size:0.75rem;">✔ Verificado</span>' : ''}
    </h3>
    <div class="stat"><strong>Seguidores:</strong> ${trader.seguidores}</div>
    <div class="stat"><strong>PnL 30d:</strong> ${trader.pnl}</div>
    <div class="stat"><strong>ROI:</strong> ${trader.roi}</div>
    <div class="stat"><strong>AUM:</strong> ${trader.aum}</div>
    <div class="stat"><strong>MDD:</strong> ${trader.mdd}</div>
    <div class="stat"><strong>Sharpe:</strong> ${trader.sharpe}</div>
    <div class="btn-group">
      <button class="btn btn-seguir">Seguir Trader</button>
      <button class="btn">COPY</button>
    </div>
  `;

  return card;
}

function ativarBotaoSeguir() {
  const seguirBtns = document.querySelectorAll('.btn-seguir');

  seguirBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.trader-card');
      const traderId = card.dataset.traderId;

      // Alterna a classe "rover"
      card.classList.toggle('rover');

      // Lê seguidos salvos
      let seguidos = JSON.parse(localStorage.getItem('tradersSeguidos')) || [];

      if (card.classList.contains('rover')) {
        if (!seguidos.includes(traderId)) {
          seguidos.push(traderId);
        }
      } else {
        seguidos = seguidos.filter(id => id !== traderId);
      }

      localStorage.setItem('tradersSeguidos', JSON.stringify(seguidos));
    });
  });
}

// ✅ Corrigida para suportar múltiplos traders
function marcarTraderSeguido() {
  const seguidos = JSON.parse(localStorage.getItem('tradersSeguidos')) || [];

  seguidos.forEach(id => {
    const card = document.querySelector(`.trader-card[data-trader-id="${id}"]`);
    if (card) {
      card.classList.add('rover');
    }
  });
}

function mostrarTraders() {
  const nomeBusca = searchInput.value.toLowerCase();
  const filtroROI = roiSelect.value;

  container1.innerHTML = '';
  container2.innerHTML = '';
  container3.innerHTML = '';

  const filtrados = traders.filter(t => {
    const nomeMatch = t.nome.toLowerCase().includes(nomeBusca);
    let roiValor = parseFloat(t.roi.replace(/[+, %]/g, '').replace(',', '.'));
    let roiMatch = true;

    if (filtroROI === 'Positivo') roiMatch = roiValor > 0;
    else if (filtroROI === 'Negativo') roiMatch = roiValor < 0;
    else if (filtroROI === 'Zero') roiMatch = roiValor === 0;

    return nomeMatch && roiMatch;
  });

  if (filtrados.length === 0) {
    container1.innerHTML = '<p>Nenhum trader encontrado.</p>';
    container2.innerHTML = '<p>Nenhum trader encontrado.</p>';
    container3.innerHTML = '<p>Nenhum trader encontrado.</p>';
    return;
  }

  shuffleArray(filtrados);

  const third = Math.ceil(filtrados.length / 3);
  const section1 = filtrados.slice(0, third);
  const section2 = filtrados.slice(third, third * 2);
  const section3 = filtrados.slice(third * 2);

  section1.forEach(trader => container1.appendChild(criarCard(trader)));
  section2.forEach(trader => container2.appendChild(criarCard(trader)));
  section3.forEach(trader => container3.appendChild(criarCard(trader)));

  ativarBotaoSeguir();
  marcarTraderSeguido(); // Aplica classe rover nos já seguidos
}

function atualizarPNLs() {
  traders.forEach(trader => {
    let valorOriginal = parseFloat(trader.pnl.replace(/[+.]/g, '').replace(',', '.'));
    const variacao = (Math.random() * 0.04) - 0.02;
    const novoValor = valorOriginal * (1 + variacao);
    const novoPnL = novoValor.toLocaleString('pt-BR', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
    trader.pnl = `+${novoPnL}`;
  });

  mostrarTraders();
}

searchInput.addEventListener('input', mostrarTraders);
roiSelect.addEventListener('change', mostrarTraders);

shuffleArray(traders);
mostrarTraders();

// Atualiza PnL a cada hora (3600000 ms)
setInterval(atualizarPNLs, 30000);
// setInterval(atualizarPNLs, 10000); // para testes
