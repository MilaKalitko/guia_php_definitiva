<?php
// Ejercicio 8: Estructuras repetitivas (for - while - do/while)
// Mostrar la tabla de multiplicar del 2.

echo '<h3>8 - Estructuras repetitivas (Tabla del 2)</h3>';

echo '<div class="resultado">';

echo "<h4>1. Tabla con FOR:</h4>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = 2 * $i;
    echo "2 x $i = $resultado<br>";
}

echo "<h4>2. Tabla con WHILE:</h4>";
$i = 1;
while ($i <= 10) {
    $resultado = 2 * $i;
    echo "2 x $i = $resultado<br>";
    $i++;
}

echo "<h4>3. Tabla con DO/WHILE:</h4>";
$i = 1;
do {
    $resultado = 2 * $i;
    echo "2 x $i = $resultado<br>";
    $i++;
} while ($i <= 10);

echo '</div>';

?>