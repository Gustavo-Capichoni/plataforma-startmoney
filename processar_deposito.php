<?php
include 'session_check.php';
include 'header.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: deposito.php');
    exit;
}

$valor = floatval($_POST['valor_deposito'] ?? 0);
$metodo = $_POST['metodo'] ?? '';

if ($valor < 10 || $metodo !== 'cripto') {
    echo "<p>Depósito inválido. Valor mínimo 10 USDT ou método incorreto.</p>";
    exit;
}

$usuarioId = intval($_SESSION['usuario_id'] ?? 0);
$carteira = 'TBgZxyGC3uuimbAEqcxf12hFGXTBYoYxZL';
$prazoLimite = time() + 86400;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Depósito via Criptomoeda</title>
    <style>
        

        .qrcode-container {
            background: #1e1e1e;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 198, 255, 0.4);
            max-width: 440px;
            margin: 30px auto;
        }

        .qrcode {
            padding: 20px;
            background: #fff;
            display: inline-block;
            margin-bottom: 15px;
            border-radius: 15px;
        }

        .carteira, .valor-deposito {
            color: #00c6ff;
            margin: 15px 0;
            font-size: 1.1em;
            word-break: break-word;
        }

        .aviso-finalizacao {
            background: #ffcc00;
            color: #000;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }

        button {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 10px 20px;
            margin: 10px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #2ecc71;
        }

        .timer {
            color: #ff5555;
            margin-top: 10px;
            font-weight: bold;
        }

        #modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            align-items: center;
            justify-content: center;
        }

        #modalContent {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 15px;
            max-width: 400px;
            color: #fff;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,198,255,0.5);
        }

        #modal button {
            margin-top: 15px;
            background: #00c6ff;
        }
    </style>
</head>
<body>

<h2>Depósito via Criptomoeda</h2>

<div class="qrcode-container">
    <div class="aviso-finalizacao">
        ⚠️ Após realizar o envio do valor, clique no botão <strong>"Finalizar Depósito"</strong>.<br>
        Isso é necessário para que possamos processar e verificar seu pagamento.
    </div>

    <div id="qrcode" class="qrcode"></div>

    <div class="carteira"><strong>Carteira:</strong> <?= htmlspecialchars($carteira) ?></div>
    <div class="carteira">( Rede TRC20)</div>
    <div class="valor-deposito"><strong>Valor a Depositar:</strong> <?= number_format($valor, 2, '.', '') ?> USDT</div>

    <button onclick="copyCarteira()">📋 Copiar Endereço</button>

    <div class="timer" id="timer"></div>

    <button onclick="finalizarDeposito()">✅ Finalizar Depósito</button>
</div>

<div id="modal">
    <div id="modalContent">
        <p><strong>⏳ Prazo de Verificação: 24H</strong><br>
        Após a verificação do depósito, ele será creditado e seu nível atualizado.<br>
        Caso haja algum duvida voce pode entrar em contato com o suporte.</p>
        <button onclick="fecharModal()">Ok, Entendi</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: '<?= $carteira ?>',
        width: 200,
        height: 200,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    function copyCarteira() {
        navigator.clipboard.writeText('<?= $carteira ?>');
        alert('Endereço copiado para a área de transferência!');
    }

    function finalizarDeposito() {
        fetch('salvar_deposito.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'usuario_id=<?= $usuarioId ?>&valor=<?= number_format($valor, 2, '.', '') ?>'
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                document.getElementById('modal').style.display = 'flex';
            } else {
                alert('Erro ao registrar depósito.');
            }
        })
        .catch(() => {
            alert('Erro na conexão.');
        });
    }

    function fecharModal() {
        window.location.href = 'area-logada.php';
    }

    const prazoFinal = <?= $prazoLimite ?> * 1000;
    const timerElem = document.getElementById('timer');
    setInterval(() => {
        const agora = new Date().getTime();
        const distancia = prazoFinal - agora;
        if (distancia < 0) {
            timerElem.innerHTML = "⛔ Prazo expirado!";
        } else {
            const h = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((distancia % (1000 * 60)) / 1000);
            timerElem.innerHTML = `⏳ Prazo para pagamento: ${h}h ${m}m ${s}s`;
        }
    }, 1000);
</script>

</body>
</html>
