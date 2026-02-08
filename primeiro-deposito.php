
<body>
include 'session_check.php';
include 'header.php';
<div class="pagina-content">
    <div class="container">
        <p>Para começar a usar sua conta, realize seu primeiro depósito.<br>
        O valor mínimo é de <strong>10 USDT</strong>.</p>
        <p>Após o depósito, você poderá aproveitar todos os recursos da nossa plataforma.</p>

        <a href="deposito.php" class="btn-depositar">Fazer Primeiro Depósito</a>

        <div class="informativo">
            <p><strong>Está sem cripto?</strong> Compre em uma das corretoras parceiras:</p>
            <ul>
                <li><a href="https://www.binance.com/" target="_blank">Binance</a></li>
                <li><a href="https://www.coinbase.com/" target="_blank">Coinbase</a></li>
                <li><a href="https://www.mercadobitcoin.com.br/" target="_blank">Mercado Bitcoin</a></li>
            </ul>
        </div>
    </div>
</div>

<style>
    body {
        background: #1a1a1a;
        color: #fff;
        font-family: Arial, sans-serif;
        margin: 0;
    }

    .pagina-content {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 100px);
    }

    .container {
        background: #333;
        padding: 30px;
        border-radius: 10px;
        max-width: 500px;
        text-align: center;
        box-shadow: 0 0 10px #00c6ff;
        margin-top: 100px;
    }

    p {
        margin: 20px 0;
        line-height: 1.6;
    }

    .btn-depositar {
        background: #27ae60;
        color: #fff;
        border: none;
        padding: 12px 25px;
        font-size: 1rem;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-depositar:hover {
        background: #2ecc71;
        transform: scale(1.05);
    }

    .informativo {
        margin-top: 30px;
        background: #222;
        padding: 15px;
        border-radius: 8px;
        color: #ccc;
        font-size: 0.95rem;
    }

    .informativo ul {
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
    }

    .informativo ul li {
        margin: 5px 0;
    }

    .informativo a {
        color: #00c6ff;
        text-decoration: none;
    }

    .informativo a:hover {
        text-decoration: underline;
    }
</style>

</body>
