<?php
// Criando a matriz original com dois arrays
$matriz = [
    [1],  // Primeiro array
    [2]   // Segundo array
];

// Inicializando a matriz transposta
$transposta = [];

// Percorrendo a matriz original e criando a matriz transposta
foreach ($matriz as $linhaIndex => $linha) {
    foreach ($linha as $valorIndex => $valor) {
        // Transpondo os elementos da matriz
        $transposta[$valorIndex][$linhaIndex] = $valor;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Matriz Transposta</title>
</head>
<body>
    <h1>Matriz Transposta</h1>
    <p>A matriz original contém os seguintes arrays:</p>
    <pre><?php print_r($matriz); ?></pre>
    
    <p>A matriz transposta é:</p>
    <pre><?php print_r($transposta); ?></pre>
</body>
</html>
