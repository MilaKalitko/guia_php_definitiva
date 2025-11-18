<?php
// Ejercicio 5: Tipos de variables
// Definir una variable de cada tipo: integer, double, string y boolean, e imprimirlas.

echo '<h3>5 - Tipos de variables</h3>';

$variableInteger = 42;
$variableDouble = 3.14159; 
$variableString = "Hola, soy un string.";
$variableBoolean = true;

echo '<div class="resultado">';
echo "Variable Integer: $variableInteger (Tipo: " . gettype($variableInteger) . ")<br>";
echo "Variable Double: $variableDouble (Tipo: " . gettype($variableDouble) . ")<br>";
echo "Variable String: $variableString (Tipo: " . gettype($variableString) . ")<br>";
echo "Variable Boolean: " . ($variableBoolean ? 'true' : 'false') . " (Tipo: " . gettype($variableBoolean) . ")<br>";
echo '</div>';

?>