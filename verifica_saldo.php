<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$valor_operacao = $_POST['valor_operacao'] ?? null;

if ($valor_operacao === null || !is_numeric($valor_operacao)) {
    http_response_code(400);
    echo json_encode(['error' => 'Valor da operação inválido']);
    exit;
}

$valor_operacao = floatval($valor_operacao);

$sql = "SELECT saldo FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $saldo = floatval($row['saldo']);
    if ($saldo >= $valor_operacao) {
        echo json_encode(['success' => true, 'saldo' => $saldo]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Saldo insuficiente']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Usuário não encontrado']);
}
?>
