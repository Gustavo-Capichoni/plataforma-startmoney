<?php
include 'conexao.php';
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Buscar usuário (agora incluindo o campo 'nivel')
$sql = "SELECT id, senha, saldo, nivel FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($usuario = $result->fetch_assoc()) {
  if (password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_saldo'] = $usuario['saldo'];
    $_SESSION['usuario_nivel'] = $usuario['nivel']; // <-- importante

    header("Location: area-logada.php");
    exit;
  } else {
    header("Location: index.php?erro=senha");
    exit;
  }
} else {
  header("Location: index.php?erro=usuario");
  exit;
}
?>
