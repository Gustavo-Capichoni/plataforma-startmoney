<?php 
include 'session_check.php';
include 'header.php';
$usuarioId = $_SESSION['usuario_id'];
$nivelUsuario = $_SESSION['usuario_nivel'] ?? 'Traders Novatos';
$usuarioNome = $_SESSION['usuario_nome'] ?? 'Nome não definido';
$usuarioEmail = $_SESSION['usuario_email'] ?? 'Email não disponível';
$usuarioSaldo = $_SESSION['usuario_saldo'] ?? 0.00;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perfil | CryptoDash</title>
    
    <style>
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f0f0f0;
            margin: 0;
        }

        header.dom {
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            padding: 20px;
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 2px;
            text-shadow: 0 0 10px #00c6ff;
        }

        #container-perfil {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            max-width: 900px;
            margin: 50px auto;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #00eaff;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }

        .perfil-info, .saldo-info {
            background: #111;
            border: 1px solid #00c6ff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .perfil-info:hover, .saldo-info:hover {
            transform: scale(1.02);
        }

        .perfil-info div, .saldo-info div {
            margin: 10px 0;
            font-size: 1.2rem;
        }

        .perfil-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .perfil-actions button {
            background: #00c6ff;
            border: none;
            padding: 15px 30px;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 10px #00c6ff;
        }

        .perfil-actions button:hover {
            background: #0072ff;
            transform: translateY(-2px);
        }

        .perfil-actions .btn-sair {
            background: #ff4e50;
            box-shadow: 0 0 10px #ff4e50;
        }

        .perfil-actions .btn-sair:hover {
            background: #c0392b;
        }

        .nota-importante {
            text-align: center;
            margin-top: 30px;
            font-size: 1rem;
            color: #ccc;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            #container-perfil {
                padding: 20px;
            }

            h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<header class="dom">
    Painel do Usuário | CryptoDash
</header>

<div id="container-perfil">
    <h2>Visão Geral da Conta</h2>

    <div class="perfil-info">
        <div><strong>🆔 ID do Usuário:</strong> <?= htmlspecialchars($usuarioId) ?></div>
        <div><strong>📧 Email:</strong> <?= htmlspecialchars($usuarioEmail) ?></div>
        <div><strong>🚀 Nível Atual:</strong> <?= htmlspecialchars($nivelUsuario) ?></div>
        <div><strong>💰 Saldo Disponível:</strong> <?= number_format($usuarioSaldo, 8, '.', '') ?> <strong>USDT</strong></div>
    </div>

    <div class="saldo-info">
        <div><strong>🔒 Segurança:</strong> Seu saldo está protegido com criptografia AES-256</div>
        <div><strong>📊 Status da Conta:</strong> <?= $usuarioSaldo > 0 ? 'Ativa' : 'Aguardando Depósito' ?></div>
        <div><strong>🕒 Última Atualização:</strong> <?= date('d/m/Y H:i:s') ?></div>
    </div>

    <div class="perfil-actions">
        <button class="btn-sair" onclick="window.location.href='logout.php'">Sair</button>
    </div>

    <div class="nota-importante">
        💡 Dica: Mantenha seus dados sempre atualizados e verifique seu saldo regularmente.  
        <br>Use carteiras seguras e ative a autenticação em duas etapas para mais segurança.
    </div>
</div>

</body>
</html>
