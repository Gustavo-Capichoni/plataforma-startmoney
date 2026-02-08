<?php //cadastrar.php
session_start();
include 'conexao.php';

// Captura e limpa os dados
$email     = trim($_POST['email'] ?? '');
$telefone  = trim($_POST['telefone'] ?? '');
$senha     = $_POST['senha'] ?? '';
$confirmar = $_POST['senha_confirmar'] ?? '';

// Verifica se as senhas coincidem
if ($senha !== $confirmar) {
  header('Location: index.php?erro=senhas');
  exit;
}

// Valida telefone (apenas números, entre 8 e 15 dígitos)
if (!preg_match('/^\d{8,15}$/', $telefone)) {
  header('Location: index.php?erro=telefone');
  exit;
}

// Verifica se o email ou telefone já estão cadastrados
$stmt = $conn->prepare("SELECT email, telefone FROM usuarios WHERE email = ? OR telefone = ?");
$stmt->bind_param("ss", $email, $telefone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  header("Location: index.php?erro=usuario_cadastrado");
  exit;
}

// Criptografa a senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Valor de bônus inicial
$bonus_inicial = 10.00000000;

// Insere no banco com saldo inicial de 10.000 USDT
$stmt = $conn->prepare("INSERT INTO usuarios (email, telefone, senha, saldo, data_cadastro) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("sssd", $email, $telefone, $senha_hash, $bonus_inicial);

if ($stmt->execute()) {
  // Login automático após cadastro
  $_SESSION['usuario_id']     = $stmt->insert_id;
  $_SESSION['usuario_email']  = $email;
  $_SESSION['usuario_saldo']  = number_format($bonus_inicial, 8, '.', '');

  // Redireciona para index.php para exibir boas-vindas e bônus
  header('Location: index.php?sucesso=boasvindas');
  exit;
} else {
  header('Location: index.php?erro=servidor');
  exit;
}
?>
