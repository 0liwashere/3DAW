<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $operacao = $_POST["operacao"];

    if ($operacao == "Somar") {
        $resultado = $a + $b;
    } elseif ($operacao == "Subtrair") {
        $resultado = $a - $b;
    } elseif ($operacao == "Multiplicar") {
        $resultado = $a * $b;
    } elseif ($operacao == "Dividir") {
        if ($b != 0) {
            $resultado = $a / $b;
        } else {
            $resultado = "Erro: divisão por zero";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
</head>
<body>

<h1>Minha Calculadora!</h1>

<form method="POST" action="calculadora.php">
    a: <input type="text" name="a"><br><br>
    b: <input type="text" name="b"><br><br>

    <input type="submit" name="operacao" value="Somar">
    <input type="submit" name="operacao" value="Subtrair">
    <input type="submit" name="operacao" value="Multiplicar">
    <input type="submit" name="operacao" value="Dividir">
</form>

<br>

<?php
if (isset($resultado)) {
    echo "<h3>Resultado: $resultado</h3>";
}
?>

</body>
</html>
