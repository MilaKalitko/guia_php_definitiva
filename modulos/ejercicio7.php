<?php
// Ejercicio 7: Estructura condicional (if)
// Generar un valor aleatorio entre 1 y 3. Luego imprimir en castellano el número.

echo '<h3>7 - Estructura condicional (if)</h3>';
$valor = rand(1, 3);
$texto = "";

if ($valor == 1) {
    $texto = "uno";
} else if ($valor == 2) {
    $texto = "dos";
} else if ($valor == 3) {
    $texto = "tres";
} else {
    $texto = "Valor fuera de rango";
}

echo '<div class="resultado">';
echo "El número generado es: <strong>$valor</strong><br>";
echo "El número en castellano es: <strong>$texto</strong>";
echo '</div>';

?>