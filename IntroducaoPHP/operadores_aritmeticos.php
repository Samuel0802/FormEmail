<?php

echo "Operadores aritméticos ";

echo "Exemplo 1 <br>";
$a = 5;
$b = 5;
$c = 7;

$result_soma = $a + $b;
echo "Resultado: " . $result_soma . "<br>";

echo "<hr>";

$result_subtracao = $c - $b;
echo "Subtração: " . $result_subtracao . "<br>";

echo "<hr>";

$result_mult = $a * $c;
echo "Multiplicação: " . $result_mult . "<br>"; 

echo "<hr>";

$result_div = $c / $a;
echo "Divisão:  " . $result_div . "<br>";

echo "<br><br><hr><br><br>";
echo "Exemplo 2 de formatação flot para real<br><br>";

$conta = 4050.50;
echo "Valor da conta correte é: R$ " . number_format($conta, 2, ",",".") . "<br>";

$debito = 500.50;
echo "Você sacou R$: " . number_format($debito,2, ",",".") . "<br>";

$result = $conta - $debito;
echo "Valor total: R$" . number_format($result, 2, ",",".") . "<br>";

echo "<hr>";





?>