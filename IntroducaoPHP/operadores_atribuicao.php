<?php

echo "Operadores de atribuição";

$a = 5;
$b = 10;
$c = 15;

$result = 20;

$result += $a;

echo "Somar o valor $result pelo valor $a <br>";
echo "Resultado da edição:" . $result . "<br>";

echo "<hr>";

echo "Subtrait o valor $result pelo valor $a <br>";
$result -=   $b;
echo "Resultado da subtração: " . $result . "<br>";


echo "<hr>";

echo "Multiplicar o valor $result  pelo valor $a <br>";
$result *= $c;
echo "Resultado da Multiplicação: " . $result . "<br>"; 

echo "<hr><br>";

echo "Exemplo de concatenação<br>";

$d = "Bom ";
$d .= "dia ";
$d .= "Samuel ";

echo $d;



?>