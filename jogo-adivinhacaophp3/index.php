<?php

session_start();


if(isset($_SESSION['usuario_id'])) {
    header("Location: pages/jogo.php");
    exit();
}

require_once "config/Database.php";
require_once "classes/Usuario.php";

$erro = "";


if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    $usuario = new Usuario($db);

    
    if ($usuario->login($_POST['email'], $_POST['senha'])) {
        
        $_SESSION['usuario_id'] = $usuario->id;
        $_SESSION['usuario_nome'] = $usuario->nome;
        
        
        header("Location: pages/jogo.php");
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Jogo de Adivinhação</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Entrar no Jogo</h2>

    <?php if($erro): ?>
        <p style="color: red; text-align: center;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <input type="email" name="email" placeholder="Seu E-mail" required>
        <input type="password" name="senha" placeholder="Sua Senha" required>
        
        <button type="submit">Entrar</button>
    </form>

    <p>Novo por aqui? <a href="cadastro.php">Crie uma conta</a></p>
</div>

</body>
</html>