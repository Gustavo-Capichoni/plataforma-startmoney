<?php
include 'session_check.php';
include 'header.php';
require 'conexao.php';

date_default_timezone_set('America/Sao_Paulo');

$usuario_id = $_SESSION['usuario_id'];

// Processa o encerramento manual
if (isset($_POST['encerrar_id'])) {
    $encerrar_id = intval($_POST['encerrar_id']);
    $valor_final = isset($_POST['valor_final']) ? floatval(str_replace(',', '.', $_POST['valor_final'])) : null;
    $pnl_final = isset($_POST['pnl_final']) ? floatval(str_replace(',', '.', $_POST['pnl_final'])) : null;

    $sql_sub = "SELECT usuario_id, valor_copiado, pnl_original FROM subscricoes WHERE id = ?";
    $stmt_sub = $conn->prepare($sql_sub);
    $stmt_sub->bind_param("i", $encerrar_id);
    $stmt_sub->execute();
    $res_sub = $stmt_sub->get_result();
    $sub = $res_sub->fetch_assoc();

    if ($sub) {
        $usuarioIdSub = $sub['usuario_id'];

        if ($valor_final === null) {
            $valor_final = $sub['valor_copiado'];
        }
        if ($pnl_final === null) {
            $pnl_final = $sub['pnl_original'];
        }

        $update_sql = "UPDATE subscricoes SET encerrada = 1, valor_final = ?, pnl_final = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("dii", $valor_final, $pnl_final, $encerrar_id);
        $update_stmt->execute();

        if ($update_stmt->affected_rows > 0) {
            $update_saldo_sql = "UPDATE usuarios SET saldo = saldo + ? WHERE id = ?";
            $saldo_stmt = $conn->prepare($update_saldo_sql);
            $saldo_stmt->bind_param("di", $valor_final, $usuarioIdSub);
            $saldo_stmt->execute();

            if ($_SESSION['usuario_id'] == $usuarioIdSub) {
                $_SESSION['usuario_saldo'] += $valor_final;
            }

            echo '<script>alert("Subscrição encerrada com sucesso!"); window.location.href = "subscricoes.php";</script>';
            exit;
        } else {
            echo '<script>alert("Erro ao encerrar subscrição.");</script>';
        }
    } else {
        echo '<script>alert("Subscrição não encontrada.");</script>';
    }
}

