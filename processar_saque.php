<?php //processar_saque.php
include 'session_check.php';
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: saque.php');
    exit;
}

$usuarioId = intval($_SESSION['usuario_id'] ?? 0);
$valor = floatval($_POST['valor_saque'] ?? 0);
$metodo = $_POST['metodo_saque'] ?? '';
$carteira = trim($_POST['carteira_cripto'] ?? '');

if ($usuarioId <= 0 || $valor < 10 || empty($metodo)) {
    $erro = "Dados inválidos. Por favor, tente novamente.";
}

// Validação do nível do usuário
if (empty($erro)) {
    $stmtNivel = $conn->prepare("SELECT nivel FROM usuarios WHERE id = ?");
    $stmtNivel->bind_param("i", $usuarioId);
    $stmtNivel->execute();
    $resultNivel = $stmtNivel->get_result();
    $usuarioNivel = '';

    if ($rowNivel = $resultNivel->fetch_assoc()) {
        $usuarioNivel = strtolower(trim($rowNivel['nivel']));
    }
    $stmtNivel->close();

    // Lista de níveis permitidos (em minúsculas)
    $niveisPermitidos = ['traders junior', 'trader pro', 'administrador'];

    if (!in_array($usuarioNivel, $niveisPermitidos)) {
        $erro = "Somente membros com nível Traders Junior ou superior podem realizar saques.";
    }
}

// Validação adicional se for cripto
if (empty($erro) && $metodo === 'cripto' && empty($carteira)) {
    $erro = "Informe sua carteira USDT para o saque.";
}

if (empty($erro)) {
    $stmt = $conn->prepare("INSERT INTO saques (usuario_id, valor, metodo, carteira, data_solicitacao, status) VALUES (?, ?, ?, ?, NOW(), 'pendente')");
    $stmt->bind_param("idss", $usuarioId, $valor, $metodo, $carteira);
    $sucesso = $stmt->execute();
    $stmt->close();
} else {
    $sucesso = false;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Confirmação de Saque</title>
 <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');
    body {
      background: #121212;
      color: #e0e0e0;
      font-family: 'Montserrat', sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .container {
      background: #1f1f1f;
      padding: 30px 40px;
      border-radius: 12px;
      max-width: 450px;
      width: 100%;
      box-shadow: 0 0 15px rgba(0, 255, 204, 0.3);
      text-align: center;
    }
    h1 {
      color: #00ffcc;
      margin-bottom: 25px;
      font-weight: 700;
      font-size: 1.8rem;
    }
    p {
      font-size: 1.1rem;
      margin-bottom: 20px;
      line-height: 1.4;
    }
    .success {
      color: #00cc66;
    }
    .error {
      color: #ff5555;
      font-weight: 600;
    }
    a.button {
      display: inline-block;
      padding: 12px 30px;
      background-color: #00ffcc;
      color: #121212;
      font-weight: 700;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
      box-shadow: 0 4px 10px rgba(0, 255, 204, 0.4);
    }
    a.button:hover {
      background-color: #00ccaa;
    }
  </style>
</head>
<body>

<div class="container">
  <?php if ($sucesso): ?>
    <h1>Solicitação Registrada!</h1>
    <p class="success">Sua solicitação de saque no valor de <strong>R$ <?= number_format($valor, 2, ',', '.') ?></strong> foi registrada com sucesso.</p>
    <p>O prazo de processamento é de até 24 horas. Fique atento ao seu e-mail para atualizações.</p>
    <a href="area-logada.php" class="button" aria-label="Voltar para a Área Logada">Voltar para a Área Logada</a>

  <?php else: ?>
    <h1>Ops! Algo deu errado</h1>
    <p class="error"><?= htmlspecialchars($erro ?? "Erro ao registrar saque. Tente novamente.") ?></p>
    <a href="saque.php" class="button" aria-label="Voltar para a página de saque">Voltar para Saque</a>
  <?php endif; ?>
</div>

</body>
</html>
