<?php
include 'session_check.php';
include 'header.php';
include 'conexao.php';
$usuarioId = intval($_SESSION['usuario_id'] ?? 0);

$sql = "SELECT id, valor, metodo, carteira, data_solicitacao, status FROM saques WHERE usuario_id = ? ORDER BY data_solicitacao DESC";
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
    <title>Status dos Saques</title>
    <style>
        body { background: #111; color: #eee; font-family: Arial, sans-serif; }
        h2 { color: #00c6ff; text-align: center; margin-top: 20px; }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; background: #222; }
        th, td { padding: 10px; border: 1px solid #444; text-align: center; }
        th { background: #00c6ff; color: #111; }
        tr:nth-child(even) { background: #1a1a1a; }
        a { color: #00c6ff; text-decoration: none; display: inline-block; margin: 20px; }
    </style>
</head>
<body>

<h2>Meus Saques</h2>

<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Valor (USDT)</th>
                <th>Método</th>
                <th>Carteira</th>
                <th>Data Solicitação</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($saque = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($saque['id']) ?></td>
                <td><?= number_format($saque['valor'], 2, '.', '') ?></td>
                <td><?= htmlspecialchars(ucfirst($saque['metodo'])) ?></td>
                <td><?= htmlspecialchars($saque['carteira']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($saque['data_solicitacao'])) ?></td>
                <td><?= htmlspecialchars(ucfirst($saque['status'])) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="text-align: center;">Nenhum saque registrado.</p>
<?php endif; ?>

<a href="area-logada.php">Voltar para Área Logada</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
