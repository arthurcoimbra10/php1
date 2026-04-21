<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
</head>
<body>
<form method="POST">
    <input type="number" name="num1" placeholder="Número 1" required>
    <input type="number" name="num2" placeholder="Número 2" required>

    <br><br>

    <button type="submit" name="opcao" value="somar">+</button>
    <button type="submit" name="opcao" value="subtrair">-</button>
    <button type="submit" name="opcao" value="multiplicar">*</button>
    <button type="submit" name="opcao" value="dividir">/</button>
</form>

<?php

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $opcao = $_POST["opcao"];

    if ($opcao == "somar") {
        $resultado = $num1 + $num2;
    } elseif ($opcao == "subtrair") {
        $resultado = $num1 - $num2;
    } elseif ($opcao == "multiplicar") {
        $resultado = $num1 * $num2;
    } elseif ($opcao == "dividir") {
        if ($num2 != 0) {
            $resultado = $num1 / $num2;
        } else {
            $resultado = "Erro";
        }
    }

    echo "<h3>Resultado: $resultado</h3>";
}
?>

</body>
</html>