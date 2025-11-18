<?php
// Ejercicio 17: Vectores (asociativos)
// Crear un vector asociativo que almacene claves de acceso de 5 usuarios. Imprimir una componente.

echo '<h3>17 - Vectores (asociativos)</h3>';

$clavesAcceso = array(
    "admin" => "clave123",
    "juanperez" => "jp456",
    "mariag" => "mg_pass",
    "user_2025" => "temporal",
    "soporte" => "helpdesk01"
);

$usuarioBuscado = "mariag";
$claveUsuarioBuscado = "Clave no encontrada";

if (isset($clavesAcceso[$usuarioBuscado])) {
    $claveUsuarioBuscado = $clavesAcceso[$usuarioBuscado];
}

echo '<div class="resultado">';
echo "<h4>Lista de usuarios (parcial):</h4>";
foreach ($clavesAcceso as $usuario => $clave) {
    echo "Usuario: $usuario<br>";
}
echo "<hr>";
echo "Clave de acceso para el usuario <strong>$usuarioBuscado</strong>: <strong>$claveUsuarioBuscado</strong>";
echo '</div>';

?>