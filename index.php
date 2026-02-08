<?php //index.php
ini_set('session.gc_maxlifetime', 86400); // 24 horas
session_start();

$erro = $_GET['erro'] ?? '';
$sucesso = $_GET['sucesso'] ?? '';
$msg = '';

if ($erro === 'senha') {
    $msg = 'Senha incorreta.';
} elseif ($erro === 'usuario') {
    $msg = 'Usuário não encontrado.';
} elseif ($erro === 'senhas') {
    $msg = 'As senhas não coincidem.';
} elseif ($erro === 'usuario_cadastrado') {
    $msg = 'Usuário já cadastrado (email ou telefone).';
} elseif ($erro === 'servidor') {
    $msg = 'Erro no servidor. Tente novamente.';
} elseif ($sucesso === 'cadastro') {
    $msg = 'Cadastro realizado com sucesso. Faça login.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CryptoDash - Área do Cliente</title>
  <link rel="stylesheet" href="css/index.css">
 
  <style>
    .mensagem-erro {
      color: #ff4c4c;
      background: #330000;
      border: 1px solid #ff4c4c;
      padding: 10px 15px;
      margin: 1rem auto;
      max-width: 400px;
      border-radius: 6px;
      text-align: center;
      font-weight: bold;
      font-size: 1.1rem;
      box-shadow: 0 0 8px #ff4c4caa;
    }

    .mensagem-sucesso {
      color: #00cc66;
      background: #002b11;
      border: 1px solid #00cc66;
      padding: 10px 15px;
      margin: 1rem auto;
      max-width: 400px;
      border-radius: 6px;
      text-align: center;
      font-weight: bold;
      font-size: 1.1rem;
      box-shadow: 0 0 8px #00cc66aa;
    }

    /* Estilos básicos para os modais */
    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal.active {
      display: flex;
    }
    .modal-content {
      background: #111;
      padding: 2rem;
      border-radius: 8px;
      max-width: 400px;
      width: 90%;
      color: #eee;
      text-align: center;
      position: relative;
    }
    .modal-content button.close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #ccc;
      cursor: pointer;
    }
    .submit-btn {
      background: #ff1a1a;
      color: #fff;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      margin-top: 1rem;
      width: 100%;
      font-size: 1rem;
      transition: background-color 0.3s;
    }
    .submit-btn:hover {
      background: #cc1515;
    }
    footer {
    height: 40px;
    background-color: #1e1e1e;
    box-shadow: 0 -2px 5px rgba(0,0,0,0.7);
    color: #888c9b;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 0.9rem;
    font-family: 'Poppins', sans-serif;
    user-select: none;
  }
  </style>
</head>
<body>

  <header>
    <div class="logo">CryptoDash</div>
    <nav>
      <button id="btnEntrar">Entrar</button>
      <button id="btnCadastrar">Cadastrar</button>
    </nav>
  </header>

  <main>
    <?php if ($msg): ?>
      <div class="<?= $sucesso ? 'mensagem-sucesso' : 'mensagem-erro' ?>">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>

    <div class="container">
      <h1>Bem-vindo à CryptoDash</h1>
      <p>Plataforma de monitoramento e análise de criptomoedas em tempo real.</p>
    </div>
  </main>

  <!-- Modal Entrar -->
  <div id="modalEntrar" class="modal">
    <div class="modal-content">
      <button class="close-btn" aria-label="Fechar">&times;</button>
      <h2>Entrar</h2>
      <form id="formEntrar" method="POST" action="login.php">
        <label for="loginEmail">Email</label>
        <input type="email" id="loginEmail" name="email" required />
        <label for="loginSenha">Senha</label>
        <input type="password" id="loginSenha" name="senha" required />
        <button type="submit" class="submit-btn" onclick="this.disabled = true; this.form.submit();">Entrar</button>
      </form>
    </div>
  </div>

  <!-- Modal Cadastrar -->
  <div id="modalCadastrar" class="modal">
    <div class="modal-content">
      <button class="close-btn" aria-label="Fechar">&times;</button>
      <h2>Cadastrar</h2>
      <form id="formCadastrar" method="POST" action="cadastrar.php">
        <label for="cadastroEmail">Email</label>
        <input type="email" id="cadastroEmail" name="email" required />
        <label for="cadastroTelefone">Telefone</label>
        <input
          type="tel"
          id="cadastroTelefone"
          name="telefone"
          required
          pattern="\d*"
          inputmode="numeric"
          oninput="this.value = this.value.replace(/[^0-9]/g, '')"
        />
        <label for="cadastroSenha">Senha</label>
        <input type="password" id="cadastroSenha" name="senha" required />
        <label for="cadastroSenhaConfirm">Confirmar Senha</label>
        <input type="password" id="cadastroSenhaConfirm" name="senha_confirmar" required />
        <button type="submit" class="submit-btn">Cadastrar</button>
      </form>
    </div>
  </div>

  <!-- Modal Boas-vindas -->
  <div id="modalBoasVindas" class="modal">
    <div class="modal-content">
      <h2>🎉 Bem-vindo à CryptoDash!</h2>
      <p>Cadastro concluído com sucesso. Estamos felizes em ter você conosco.</p>
      <button id="btnContinuar" class="submit-btn">Continuar</button>
    </div>
  </div>

  <!-- Tela de bônus -->
  <div id="bonusScreen" style="
    display: none;
    position: fixed;
    inset: 0;
    background: #000;
    justify-content: center;
    align-items: center;
    z-index: 9999;
  ">
    <img src="imagens/moedas.png" alt="Bonus" style="
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 10000;
    ">
    <div style="
      position: relative;
      z-index: 10001;
      color: #0f0;
      font-size: 2rem;
      font-weight: bold;
      background: rgba(0, 0, 0, 0.6);
      padding: 20px 40px;
      border-radius: 12px;
    ">
      Você ganhou <strong>10.000 USDT</strong>!
    </div>
  </div>

