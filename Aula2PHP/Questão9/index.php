<?php

$numeros = [10, 20, 30, 40];

$soma = 0;

for ($i = 0; $i < count($numeros); $i++) {
    $soma += $numeros[$i];
}

echo "A soma de todos os valores é: $soma";
?>