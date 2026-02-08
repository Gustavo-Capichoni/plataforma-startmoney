<?php
session_start();

include 'session_check.php';
include 'conexao.php';  // inclui conexão com banco
include 'header.php';
$mensagemEnviada = false;
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (!$nome || !$email || !$assunto || !$mensagem) {
        $erro = "Por favor, preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Por favor, insira um e-mail válido.";
    } else {
        // Inserir no banco
        $usuarioId = intval($_SESSION['usuario_id'] ?? 0);

        $stmt = $conn->prepare("INSERT INTO suporte (usuario_id, nome, email, assunto, mensagem, data_envio) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $usuarioId, $nome, $email, $assunto, $mensagem);

        if ($stmt->execute()) {
            $mensagemEnviada = true;
        } else {
            $erro = "Erro ao enviar mensagem. Tente novamente mais tarde.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Suporte | CryptoDash</title>
<style>
  body {
    background-color: #121212;
    color: #eee;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
  }
  .container {
    max-width: 600px;
    margin: 40px auto;
    background: #1e1e1e;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,198,255,0.3);
  }
  h1 {
    text-align: center;
    color: #00c6ff;
    margin-bottom: 30px;
  }
  form label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
  }
  form input[type="text"],
  form input[type="email"],
  form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    background: #333;
    border: none;
    border-radius: 8px;
    color: #eee;
    font-size: 1rem;
    resize: vertical;
  }
  form textarea {
    min-height: 120px;
  }
  form button {
    background: #00c6ff;
    border: none;
    padding: 15px 20px;
    color: #000;
    font-weight: bold;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
    width: 100%;
  }
  form button:hover {
    background: #0099cc;
  }
  .success-message {
    background: #27ae60;
    color: white;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 20px;
    font-weight: bold;
  }
  .error-message {
    background: #e74c3c;
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: bold;
  }
</style>
</head>
<body>

<div class="container">
  <h1>Central de Suporte</h1>

  <?php if ($mensagemEnviada): ?>
    <div class="success-message">
      Sua mensagem foi enviada com sucesso! Nossa equipe entrará em contato em até 48 horas. Por favor, verifique sua caixa de entrada e também a pasta de spam.
    </div>
  <?php else: ?>
    <?php if ($erro): ?>
      <div class="error-message"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="suporte.php">
      <label for="nome">Nome Completo</label>
      <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

      <label for="assunto">Assunto</label>
      <input type="text" id="assunto" name="assunto" required value="<?= htmlspecialchars($_POST['assunto'] ?? '') ?>">

      <label for="mensagem">Mensagem</label>
      <textarea id="mensagem" name="mensagem" required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>

      <button type="submit">Enviar Mensagem</button>
    </form>
  <?php endif; ?>
</div>

</body>
</html>
