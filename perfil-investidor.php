<?php
include 'session_check.php';
include 'header.php';
include 'conexao.php';

$nivelAtual = $_SESSION['usuario_nivel'] ?? 'Traders Novatos';
$ordemNiveis = [
    "Traders Novatos",
    "Traders Junior",
    "Traders Senior",
    "Traders Expert",
    "Traders Elite",
    "Traders Master"
];

$tarefasPorNivel = [
    "Traders Novatos" => ["Completar seu perfil", "Fazer primeiro investimento", "Ler guia básico"],
    "Traders Junior" => ["Realizar 3 operações", "Manter saldo por 7 dias", "Compartilhar no perfil"],
    "Traders Senior" => ["Investir acima de $100", "Manter ROI positivo", "Indicar 1 usuário"],
    "Traders Expert" => ["Ter ROI de 10%+", "10 operações no mês", "Saldo superior a $500"],
    "Traders Elite" => ["ROI de 20%", "Indicar 3 usuários", "Estar ativo por 30 dias"],
    "Traders Master" => ["ROI 30%+", "Manter 100% de presença", "Ser seguido por outros"]
];

function proximoNivelPermitido($nivelAtual, $ordemNiveis) {
    $indice = array_search($nivelAtual, $ordemNiveis);
    if ($indice === false || $indice + 1 >= count($ordemNiveis)) {
        return null;
    }
    return $ordemNiveis[$indice + 1];
}

$proximoNivel = proximoNivelPermitido($nivelAtual, $ordemNiveis);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nivel_solicitado'])) {
    $nivelSolicitado = $_POST['nivel_solicitado'];

    // Só permite solicitar upgrade para o próximo nível
    if ($nivelSolicitado !== $proximoNivel) {
        die("Você só pode solicitar upgrade para o próximo nível: $proximoNivel");
    }

    if ($nivelSolicitado === 'Traders Junior') {
        echo '<script>window.location.href = "primeiro-deposito.php";</script>';
        exit;
    } else {
        // Aqui você pode salvar a solicitação de upgrade,
        // validar as missões checkadas (caso envie por post),
        // ou redirecionar para uma página específica.
        // Por enquanto, só exibe uma mensagem e fecha modal.
        echo "<script>alert('Solicitação para subir ao nível $nivelSolicitado enviada!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Perfil do Investidor</title>
  <style>
    /* Seu CSS aqui (igual ao que enviou, para não repetir) */
    body {
      background-color: #0f0f0f;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
      margin: 0;
      padding: 0;
    }
    .main-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
    }
    h1 {
      color: #00ffcc;
      margin-bottom: 30px;
      font-size: 28px;
      text-align: center;
    }
    .nivel-atual {
      background: linear-gradient(135deg, #1e1e1e, #2a2a2a);
      padding: 20px 30px;
      border-radius: 12px;
      font-size: 18px;
      border: 1px solid #00ffcc;
      margin-bottom: 40px;
      width: 100%;
      max-width: 500px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,255,204,0.2);
    }
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 25px;
      max-width: 1100px;
      width: 100%;
    }
    .bloco-nivel {
      background: #181818;
      border: 1px solid #2a2a2a;
      border-radius: 12px;
      padding: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 0 6px rgba(0, 255, 204, 0.1);
    }
    .bloco-nivel:hover {
      border-color: #00ffcc;
      transform: translateY(-3px);
      box-shadow: 0 0 10px rgba(0, 255, 204, 0.3);
    }
    .bloco-nivel h3 {
      margin-bottom: 15px;
      font-size: 20px;
      color: #ffcc00;
      text-align: center;
      border-bottom: 1px solid #333;
      padding-bottom: 8px;
    }
    ul.tarefas {
      list-style: none;
      padding-left: 0;
      font-size: 14px;
    }
    ul.tarefas li {
      margin-bottom: 8px;
      padding-left: 18px;
      position: relative;
    }
    ul.tarefas li::before {
      content: "✔️";
      position: absolute;
      left: 0;
      color: #00ffcc;
    }
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.7);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-overlay.active {
      display: flex;
    }
    .modal-content {
      background: #1a1a1a;
      padding: 25px;
      border-radius: 12px;
      max-width: 480px;
      width: 90%;
      box-shadow: 0 0 15px rgba(0,255,204,0.5);
      position: relative;
      color: #fff;
    }
    .modal-content h2 {
      margin-top: 0;
      margin-bottom: 15px;
      color: #00ffcc;
      text-align: center;
    }
    .modal-content label {
      display: block;
      margin-bottom: 6px;
    }
    .modal-content input[type="text"],
    .modal-content input[type="checkbox"] {
      margin-right: 8px;
    }
    .modal-content input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      background-color: #333;
      color: #fff;
      border: 1px solid #00ffcc;
      border-radius: 8px;
    }
    .modal-content button {
      background-color: #00ffcc;
      border: none;
      border-radius: 8px;
      padding: 12px;
      width: 100%;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      color: #000;
    }
    .close-modal {
      position: absolute;
      top: 12px;
      right: 15px;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
      color: #ff4444;
    }
  </style>
