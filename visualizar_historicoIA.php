<?php include 'session_check.php'; ?>
<?php 
include 'conexao.php';
if (!isset($_SESSION['usuario_id'])) {
  echo "Você precisa estar logado.";
  exit;
}
$usuario_id = $_SESSION['usuario_id'];
$query = "SELECT * FROM historico_trades WHERE usuario_id = ? ORDER BY data_hora DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Histórico de IA</title>
  <style>
    body {
      background: #0e0e0e;
      color: #eee;
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #0ff;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #1a1a1a;
      margin-top: 30px;
    }
    th, td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #444;
    }
    th {
      background: #111;
      color: #00f7ff;
    }
    .positivo {
      color: #00ff88;
    }
    .negativo {
      color: #ff5555;
    }
  </style>
</head>
<body>

<h2>Histórico de Trades com IA</h2>

<table>
  <thead>
    <tr>
      <th>Data/Hora</th>
      <th>Direção</th>
      <th>Entrada</th>
      <th>Investido</th>
      <th>Saída</th>
      <th>Resultado</th>
    </tr>
  </thead>
  <button style="margin-left: 80%;" onclick="window.history.back()">Voltar</button>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
      <?php
        $dataStr = $row['data_hora'] ?? '';
$data = !empty($dataStr) ? date('d/m/Y H:i:s', strtotime($dataStr)) : 'Data inválida';

        $cor = $row['resultado'] >= 0 ? 'positivo' : 'negativo';
        $seta = $row['direcao'] === 'UP' ? '↑' : '↓';
      ?>
      <tr>
        <td><?= $data ?></td>
        <td><?= $seta ?></td>
        <td><?= number_format($row['preco_entrada'], 2, ',', '.') ?></td>
        <td><?= number_format($row['valor_investido'], 2, ',', '.') ?></td>
        <td><?= number_format($row['preco_saida'], 2, ',', '.') ?></td>
        <td class="<?= $cor ?>"><?= number_format($row['resultado'], 8, ',', '.') ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>
