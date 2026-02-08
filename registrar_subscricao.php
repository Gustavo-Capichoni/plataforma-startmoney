<?php //registrar_subscricao.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'error' => 'Usuário não autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método inválido']);
    exit;
}

require 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$trader_id = $_POST['trader_id'] ?? null;
$valor_copiado = $_POST['valor_copiado'] ?? null;
$pnl_original = $_POST['pnl_original'] ?? null;

if (!$trader_id || !$valor_copiado || !$pnl_original) {
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$sql = "INSERT INTO subscricoes (usuario_id, trader_id, valor_copiado, pnl_original) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Erro na preparação da query: ' . $conn->error]);
    exit;
}

$stmt->bind_param("isdd", $usuario_id, $trader_id, $valor_copiado, $pnl_original);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
?>