$sql = "SELECT * FROM subscricoes WHERE usuario_id = ? ORDER BY data_subscricao DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$subscricoes = [];
while ($row = $result->fetch_assoc()) {
    $subscricoes[] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Minhas Subscrições</title>
  <link rel="stylesheet" href="css/subscricoes.css" />
</head>
<body>
<div class="content">
  <button onclick="window.history.back()" style="margin-left: 10px; color: #00fce7; background-color: #0f1422; font-size: 16px;">Voltar</button>
  <h1>Minhas Subscrições</h1>

  <?php if (empty($subscricoes)): ?>
    <p>Você ainda não subscreveu nenhum trader.</p>
  <?php else: ?>
    <table style="background: #0f1422; color: #00fce7; border-collapse: collapse; width: 100%;" border="1" cellpadding="10">
      <thead>
        <tr style="background: #02132e;">
          <th>ID da Operação</th>
          <th>Trader</th>
          <th>Valor Inicial</th>
          <th>Valor Atualizado</th>
          <th>PnL Original</th>
          <th>PnL Atualizado</th>
          <th>Data</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($subscricoes as $sub): ?>
        <?php
          if (!$sub['encerrada']) {
              $data_sub = new DateTime($sub['data_subscricao']);
              $agora = new DateTime();
              $intervalo = $agora->diff($data_sub);
              $horas_decorridas = $intervalo->days * 24 + $intervalo->h + $intervalo->i / 60;
              $valor_atualizado = $sub['valor_copiado'] * pow(1.02, $horas_decorridas);
              $pnl_atualizado = $sub['pnl_original'] * pow(1.02, $horas_decorridas);
          } else {
              $valor_atualizado = $sub['valor_final'] ?? $sub['valor_copiado'];
              $pnl_atualizado = $sub['pnl_final'] ?? $sub['pnl_original'];
          }
        ?>
        <tr id="sub-<?= $sub['id'] ?>" <?= $sub['encerrada'] ? 'style="display:none;"' : '' ?>>
          <td><?= $sub['id'] ?></td>
          <td>#<?= htmlspecialchars($sub['trader_id']) ?></td>
          <td><?= number_format($sub['valor_copiado'], 2, ',', '.') ?></td>
          <td><strong id="valor-atualizado-<?= $sub['id'] ?>"><?= number_format($valor_atualizado, 2, ',', '.') ?></strong></td>
          <td><?= number_format($sub['pnl_original'], 2, ',', '.') ?></td>
          <td><strong id="pnl-atualizado-<?= $sub['id'] ?>"><?= number_format($pnl_atualizado, 2, ',', '.') ?></strong></td>
          <td><?= date('d/m/Y H:i', strtotime($sub['data_subscricao'])) ?></td>
          <td>
            <form method="POST" class="form-encerrar" data-id="<?= $sub['id'] ?>">
              <input type="hidden" name="encerrar_id" value="<?= $sub['id'] ?>" />
              <input type="hidden" name="valor_final" id="input-valor-final-<?= $sub['id'] ?>" value="<?= number_format($valor_atualizado, 2, '.', '') ?>" />
              <input type="hidden" name="pnl_final" id="input-pnl-final-<?= $sub['id'] ?>" value="<?= number_format($pnl_atualizado, 2, '.', '') ?>" />
              <button type="submit" class="btn-encerrar" style="background-color: #ff3333; border: none; color: white; padding: 6px 12px; border-radius: 6px;">Encerrar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <div class="historico" id="historico">
    <h2>Histórico de Subscrições Encerradas</h2>
    <table>
      <thead>
        <tr style="background: #02132e;">
          <th>ID da Operação</th>
          <th>Trader</th>
          <th>Valor Inicial</th>
          <th>Valor Final</th>
          <th>PnL Original</th>
          <th>PnL Final</th>
          <th>Data</th>
        </tr>
      </thead>
      <tbody id="historico-tabela">
        <?php foreach ($subscricoes as $sub): ?>
          <?php if ($sub['encerrada'] == 1): ?>
            <tr>
              <td><?= $sub['id'] ?></td>
              <td>#<?= htmlspecialchars($sub['trader_id']) ?></td>
              <td><?= number_format($sub['valor_copiado'], 2, ',', '.') ?></td>
              <td><strong><?= number_format($sub['valor_final'] ?? $sub['valor_copiado'], 2, ',', '.') ?></strong></td>
              <td><?= number_format($sub['pnl_original'], 2, ',', '.') ?></td>
              <td><strong><?= number_format($sub['pnl_final'] ?? $sub['pnl_original'], 2, ',', '.') ?></strong></td>
              <td><?= date('d/m/Y H:i', strtotime($sub['data_subscricao'])) ?></td>
            </tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  document.querySelectorAll('.form-encerrar').forEach(form => {
    form.addEventListener('submit', function () {
      const id = this.dataset.id;
      const valor = document.getElementById('valor-atualizado-' + id).textContent.replace(',', '.');
      const pnl = document.getElementById('pnl-atualizado-' + id).textContent.replace(',', '.');
      document.getElementById('input-valor-final-' + id).value = valor;
      document.getElementById('input-pnl-final-' + id).value = pnl;
    });
  });

  function iniciarCrescimentoAoVivo(subId) {
    const valorSpan = document.getElementById('valor-atualizado-' + subId);
    const pnlSpan = document.getElementById('pnl-atualizado-' + subId);
    const inputValor = document.getElementById('input-valor-final-' + subId);
    const inputPnl = document.getElementById('input-pnl-final-' + subId);

    let valor = parseFloat(valorSpan.textContent.replace(',', '.'));
    let pnl = parseFloat(pnlSpan.textContent.replace(',', '.'));

    setInterval(() => {
      valor *= 1.02;
      pnl *= 1.02;

      valorSpan.textContent = valor.toFixed(2).replace('.', ',');
      pnlSpan.textContent = pnl.toFixed(2).replace('.', ',');

      inputValor.value = valor.toFixed(2);
      inputPnl.value = pnl.toFixed(2);
    }, 60 * 60 * 1000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    <?php foreach ($subscricoes as $sub): ?>
      <?php if ($sub['encerrada'] == 0): ?>
        iniciarCrescimentoAoVivo(<?= $sub['id'] ?>);
      <?php endif; ?>
    <?php endforeach; ?>
  });
</script>
</body>
</html>
