<?php
// Ejercicio 14: Vectores (tradicionales)
// Definir un vector con los nombres de los días de la semana. Imprimir el primero y el último.

echo '<h3>14 - Vectores (tradicionales)</h3>';
$diasSemana = array(
    "Domingo", 
    "Lunes", 
    "Martes", 
    "Miércoles", 
    "Jueves", 
    "Viernes", 
    "Sábado"
);
$primerDia = $diasSemana[0];
$ultimoDia = $diasSemana[count($diasSemana) - 1];

echo '<div class="resultado">';
echo "Vector de Días de la Semana:<br>";
echo "Primer elemento (índice 0): <strong>$primerDia</strong><br>";
echo "Último elemento (índice " . (count($diasSemana) - 1) . "): <strong>$ultimoDia</strong><br>";
echo '</div>';

?>