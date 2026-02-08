<?php //carregar_historicoIA.php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
  echo json_encode([]);
  exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT * FROM historico_trades WHERE usuario_id = ? ORDER BY timestamp DESC LIMIT 100");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$historico = [];
while ($row = $result->fetch_assoc()) {
  $historico[] = $row;
}

echo json_encode($historico);
?>
