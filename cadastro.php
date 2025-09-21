<?php
 include 'connectDB.php';
if(isset($_POST ['Email'])){

    $nome = $_POST['Nome'];
    $email = $_POST['Email'];
    $senha = password_hash($_POST['Senha'], PASSWORD_DEFAULT);
    
    $mysqli->query("INSERT INTO usuarios (Nome, Email, Senha) 
    VALUES('$nome','$email','$senha')");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h1>Faça seu cadastro para acessar a plataforma</h1>
    <form action="" method="POST">
        <p>
            <label>Nome</label>
                <input type="text" name="Nome" required>
        </p>
        <p>
            <label>E-mail</label>
                <input type="text" name="Email" required>
        </p>
        <p>
            <label>Senha</label>
                <input type="password" name="Senha" required>
        </p>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>