<section class="ativos12"> 
  <div class="container12">
    <h2>Mercado em tempo real</h2>
    <div class="ativos-grid12">
      <div class="ativo-card12 positivo12">
        <h3>Bitcoin (BTC)</h3>
        <p id="btcPreco">R$ 600.351,00</p>
        <p id="btcUsdt">USDT: 0.00</p> <!-- novo -->
        <span id="btcVariacao">+2,38%</span>
      </div>
      <div class="ativo-card12 positivo12">
        <h3>Ethereum (ETH)</h3>
        <p id="ethPreco">R$ 13.586,00</p>
        <p id="ethUsdt">USDT: 0.00</p>
        <span id="ethVariacao">+0,34%</span>
      </div>
      <div class="ativo-card12 positivo12">
        <h3>Solana (SOL)</h3>
        <p id="solPreco">R$ 807,56</p>
        <p id="solUsdt">USDT: 0.00</p>
        <span id="solVariacao">+0,85%</span>
      </div>
      <div class="ativo-card12 positivo12">
        <h3>XRP (XRP)</h3>
        <p id="xrpPreco">R$ 12,24</p>
        <p id="xrpUsdt">USDT: 0.00</p>
        <span id="xrpVariacao">+0,08%</span>
      </div>
      <div class="ativo-card12 positivo12">
        <h3>Tether (USDT)</h3>
        <p id="usdtPreco">R$ 5,57</p>
        <p id="usdtUsdt">USDT: 1.00</p> <!-- USDT sempre 1 -->
        <span id="usdtVariacao">+0,78%</span>
      </div>
    </div>
    <a href="#" class="btn-secundario12">Negociar agora</a>
  </div>
</section>


  <header class="topo12">
    <div class="container12">
     
      <p>Uma das maiores plataformas de investimentos em ativos digitais da América Latina</p>
      <a id="btnAbrirConta" class="btn-principal12">Abrir conta</a>
    </div>
  </header>

  <section class="trust12">
    <div class="container12">
      <p>Do perfil conservador ao mais arrojado, o CD tem a confiança de mais de <strong>2.5 milhões de pessoas</strong>. São mais de <strong>750 opções de ativos</strong> para você começar a investir com segurança.</p>
    </div>
  </section>

  

  <section class="produtos12">
    <div class="container12">
      <h2>Potencialize sua carteira de investimentos</h2>
      <div class="produtos-grid12">
        <div class="produto12">Criptomoedas<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Renda Fixa Digital<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Empréstimo<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Renda Variável Digital<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Renda Passiva<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Seja  One<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Perfil Investidor<br><a href="#">Saiba mais</a></div>
        <div class="produto12">Cesta Inteligente<br><a href="#">Saiba mais</a></div>
      </div>
    </div>
  </section>

  <footer>
    © 2018 CryptoDash   -  Preferências de Cookies
  </footer>

