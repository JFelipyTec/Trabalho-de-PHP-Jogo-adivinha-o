<?php
// Inicia a sessão para saber quem é o jogador e qual o número secreto
session_start();

// Segurança: Se não houver um ID na sessão, manda de volta para o login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

// Importa as ferramentas (Classes)
require_once "../classes/Jogo.php";

// // "Contrata" o juiz do jogo
// $jogo = new Jogo();
// $mensagem = "";
// Procure onde você "contratou" o juiz e mude para isso:

require_once "../config/Database.php"; // Adicione essa linha para ter acesso ao banco
$database = new Database();
$db = $database->getConnection();

$jogo = new Jogo($db); // Agora passamos o $db para o jogo!

$mensagem = "";

// Verifica se o jogador enviou um palpite
if (isset($_POST['palpite'])) {
    $palpite = $_POST['palpite'];
    $resultado = $jogo->darPalpite($palpite);

    if ($resultado == "ACERTOU") {
        $mensagem = "🎉 PARABÉNS! Você acertou em " . $jogo->getTentativas() . " tentativas!";
        
    } elseif ($resultado == "MAIOR") {
        $mensagem = "📈 O número secreto é MAIOR que " . $palpite;
    } else {
        $mensagem = "📉 O número secreto é MENOR que " . $palpite;
    }
}

// Para Reiniciar o Jogo
if (isset($_POST['reiniciar'])) {
    $jogo->novoJogo();
    $mensagem = "Jogo reiniciado! Tente adivinhar o novo número.";
}

// Botão para Sair (Logout)
if (isset($_POST['sair'])) {
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Jogo de Adivinhação</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Olá, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
    <p>Tente adivinhar o número entre 1 e 100.</p>

    <?php if ($mensagem): ?>
        <div style="background: #e9ecef; padding: 10px; border-radius: 5px; margin: 10px 0; text-align: center;">
            <strong><?php echo $mensagem; ?></strong>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="number" name="palpite" placeholder="Digite seu palpite" min="1" max="100" required>
        <button type="submit">Dar Palpite</button>
    </form>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

    <form method="POST" style="display: flex; gap: 10px;">
        <button type="submit" name="reiniciar" style="background-color: #6c757d;">Novo Jogo</button>
        <button type="submit" name="sair" style="background-color: #dc3545;">Sair</button>
    </form>
    
    <p>Tentativas: <strong><?php echo $jogo->getTentativas(); ?></strong></p>
</div>

</body>
</html>