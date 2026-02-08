<?php 
include 'session_check.php';
include 'conexao.php'; // Conexão com o banco de dados
include 'header.php';
// Recupera dados do usuário
$usuarioId = $_SESSION['usuario_id'];
$usuarioSaldo = 0.00;
$usuarioNivel = '';

$stmt = $conn->prepare("SELECT saldo, nivel FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuarioId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $usuarioSaldo = $row['saldo'];
    $usuarioNivel = $row['nivel'];
}

// Atualiza na sessão se desejar
$_SESSION['usuario_saldo'] = $usuarioSaldo;
$_SESSION['usuario_nivel'] = $usuarioNivel;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Saque | CryptoDash</title>
    <style>
        body {
            background-color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        header.dom {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.8rem;
            text-transform: uppercase;
        }

        #container-saque {
            padding: 30px;
            background-color: #333;
            border-radius: 10px;
            max-width: 900px;
            margin: 20px auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: #00c6ff;
        }

        .saque-secao {
            margin-bottom: 30px;
        }

        .saque-secao h3 {
            color: #00c6ff;
            font-size: 1.5rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .saldo-info {
            font-size: 1.1rem;
            color: #ccc;
            padding: 10px;
            background-color: #444;
            border-radius: 8px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        input[type="number"],
        input[type="text"],
        select {
            padding: 10px;
            font-size: 1rem;
            border: none;
            border-radius: 6px;
            background-color: #444;
            color: #fff;
        }

        input:focus, select:focus {
            outline: none;
            border: 2px solid #00c6ff;
        }

        label {
            color: #ccc;
            font-size: 1.1rem;
        }

        .btn-saque1 {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            background-color: #e74c3c;
            color: white;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-saque1:hover {
            background-color: #c0392b;
        }

        @media (max-width: 768px) {
            #container-saque {
                padding: 20px;
            }

            h2 {
                font-size: 1.8rem;
            }

            .saque-secao h3 {
                font-size: 1.3rem;
            }

            .saldo-info {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<header class="dom">
    <div id="titulo-par">Solicitação de Saque</div>
</header>

<div id="container-saque">
    <h2>Solicitar Saque</h2>

    <div class="saque-secao saldo">
        <h3>Saldo Atual</h3>
        <div class="saldo-info">
            <div><strong>Saldo Disponível:</strong> <?= number_format($usuarioSaldo, 8, '.', '') ?> USDT</div>
        </div>
    </div>

    <div class="saque-secao">
        <h3>Solicite o seu Saque</h3>
        <form id="formSaque" method="POST" action="processar_saque.php">
            <!-- Nível do usuário para validação JS -->
            <input type="hidden" id="nivel-usuario" value="<?= htmlspecialchars($usuarioNivel) ?>">

            <label for="valor-saque">Valor a Sacar (mínimo 10 USDT)</label>
            <input type="number" 
                   id="valor-saque" 
                   name="valor_saque" 
                   placeholder="Valor a Sacar" 
                   min="10" 
                   step="0.01" 
                   required 
                   data-saldo="<?= htmlspecialchars($usuarioSaldo, ENT_QUOTES) ?>" />

            <label for="metodo-saque">Método de Saque</label>
            <select id="metodo-saque" name="metodo_saque" required onchange="toggleCarteiraInput(this.value)">
                <option value="">Selecione</option>
                <option value="cripto">Criptomoeda (USDT)</option>
            </select>

            <div id="carteira-cripto-container" style="display: none;">
                <label for="carteira-cripto">Insira Sua Carteira USDT (Rede TRC20)</label>
                <input type="text" id="carteira-cripto" name="carteira_cripto" placeholder="Ex: TBgZxyGC3uuimbAEqcxf12hFGXTBYoYxZL" />
            </div>

            <button type="submit" class="btn-saque1">Solicitar Saque</button>
            <button type="button" class="btn-saque1" onclick="window.location.href='status_saques.php'">Status de Saque</button>
        </form>
    </div>

    <div class="saque-secao informacoes">
        <h3>Informações sobre o Saque</h3>
        <p>O valor mínimo para saque é 10 USDT. Sua solicitação será processada em até 24 horas, dependendo do volume de transações.</p>
    </div>
</div>

<script>
function toggleCarteiraInput(valorMetodo) {
    const carteiraInput = document.getElementById('carteira-cripto-container');
    const carteiraCampo = document.getElementById('carteira-cripto');
    if (valorMetodo === 'cripto') {
        carteiraInput.style.display = 'block';
        carteiraCampo.required = true;
    } else {
        carteiraInput.style.display = 'none';
        carteiraCampo.required = false;
    }
}

document.getElementById('formSaque').addEventListener('submit', function(event) {
    const inputValor = document.getElementById('valor-saque');
    const saldo = parseFloat(inputValor.getAttribute('data-saldo'));
    const valorSaque = parseFloat(inputValor.value);
    const nivelUsuario = document.getElementById('nivel-usuario').value.trim().toLowerCase();

    if (valorSaque > saldo) {
        alert(`O valor do saque não pode ser maior que o saldo disponível (${saldo.toFixed(8)} USDT).`);
        inputValor.focus();
        event.preventDefault();
        return;
    }

    const niveisPermitidos = ['traders junior', 'trader pro', 'administrador'];
    if (!niveisPermitidos.includes(nivelUsuario)) {
        alert('Somente membros com nível Traders Junior ou superior podem realizar saques.');
        event.preventDefault();
        return;
    }
});
</script>

</body>
</html>
