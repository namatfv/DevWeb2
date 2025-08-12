<?php
// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega as escolhas do formulário
    $proteina = $_POST['proteina'];
    $base = $_POST['base'];
    $complemento = $_POST['complemento'];
    $acompanhamento = $_POST['acompanhamento'];
    $salada = $_POST['salada'];
} else {
    // Se a página for acessada diretamente, redireciona para a página inicial
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Finalizado</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .conteudo-centralizado {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 80vh;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #fefefe;">
        <div class="container-fluid">
            <img src="img/logonome.png" alt="Logo" width="180" height="180" class="d-inline-block align-text-top">
            <div class="monte">
                <h1> Pedido Finalizado! </h1>
            </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li>
                        <a class="nav-link" href="index.php">
                            <img src="assets/icons/bag-fill.svg" alt="" width="30" height="30">
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="cadastro.php">
                            <img src="assets/icons/person-circle.svg" alt="" width="30" height="30">
                        </a>
                    </li> 
                </ul>
            </div>
        </div>
    </nav>

    <div class="container conteudo-centralizado">
        <h2>Sua marmita foi encomendada com sucesso! 🥳</h2>
        <p>Agradecemos a preferência. Abaixo, um resumo do seu pedido:</p>
        
        <div class="card mt-4" style="width: 25rem;">
          <div class="card-body">
            <h5 class="card-title">Resumo do Pedido</h5>
            <p class="card-text">
                <strong>Proteína:</strong> <?php echo str_replace('_', ' ', ucfirst($proteina)); ?><br>
                <strong>Base:</strong> <?php echo str_replace('_', ' ', ucfirst($base)); ?><br>
                <strong>Complemento:</strong> <?php echo str_replace('_', ' ', ucfirst($complemento)); ?><br>
                <strong>Acompanhamento:</strong> <?php echo str_replace('_', ' ', ucfirst($acompanhamento)); ?><br>
                <strong>Salada:</strong> <?php echo str_replace('_', ' ', ucfirst($salada)); ?><br>
            </p>
          </div>
        </div>

        <a href="index.php" class="btn btn-primary mt-4">Fazer Outro Pedido</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>