<?php
// Criando a matriz com dois arrays
$matriz = [
    [1],  // Primeiro array
    [2]   // Segundo array
];

// Variável para armazenar a soma
$soma = 0;

// Percorrendo a matriz e somando os valores
foreach ($matriz as $linha) {
    foreach ($linha as $valor) {
        $soma += $valor;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Soma</title>
</head>
<body>
    <h1>Soma dos Elementos da Matriz</h1>
    <p>A matriz contém os seguintes arrays:</p>
    <pre><?php print_r($matriz); ?></pre>
    
    <p>A soma de todos os elementos da matriz é: <?php echo $soma; ?></p>
</body>
</html>
