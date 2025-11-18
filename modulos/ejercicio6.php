<?php
// Ejercicio 6: Variables de tipo string
// Definir tres variables enteras. Luego definir un string que incorpore dichas variables y las sustituya.

echo '<h3>6 - Variables de tipo string (Sustitución)</h3>';
$manzanas = 5;
$naranjas = 8;
$bananas = 3;
$mensaje = "Hoy compré $manzanas manzanas, $naranjas naranjas y $bananas bananas. En total tengo " . ($manzanas + $naranjas + $bananas) . " frutas.";

echo '<p>Valores definidos: Manzanas=$manzanas, Naranjas=$naranjas, Bananas=$bananas</p>';
echo '<div class="resultado">';
echo "String con sustitución (comillas dobles):<br>";
echo $mensaje;
echo '</div>';

?>