<?php // salvar_historicoIA.php
session_start();
include 'conexao.php'; // sua conexão com o banco

if (!isset($_SESSION['usuario_id'])) {
  echo json_encode(['success' => false, 'error' => 'Usuário não autenticado']);
  exit;
}

$usuario_id = $_SESSION['usuario_id'];
$trader_id = $_POST['trader_id'] ?? '';
$direcao = $_POST['direcao'] ?? '';
$preco_entrada = $_POST['preco_entrada'] ?? 0;
$valor_investido = $_POST['valor_investido'] ?? 0;
$preco_saida = $_POST['preco_saida'] ?? 0;
$resultado = $_POST['resultado'] ?? 0;
$percentual = $_POST['percentual'] ?? 0;

$stmt = $conn->prepare("INSERT INTO historico_trades 
  (usuario_id, trader_id, direcao, preco_entrada, valor_investido, preco_saida, resultado, percentual_variacao) 
  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssdddd", $usuario_id, $trader_id, $direcao, $preco_entrada, $valor_investido, $preco_saida, $resultado, $percentual);

if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'error' => $stmt->error]);
}
?>
