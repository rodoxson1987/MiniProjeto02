<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Projeto Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Quiz história da computação</h1>


    <form action="resultado.php" method="POST">

    <h3>1. Quem é considerado o “pai da computação”?</h3>
    <input type="radio" name= "q1" value= "a">a) Thomas Edison  <br>
    <input type="radio" name= "q1" value= "b">b) Charles Babbage<br>
    <input type="radio" name= "q1" value= "c">c) Alan Turing    <br>
    <input type="radio" name= "q1" value= "d">d) Nikola Tesla   <br>

    <h3>2. Qual foi o primeiro computador eletrônico de uso geral?</h3>
    <input type="radio" name= "q2" value= "a">a) ENIAC   <br>
    <input type="radio" name= "q2" value= "b">b) UNIVAC  <br>
    <input type="radio" name= "q2" value= "c">c) Colossus<br>
    <input type="radio" name= "q2" value= "d">d) IBM 1401<br>

    <h3>3. Em que década surgiu a Internet (como rede experimental ARPANET)?</h3>
    <input type="radio" name= "q3" value= "a">a) 1950<br>
    <input type="radio" name= "q3" value= "b">b) 1960<br>
    <input type="radio" name= "q3" value= "c">c) 1970<br>
    <input type="radio" name= "q3" value= "d">d) 1980<br>

    <h3>4. Quem desenvolveu o primeiro algoritmo para ser executado por uma máquina?</h3>
    <input type="radio" name= "q4" value= "a">a) Ada Lovelace     <br>
    <input type="radio" name= "q4" value= "b">b) Grace Hopper     <br>
    <input type="radio" name= "q4" value= "c">c) John Vonn Newmann<br>
    <input type="radio" name= "q4" value= "d">d) Bill Gates       <br>

    <h3>5. Qual empresa lançou o primeiro computador pessoal de grande sucesso comercial, o IBM PC?</h3>
    <input type="radio" name= "q5" value= "a">a) Microsoft <br>
    <input type="radio" name= "q5" value= "b">b) Apple     <br>
    <input type="radio" name= "q5" value= "c">c) IBM       <br>
    <input type="radio" name= "q5" value= "d">d) INTEL     <br>


    <br>
        <div class="flex-container">
        <button type="submit">Enviar Respostas </button>
        </div>
        
    </form>


    
</body>
</html>