<?php
include 'conexao.php';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Prepara a query SQL com prepared statements para evitar injeção de SQL
    $sql = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $sql->bind_param("sss", $nome, $email, $senha);

    // Executa a query
    if ($sql->execute()) {
        // Redireciona para index.php com mensagem de sucesso
        header("Location: index.php?cadastro=sucesso");
        exit();
    } else {
        echo "Erro ao cadastrar: " . $conexao->error;
    }

    $sql->close();
}
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastre-se - Marmitou</title>
     <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
   
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #fefefe;">
        <div class="container-fluid">
            <img src="img/logonome.png" alt="Logo" width="180" height="180" class="d-inline-block align-text-top">
                <div class="monte">
                    <h1> Marmitou! </h1>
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
    <div class="container mt-5">
        <div class="cadastro">
            <h1>Cadastre-se</h1>
            <form action="cadastro.php" method="post">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required class="form-control">
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required class="form-control">
                
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required class="form-control">
                
                <button type="submit" class="btn btn-primary mt-3">Cadastrar</button>
            </form>
        </div>
    </div>
</body>
</html>