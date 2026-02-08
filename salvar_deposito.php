<?php
include 'session_check.php';
include 'conexao.php';

$usuarioId = intval($_POST['usuario_id'] ?? 0);
$valor = floatval($_POST['valor'] ?? 0);

if ($usuarioId <= 0 || $valor < 10) {
    echo json_encode(['success' => false, 'error' => 'Dados inválidos']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO depositos (usuario_id, valor, data_deposito, status) VALUES (?, ?, NOW(), 'pendente')");
$stmt->bind_param("id", $usuarioId, $valor);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Erro ao salvar no banco']);
}
$stmt->close();
$conn->close();
