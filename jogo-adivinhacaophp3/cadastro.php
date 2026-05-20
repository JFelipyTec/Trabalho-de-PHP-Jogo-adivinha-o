<?php

require_once "config/Database.php";
require_once "classes/Usuario.php";

$mensagem = "";


if ($_POST) {

    $database = new Database();
    $db = $database->getConnection();

    
    $usuario = new Usuario($db);

    
    $usuario->nome = $_POST['nome'];
    $usuario->email = $_POST['email'];
    $usuario->senha = $_POST['senha'];

    
    if ($usuario->cadastrar()) {
        $mensagem = "<p style='color: green;'>Cadastro realizado com sucesso! <a href='index.php'>Faça login</a></p>";
    } else {
        $mensagem = "<p style='color: red;'>Erro ao cadastrar. Tente novamente.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Jogo de Adivinhação</title>
    <link rel="stylesheet" href="css/style.css"> </head>
<body>

<div class="container">
    <h2>Criar Conta</h2>
    
    <?php echo $mensagem; ?>

    <form method="POST" action="cadastro.php">
        <input type="text" name="nome" placeholder="Seu Nome Completo" required>
        <input type="email" name="email" placeholder="Seu melhor E-mail" required>
        <input type="password" name="senha" placeholder="Crie uma Senha" required>
        
        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem uma conta? <a href="index.php">Entrar agora</a></p>
</div>

</body>
</html>