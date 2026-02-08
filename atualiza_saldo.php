<?php //atualiza_saldo.php
include 'conexao.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// 1. Modo incremento
if (isset($_POST['incremento']) && is_numeric($_POST['incremento'])) {
    $incremento = floatval($_POST['incremento']);

    // Atualiza saldo no banco somando o incremento
    $sql = "UPDATE usuarios SET saldo = saldo + ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("di", $incremento, $usuario_id);

    if ($stmt->execute()) {
        // Busca novo saldo atualizado
        $result = $conn->prepare("SELECT saldo FROM usuarios WHERE id = ?");
        $result->bind_param("i", $usuario_id);
        $result->execute();
        $res = $result->get_result();

        if ($row = $res->fetch_assoc()) {
            $novoSaldo = floatval($row['saldo']);
            $_SESSION['usuario_saldo'] = $novoSaldo;
            echo json_encode(['success' => true, 'saldo' => $novoSaldo]);
            exit;
        }
    }

    http_response_code(500);
    echo json_encode(['error' => 'Erro ao atualizar saldo com incremento']);
    exit;
}

// 2. Modo absoluto
if (isset($_POST['saldo']) && is_numeric($_POST['saldo'])) {
    $novoSaldo = floatval($_POST['saldo']);

    $sql = "UPDATE usuarios SET saldo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("di", $novoSaldo, $usuario_id);

    if ($stmt->execute()) {
        $_SESSION['usuario_saldo'] = $novoSaldo;
        echo json_encode(['success' => true, 'saldo' => $novoSaldo]);
        exit;
    }

    http_response_code(500);
    echo json_encode(['error' => 'Falha ao definir saldo']);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Parâmetros ausentes ou inválidos']);
?>
