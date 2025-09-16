
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do QUIZ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Resultado do Quiz</h1>

    <?PHP
        $respostas = [
            "q1" => "b", //A alternativa correta é Charles Babbage
            "q2" => "a", //A alternativa correta é ENIAC
            "q3" => "b", //A alternativa correta é 1960
            "q4" => "a", //A alternativa correta é Ada Lovelace
            "q5" => "c"  //A alternativa correta é IBM
        ];

        $pontos = 0;
        

        foreach($respostas as $pergunta => $correta){
            if (isset($_POST[$pergunta]) && $_POST[$pergunta] === $correta ){
                $pontos++;
            }
        }

        echo "<p>Voce acertou <strong>$pontos</strong> de " .count($respostas) . " perguntas</p>";

        if ($pontos == 5){
            echo "<p>Excelente! Gabaritou o quiz!</p>";
        } elseif ($pontos >= 3){
            echo "<p>Quase lá! Esforce-se mais!</p>";
        } else {
            echo "<p>|Menos rede social e mais estudo!</p>";
        }
    ?>
        <a href = "index.php">Tentar Novamente</a>
    
</body>
</html>