<script>
  const modalEntrar = document.getElementById('modalEntrar');
  const modalCadastrar = document.getElementById('modalCadastrar');
  const btnEntrar = document.getElementById('btnEntrar');
  const btnCadastrar = document.getElementById('btnCadastrar');
  const closeButtons = document.querySelectorAll('.close-btn');
  const btnAbrirConta = document.getElementById('btnAbrirConta');

  btnEntrar.addEventListener('click', () => {
    modalEntrar.classList.add('active');
    modalCadastrar.classList.remove('active');
  });

  btnCadastrar.addEventListener('click', () => {
    modalCadastrar.classList.add('active');
    modalEntrar.classList.remove('active');
  });

  btnAbrirConta.addEventListener('click', () => {
    modalCadastrar.classList.add('active');
    modalEntrar.classList.remove('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  closeButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      modalEntrar.classList.remove('active');
      modalCadastrar.classList.remove('active');
    });
  });

  window.addEventListener('click', (e) => {
    if (e.target === modalEntrar) modalEntrar.classList.remove('active');
    if (e.target === modalCadastrar) modalCadastrar.classList.remove('active');
  });

  window.onload = () => {
    <?php if ($erro === 'senha' || $erro === 'usuario'): ?>
      modalEntrar.classList.add('active');
    <?php elseif ($erro === 'senhas' || $erro === 'usuario_cadastrado' || $erro === 'servidor'): ?>
      modalCadastrar.classList.add('active');
    <?php elseif ($sucesso === 'boasvindas'): ?>
      document.getElementById('modalBoasVindas').classList.add('active');
    <?php endif; ?>
  };

  document.getElementById('formCadastrar').addEventListener('submit', function (e) {
    const senha = document.getElementById('cadastroSenha').value;
    const confirmar = document.getElementById('cadastroSenhaConfirm').value;
    if (senha !== confirmar) {
      e.preventDefault();
      alert('As senhas não coincidem.');
    }
  });

  const btnContinuar = document.getElementById('btnContinuar');
  if (btnContinuar) {
    btnContinuar.addEventListener('click', () => {
      document.getElementById('modalBoasVindas').classList.remove('active');
      const bonus = document.getElementById('bonusScreen');
      bonus.style.display = 'flex';
      setTimeout(() => {
        window.location.href = 'area-logada.php';
      }, 5000);
    });
  }
</script>

<script>
  async function atualizarPrecos() {
    try {
      const simbolos = ['BTCUSDT', 'ETHUSDT', 'SOLUSDT', 'XRPUSDT'];
      
      // 1. Preço em USDT (Futures)
      const promisesFutures = simbolos.map(sym =>
        fetch(`https://fapi.binance.com/fapi/v1/ticker/price?symbol=${sym}`).then(res => res.json())
      );
      const pricesUSDT = await Promise.all(promisesFutures);

      // 2. Cotação USDT-BRL via Spot
      const spotUSDT = await fetch('https://api.binance.com/api/v3/ticker/price?symbol=USDTBRL');
      const spotUSDTdata = await spotUSDT.json();
      const usdtBRL = parseFloat(spotUSDTdata.price);

      // 3. Atualizar preços
      pricesUSDT.forEach(item => {
        const symbol = item.symbol.replace('USDT', '').toLowerCase(); // exemplo: BTCUSDT -> btc
        const precoUSDT = parseFloat(item.price);
        const precoBRL = (precoUSDT * usdtBRL).toLocaleString('pt-BR', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2,
        });

        // Atualiza HTML
        const elPrecoBRL = document.getElementById(`${symbol}Preco`);
        const elPrecoUSDT = document.getElementById(`${symbol}Usdt`);
        if (elPrecoBRL) elPrecoBRL.textContent = 'R$ ' + precoBRL;
        if (elPrecoUSDT) elPrecoUSDT.textContent = 'USDT: ' + precoUSDT.toFixed(2);
      });

      // 4. USDT fixo
      document.getElementById('usdtPreco').textContent = 'R$ ' + usdtBRL.toFixed(2).replace('.', ',');
      document.getElementById('usdtUsdt').textContent = 'USDT: 1.00';

    } catch (erro) {
      console.error('Erro ao buscar preços:', erro);
    }
  }

  // Inicia ao carregar + atualiza a cada 30s
  window.addEventListener('DOMContentLoaded', () => {
    atualizarPrecos();
    setInterval(atualizarPrecos, 5000);
  });
</script>



</body>
</html>
