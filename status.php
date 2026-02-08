<?php

include 'session_check.php';
include 'conexao.php';

$usuarioId = intval($_SESSION['usuario_id'] ?? 0);
if ($usuarioId <= 0) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT id, valor, data_deposito, status FROM depositos WHERE usuario_id = ? ORDER BY data_deposito DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuarioId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status dos Depósitos</title>
    <style>
        body { background: #0f0f0f; color: #f0f0f0; font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #00c6ff; padding: 10px; text-align: center; }
        th { background: #00c6ff; color: #000; }
        tr:nth-child(even) { background: #1e1e1e; }
        h2 { color: #00c6ff; }
    </style>
</head>
<body>

<h2>Seus Depósitos</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Valor (USDT)</th>
        <th>Data</th>
        <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td>#<?= htmlspecialchars($row['id']) ?></td>
        <td><?= number_format($row['valor'], 2, '.', '') ?></td>
        <td><?= date('d/m/Y H:i', strtotime($row['data_deposito'])) ?></td>
        <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
    </tr>
    <?php } ?>
</table>

<?php if ($result->num_rows === 0) { ?>
    <p>Você ainda não possui depósitos registrados.</p>
<?php } ?>
<a style="color: #00c6ff; text-decoration: none; display: inline-block; margin: 20px; " href="area-logada.php">Voltar para Área Logada</a>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
