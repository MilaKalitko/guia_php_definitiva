<?php
// Ejercicio 16: Lectura de un archivo de texto.
// Mostrar el archivo de pedido de pizzas via internet ("pedidos.txt").

echo '<h3>16 - Lectura de un Archivo de Texto (Pedidos de Pizza)</h3>';

$archivo = 'pedidos.txt';

echo '<div class="resultado">';
echo "<h4>Contenido del archivo <strong>$archivo</strong>:</h4>";

if (file_exists($archivo)) {
    $fp = @fopen($archivo, 'r'); 

    if ($fp) {
        $contenido = fread($fp, filesize($archivo)); 
        fclose($fp);
        echo nl2br(htmlspecialchars($contenido)); 
    } else {
        echo '<p style="color: red;">ERROR: No se pudo abrir el archivo para lectura. Verifique permisos.</p>';
    }
} else {
    echo '<p style="color: red;">El archivo <strong>' . $archivo . '</strong> no existe aún. Por favor, realice un pedido en el Ejercicio 15.</p>';
}

echo '</div>';

?>