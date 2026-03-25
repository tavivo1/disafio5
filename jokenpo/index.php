<?php if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['opcao'])) {
        $opcao = $_POST['opcao'];
    } else {
        $erro = "Selecione uma opção";
    }
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jo-Ken-Pô</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>

        <form id="forms" action="" method="post">
            <input type="radio" name="opcao" id="pedra" value="pedra">
            <label for="pedra">Pedra</label>

            <input type="radio" name="opcao" id="papel" value="papel">
            <label for="papel">Papel</label>

            <input type="radio" name="opcao" id="tesoura" value="tesoura">
            <label for="tesoura">Tesoura</label>

            <button type="submit">Jogar</button>
        </form>

    </main>
    <?php
        function exibir($user, $pc){
            echo "Usuário: $user <br>";
            echo "PC: $pc <br>";
        }
        if(!empty($opcao)){
            $bot = ["tesoura", "pedra", "papel"];
            $bOpc = rand(0 , 2);
            if($opcao == "tesoura" && $bot[$bOpc] == "papel"){
                exibir($opcao, $bot[$bOpc]);
                echo "Usuário venceu!";
            }
            if($opcao == "papel" && $bot[$bOpc] == "tesoura"){
                exibir($opcao, $bot[$bOpc]);
                echo "PC venceu!";
            }
            if($opcao == "tesoura" && $bot[$bOpc] == "pedra"){
                exibir($opcao, $bot[$bOpc]);
                echo "PC venceu!";
            }
            if($opcao == "pedra" && $bot[$bOpc] == "tesoura"){
                exibir($opcao, $bot[$bOpc]);
                echo "Usuário venceu!";
            }
            if($opcao == "pedra" && $bot[$bOpc] == "papel"){
                exibir($opcao, $bot[$bOpc]);
                echo "PC venceu!";
            }
             if($opcao == "papel" && $bot[$bOpc] == "pedra"){
                exibir($opcao, $bot[$bOpc]);
                echo "Usuário venceu!";
            }
            if($opcao == $bot[$bOpc]){
                exibir($opcao, $bot[$bOpc]);
                echo "Empate!";
            }
        }
    ?>
</body>

</html>