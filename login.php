<?php
include 'connectDB.php';

if(isset($_POST ['email']) || isset($_POST['senha'])){

    if(strlen($_POST['email']) == 0) {
        echo 'Preencha o campo de e-mail!';
    } else if (strlen($_POST['senha']) == 0) {
        echo 'Preencha o campo de senha!';
    } else {

        $email = $mysqli->real_escape_string($_POST['email']);
        $senha = $mysqli->real_escape_string($_POST['senha']);
      
        $sql_code = "SELECT * FROM usuarios WHERE Email = '$email' AND Senha = '$senha' LIMIT 1";
        $sql_exec = $mysqli->query($sql_code) or die("Falha na execução do código SQL: " . $mysqli->error);
        

        $quantidade = $sql_exec->num_rows;

        if($quantidade === 1){
         
            $usuario = $sql_exec->fetch_assoc();
            
            if(password_verify($senha, $usuario=['Senha'])){

            }else if(!isset($_SESSION)){
                    session_start();
                }
            
                    $_SESSION['IdUsuario'] = $usuario['IdUsuario'];
                    $_SESSION['Nome'] = $usuario['Nome'];
                    
                    header("Location: home.php");

        } else{
            echo ' Falha ao logar! E-mail ou senha incorretos';

        }
        
    }
}
?>
    <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Bem vindo ao site de cacarecos =]</h1>
    <h2>Faça seu login para acessar as suas informações</h2>
    <form action="" method ="POST">
        <p></p>
            <label>E-mail</label>
            <input type="text" name="email" required>
        </p>
        <p>
            <label>Senha</label>
            <input type="password" name="senha" required>
        </p>
        <p>
            <button type="submit">Entrar</button>
        </p>
    </form>
</body>
</html>