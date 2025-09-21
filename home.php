<?php

include 'protect.php';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script defer type="text/javascript" src="./js/bootstrap.bundle.min.js"></script>
    <script defer type="text/javascript" src="./js/bootstrap.min.js"></script>
    
    <title>Home</title>
</head>
<body>
    <p>
    Bem vindo ao painel, <?php echo $_SESSION['Nome']; ?>.
    </p>
    <p></p>
        <a href="logout.php">Sair</a>
    </p>


</body>
</html>