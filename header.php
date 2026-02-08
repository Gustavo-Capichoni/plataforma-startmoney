<?php 
//header.php
include 'session_check.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'conexao.php'; // Inclua sua conexão com o banco aqui

$nivelUsuario = 'Traders Novatos'; // valor padrão

if (isset($_SESSION['usuario_id'])) {
    $usuarioId = $_SESSION['usuario_id'];

    $sql = "SELECT nivel FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuarioId);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        $nivelUsuario = $usuario['nivel'];
        // Atualiza também na sessão, para manter sincronizado (opcional)
        $_SESSION['usuario_nivel'] = $nivelUsuario;
    }

    $stmt->close();
}
?>

<link rel="stylesheet" href="css/header1.css">

<header>
  <a style="color: #00fce7;font-size: 18; text-decoration: none;" href="area-logada.php">
  <img style=" width: 70px; height: 70px;position: absolute;margin-left: -50px;margin-top: -20px;" src="imagens/imagem2.png" >
  <div class="logo">  CryptoDash</div></a>

  <nav class="header-nav">
    <div class="user-id">
      ID: 0xxx <span><?= htmlspecialchars($_SESSION['usuario_id'] ?? '--') ?></span>
    </div>
    <div class="user-saldo">
      Saldo: <span  id="saldoUsuario"><?= htmlspecialchars($_SESSION['usuario_saldo'] ?? '0.00000000') ?> USDT💼</span>
    </div>

    <div id="menuIcon" class="menu-icon" aria-label="Menu" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>
</header>

<!-- Modal do Menu -->
<div id="menuModal" class="menu-modal">
  <ul>
    <a href="perfil-investidor.php" class="vip-badge" aria-label="Nível VIP do usuário">
      > <?= htmlspecialchars($nivelUsuario) ?>
    </a>

    <button class="btn-saque" onclick="window.location.href='deposito.php'">Deposito</button>
    <button class="btn-saque" onclick="window.location.href='saque.php'">Saque</button>
    <li><a href="area-logada.php">🏠 Área Logada</a></li>
    <li><a href="perfil.php">👤 Perfil</a></li>
    <li><a href="visualizar_historicoIA.php">📊 Histórico</a></li>
    <li><a href="suporte.php">📞 Suporte</a></li>
    <li><a href="sobre_nos.php">Sobre nos</a></li>
    <li><a href="#" onclick="sairComDevolucao()">🚪 Sair</a></li>
  </ul>
</div>

<script>
  const nivelUsuario = "<?= addslashes($nivelUsuario) ?>";
</script>


<script>
  function toggleMenu() {
    const modal = document.getElementById('menuModal');
    modal.classList.toggle('active');
  }

  function sairComDevolucao() {
    const saldoSpan = document.getElementById('saldoUsuario');
    const valorInvestidoTemp = localStorage.getItem('valorInvestidoTemp');

    if (saldoSpan && valorInvestidoTemp) {
      const saldoAtual = parseFloat(saldoSpan.textContent.replace(/[^\d.,]/g, '').replace(',', '.'));
      const valorDevolver = parseFloat(valorInvestidoTemp);
      const novoSaldo = saldoAtual + valorDevolver;

      saldoSpan.textContent = `${novoSaldo.toFixed(8)} USDT💼`;

      fetch('atualiza_saldo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `saldo=${encodeURIComponent(novoSaldo)}`
      }).finally(() => {
        localStorage.removeItem('valorInvestidoTemp');
        window.location.href = 'logout.php';
      });
    } else {
      window.location.href = 'logout.php';
    }
  }

  // Fecha modal ao clicar fora
  window.addEventListener('click', function(e) {
    const modal = document.getElementById('menuModal');
    const menuBtn = document.getElementById('menuIcon');
    if (!modal.contains(e.target) && !menuBtn.contains(e.target)) {
      modal.classList.remove('active');
    }
  });
</script>
