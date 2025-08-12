<?php
// Configurações do banco de dados
$servidor = "localhost"; // Geralmente é "localhost" no XAMPP
$usuario = "root";       // Usuário padrão do MySQL no XAMPP
$senha = "";             // Senha padrão é vazia
$banco = "projeto_php";  // O nome do banco que você criou

// Tenta conectar ao banco de dados
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verifica se a conexão falhou
if ($conexao->connect_error) {
    // Se falhar, exibe uma mensagem de erro e para o script
    die("A conexão com o banco de dados falhou: " . $conexao->connect_error);
}
?>