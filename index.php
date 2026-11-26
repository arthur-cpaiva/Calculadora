<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>

<body>

    <h1>Calculadora</h1>
    <form action="" method="POST">
        <label for="numero1">Número 1 </label>
        <input type="number" name="numero1" required>
        <br><br>
        <label for="numero2">Número 2 </label>
        <input type="number" name="numero2">
        <label for="operacao">Operação:</label>
        <select name="operacao" id="operacao">
            <option value="somar">Somar</option>
            <option value="subtrair">Subtrair</option>
            <option value="multiplicar">Multiplicar</option>
            <option value="dividir">Dividir</option>
            <option value="potencia">Potencia</option>
            <option value="raiz">Raiz Quadrada</option>
            <option value="media">Media</option>
            <option value="resto">Resto da Divisão</option>
        </select><br><br>
        <button type="submit" value="calcular">Calcular</button>
    </form>





</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'Calculadora.php';
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    $operacao = $_POST['operacao'];
    $total = 0;
    $calc = new Calculadora();
    if ($operacao == "somar") {
        $total = $calc->somar($numero1, $numero2);
    } elseif ($operacao == 'subtrair') {
        $total = $calc->subtrair($numero1, $numero2);
    } elseif ($operacao == 'multiplicar') {
        $total = $calc->multiplicar($numero1, $numero2);
    } elseif ($operacao == 'dividir') {
        $total = $calc->dividir($numero1, $numero2);
    }elseif ($operacao == 'potencia') {
        $total = $calc->potencia($numero1, $numero2);
    } elseif ($operacao == 'raiz') {
        $total = $calc->raizQuadrada($numero1, $numero2);
    } elseif ($operacao == 'media') {
        $total = $calc->media($numero1, $numero2);
    } elseif ($operacao == 'resto') {
        $total = $calc->restoDivisao($numero1, $numero2);
    }
    echo "<h2>Resultado: $total</h2>";
}
?>