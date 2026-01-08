<?php
if(isset($_POST["nome"])){
    if($_POST["nome"] !=""){
        $alerta = "Bem-vindo". $_POST["nome"]. "!"; 

    }
     else{
        $alerta = "Por favor! informe seu nome";
    }
    }
   

?>

<!DOCTYPE html>
<html lang="pt_br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario em PHP</title>
</head>
<body>
    <header>
        <h1>Formulario de Cadastro</h1>

    </header>

    <section>

    <form action="" method="POST" >
    <label for="nome">Nome</label>
    <input type="text" name="nome" placeholder = "Digite seu nome"><br><br>
    
    <div>
        <button type="submit">Enviar</button>
    </div>
    

    </form>
    </section>
</body>
</html>