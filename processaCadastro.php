<?php

// Recebe os dados enviados pelo formulário e armazena em variáveis
$nomeCompleto = $_POST['nomeCompleto'];
$idade = $_POST['idade'];
$profissao = $_POST['profissao'];
$salarioPretendido = $_POST['salarioPretendido'];
$experiencia = $_POST['experiencia'];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dados do Cadastro</title>

    <!-- Biblioteca W3.CSS -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <!-- Nosso arquivo CSS -->
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <div class="w3-container w3-card-4 caixa">

        <h1 class="w3-center">Dados do Cadastro</h1>

        <!-- Apresenta cada informação em uma linha -->
        <p><strong>Nome completo:</strong> <?php echo $nomeCompleto; ?></p>

        <p><strong>Idade:</strong> <?php echo $idade; ?></p>

        <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>

        <p>
            <strong>Salário pretendido:</strong>
            R$ <?php echo $salarioPretendido; ?>
        </p>

        <p>
            <strong>Experiência anterior:</strong>
            <?php echo $experiencia; ?>
        </p>

        <hr>

        <h2>Mensagem</h2>

        <!--
            Mensagem personalizada utilizando obrigatoriamente
            nome, profissão e experiência
        -->
        <p>
            Olá, <?php echo $nomeCompleto; ?>!
            É muito bom conhecer um profissional da área de
            <?php echo $profissao; ?>.
            Sua experiência em <?php echo $experiencia; ?>
            será considerada em seu cadastro.
        </p>

        <!-- Link para retornar ao formulário -->
        <a
            class="w3-button w3-blue"
            href="cadastro.html">
            Voltar ao formulário
        </a>

    </div>

</body>

</html>