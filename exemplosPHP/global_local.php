<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global</title>
</head>
<body>
    <?php 
    
    $nomepublico = "Ruth Cardoso";

    function passandoParametros($nomepublico)
    {
        $mensagem = "(Passando parametros) boa noite ";
        echo $mensagem . $nomepublico;
    }
    passandoParametros($nomepublico);

    echo "<br><br>";

    function semPassarParametros1($nomepublico)
    {
        $mensagem = "(Sem parametros 1) boa noite";
        echo $mensagem . $nomepublico;
    }
    semPassarParametros1($nomepublico);

    echo "<br><br>";

    function semPassarParametros2()
    {
        $mensagem = "boa noite ";
        echo "(Sem parametros 2) " . $mensagem . $GLOBALS['nomepublico'];
    }

    semPassarParametros2();

    ?>    

    <?php 
        echo "<br><br>";
        echo "<a href='telaprincipal.php'>voltar</a>";
    
    ?>


</body>
</html>