</head>
<body>

<div class="main-content">
  <h1>Perfil do Investidor</h1>

  <div class="nivel-atual">
    Seu nível atual: <strong><?= htmlspecialchars($nivelAtual) ?></strong>
  </div>

  <div class="container">
    <?php foreach ($tarefasPorNivel as $nivel => $tarefas): ?>
      <?php if ($nivel === 'Traders Novatos'): ?>
        <div class="bloco-nivel" style="opacity:0.6; cursor:default;" title="Nível inicial, sem upgrade">
          <h3><?= $nivel ?></h3>
          <ul class="tarefas">
            <?php foreach ($tarefas as $tarefa): ?>
              <li><?= $tarefa ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php else: ?>
        <div class="bloco-nivel" onclick='abrirModal("<?= addslashes($nivel) ?>")'>
          <h3><?= $nivel ?></h3>
          <ul class="tarefas">
            <?php foreach ($tarefas as $tarefa): ?>
              <li><?= $tarefa ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>

<!-- Modal -->
<div id="modal" class="modal-overlay">
  <div class="modal-content">
    <span class="close-modal" onclick="fecharModal()">&times;</span>
    <h2>Preencha seus dados</h2>
    <form method="post">
      <input type="hidden" name="nivel_solicitado" id="nivelSolicitado">
      <div id="modalDesc" style="margin-bottom: 15px; font-size: 14px;"></div>
      <div id="tarefasCheckboxes"></div>
      <button type="submit">Confirmar</button>
    </form>
  </div>
</div>

<script>
const proximoNivel = "<?= $proximoNivel ?>";

const tarefasPorNivelJS = {
  "Traders Senior": [
    "Investir acima de $100",
    "Manter ROI positivo",
    "Indicar 1 usuário"
  ],
  "Traders Expert": [
    "Ter ROI de 10%+",
    "10 operações no mês",
    "Saldo superior a $500"
  ],
  "Traders Elite": [
    "ROI de 20%",
    "Indicar 3 usuários",
    "Estar ativo por 30 dias"
  ],
  "Traders Master": [
    "ROI 30%+",
    "Manter 100% de presença",
    "Ser seguido por outros"
  ]
};

function abrirModal(nivel) {
  if (nivel !== proximoNivel) {
    alert(`Você só pode solicitar upgrade para o próximo nível: ${proximoNivel}`);
    return;
  }

  document.getElementById('nivelSolicitado').value = nivel;

  if (nivel === "Traders Junior") {
    document.getElementById('modalDesc').textContent = "Por favor, preencha seus dados pessoais:";
    document.getElementById('tarefasCheckboxes').innerHTML = `
      <label for="pais">País:</label>
      <input type="text" name="pais" id="pais" required>

      <label for="nome_completo">Nome Completo:</label>
      <input type="text" name="nome_completo" id="nome_completo" required>

      <label for="cpf">CPF:</label>
      <input type="text" name="cpf" id="cpf" required>

      <label for="endereco">Endereço:</label>
      <input type="text" name="endereco" id="endereco" required>

      <label for="cidade">Cidade:</label>
      <input type="text" name="cidade" id="cidade" required>
    `;
  } else {
    document.getElementById('modalDesc').textContent = "Marque as missões que você completou:";
    const tarefas = tarefasPorNivelJS[nivel];
    let html = tarefas.map((tarefa, i) => `
      <label>
        <input type="checkbox" name="tarefas[]" value="${tarefa}" required>
        ${tarefa}
      </label>
    `).join('');
    document.getElementById('tarefasCheckboxes').innerHTML = html;
  }

  document.getElementById('modal').classList.add('active');
}

function fecharModal() {
  document.getElementById('modal').classList.remove('active');
}
</script>

</body>
</html>
