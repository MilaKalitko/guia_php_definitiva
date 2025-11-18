<?php
// Ejercicio 4: Un programita más útil que "Hola Mundo"
// Generar un valor aleatorio entre 1 y 100 y mostrar si es menor/igual a 50 o mayor.

echo '<h3>4 - Un programita más útil que "Hola Mundo"</h3>';
$num = rand(1, 100);

echo '<div class="resultado">';
echo "El valor generado aleatoriamente es: <strong>$num</strong><br>";
if ($num <= 50) {
    echo "El valor es menor o igual a 50.";
} else {
    echo "El valor es mayor a 50.";
}
echo '</div>';

?>