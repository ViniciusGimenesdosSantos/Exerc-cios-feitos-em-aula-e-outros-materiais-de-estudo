<?php
// Definindo o vetor com os valores de 1 a 4
$vetor = [1, 2, 3, 4];

// Inicializando as variáveis para contagem de pares e ímpares
$pares = 0;
$impares = 0;

// Contando os números pares e ímpares
foreach ($vetor as $numero) {
    if ($numero % 2 == 0) {
        $pares++;
    } else {
        $impares++;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Contagem</title>
</head>
<body>
    <h1>Contagem de Números Pares e Ímpares</h1>
    <p>O vetor contém os valores: [1, 2, 3, 4]</p>
    <p>Número de pares: <?php echo $pares; ?></p>
    <p>Número de ímpares: <?php echo $impares; ?></p>
</body>
</html>
