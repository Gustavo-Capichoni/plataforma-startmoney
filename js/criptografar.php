<?php include 'session_check.php'; ?>
<?php
$novaSenha = '5757';
$hash = password_hash($novaSenha, PASSWORD_DEFAULT);
echo $hash;
?>
