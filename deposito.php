<?php 
include 'session_check.php'; // Verifica se o usuário está logado
include 'header.php';
// Recupera o saldo do usuário
$usuarioId = $_SESSION['usuario_id'];
$usuarioSaldo = $_SESSION['usuario_saldo'] ?? 0.00; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Depósito | CryptoDash</title>
<style>

/* Global */
body {
    background-color: #1a1a1a;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #f0f0f0;
    margin: 0;
    padding: 0;
}

#container-deposito {
    padding: 30px;
    margin: 20px;
    background-color: #333;
    border-radius: 10px;
    max-width: 900px;
    margin: 0 auto;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 2rem;
    color: #00c6ff;
}

.deposito-secao {
    margin-bottom: 30px;
}

.deposito-secao h3 {
    color: #00c6ff;
    font-size: 1.5rem;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: bold;
}

/* Informações de saldo */
.saldo-info {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #ccc;
    padding: 10px;
    background-color: #444;
    border-radius: 8px;
}

.saldo-info div {
    margin: 5px 0;
}

/* Formulário de depósito */
form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

input[type="number"] {
    padding: 10px;
    font-size: 1rem;
    border: none;
    border-radius: 6px;
    background-color: #444;
    color: #fff;
}

input[type="number"]:focus {
    outline: none;
    border: 2px solid #00c6ff;
}

.metodos-pagamento {
    background-color: #444;
    padding: 15px;
    border-radius: 8px;
    color: #ccc;
    font-size: 1rem;
}

.metodos-pagamento label {
    display: block;
    margin-bottom: 10px;
}

/* Botão de depósito */
.btn-deposito {
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    background-color: #27ae60;
    color: white;
    font-weight: bold;
    transition: all 0.3s ease;
}

.btn-deposito:hover {
    background-color: #2ecc71;
}

/* Informações adicionais */
.deposito-secao.informacoes p {
    font-size: 1rem;
    color: #ccc;
    line-height: 1.6;
}

/* Responsividade */
@media (max-width: 768px) {
    #container-deposito {
        padding: 20px;
    }

    h2 {
        font-size: 1.8rem;
    }

    .deposito-secao h3 {
        font-size: 1.3rem;
    }

    .saldo-info {
        font-size: 1rem;
    }
}

    </style>
</head>
<body>

<!-- Conteúdo da página de depósito -->
<div id="container-deposito">
    <h2>Depósito de Fundos</h2>
    
    <!-- Informações do saldo -->
    <div class="deposito-secao saldo">
        <h3>Saldo Atual</h3>
        <div class="saldo-info">
            <div><strong>Saldo Atual:</strong> <?= number_format($usuarioSaldo, 8, '.', '') ?> USDT</div>
        </div>
    </div>

    <!-- Formulário de depósito -->
    <div class="deposito-secao">
        <h3>Realize o seu Depósito</h3>
        <form id="formDeposito" method="POST" action="processar_deposito.php">
            <label for="valor-deposito" class="label-input">Valor a Depositar (mínimo 10 USDT)</label>
            <input type="number" id="valor-deposito" name="valor_deposito" placeholder="Valor a Depositar" min="10" step="0.01" required />
            
            <div class="metodos-pagamento">
                <h4>Escolha o Método de Depósito:</h4>
                <label><input type="radio" name="metodo" value="cripto" required /> Criptomoeda (USDT)</label>
            </div>
            
            <button type="submit" class="btn-deposito">Depositar</button>
            <button class="btn-deposito" onclick="window.location.href='status.php'">Status de Depósitos</button>

        </form>
    </div>

    <!-- Informações sobre o depósito -->
    <div class="deposito-secao informacoes">
        <h3>Informações de Depósito</h3>
        <p>Por favor, verifique os detalhes da sua transação antes de realizar o depósito. Certifique-se de que o valor mínimo para depósito é 10 USDT.</p>
        <p>O tempo de processamento pode variar dependendo do método escolhido.</p>
    </div>
</div>



</body>
</html>
