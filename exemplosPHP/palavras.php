<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palavras</title>
</head>
<body>
    <?php 
    $nome = "Ruth";
    $sobreNome = "Cardoso";
    $nacionalidade = "Brasileira";
    $localDoNascimento = "Araraquara, São Paulo";
    $diaDoNascimento = 19;
    $mesDoNascimento = 9;
    $anoDoNascimento = 1953;

    echo "Nome: ".$nome . $sobreNome;
    echo "<br><br>";

    echo "Nacionalidade: ". $nacionalidade;
    echo "<br><br>";


    echo "Local do Nascimento: ".$localDoNascimento;
    echo "<br><br>";

    echo "Data de Nascimento: ".$diaDoNascimento."/".$mesDoNascimento."/".$anoDoNascimento;
    echo "<br><br>";
    ?>    

    <?php 
    echo "<br><br>";
    echo "<a href='telaprincipal.php'>voltar</a>"
    ?>


</body>
</html>