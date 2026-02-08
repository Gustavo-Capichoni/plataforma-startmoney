<?php
include 'session_check.php';
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subscricao_id = isset($_POST['subscricao_id']) ? intval($_POST['subscricao_id']) : 0;
    $valor_atualizado = isset($_POST['valor_atualizado']) ? floatval(str_replace(',', '.', $_POST['valor_atualizado'])) : null;
    $pnl_atualizado = isset($_POST['pnl_atualizado']) ? floatval(str_replace(',', '.', $_POST['pnl_atualizado'])) : null;

    if ($subscricao_id > 0 && $valor_atualizado !== null && $pnl_atualizado !== null) {
        $sql = "UPDATE subscricoes SET valor_final = ?, pnl_final = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ddi", $valor_atualizado, $pnl_atualizado, $subscricao_id);
        if ($stmt->execute()) {
            echo "Atualizado com sucesso";
        } else {
            echo "Erro ao atualizar";
        }
    } else {
        echo "Dados incompletos";
    }
} else {
    echo "Método inválido";
}
