<?php
// Ejercicio 9: Formulario (text y submit)
// Solicitar nombre y edad, luego mostrar si es mayor de edad.

echo '<h3>9 - Formulario: Nombre y Edad (text/submit)</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre']) && isset($_POST['edad'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $edad = (int)$_POST['edad']; 

    echo '<div class="resultado">';
    echo "Hola, <strong>$nombre</strong>.<br>";
    
    if ($edad >= 18) {
        echo "Usted es <strong>mayor de edad</strong> (Edad: $edad).";
    } else {
        echo "Usted es <strong>menor de edad</strong> (Edad: $edad).";
    }
    echo '</div>';

} else {
    ?>
    <form action="index.php?modulo=ejercicio9" method="post">
        <div class="form-group">
            <label for="nombre">Nombre de Persona:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" min="1" max="150" required>
        </div>
        <input type="submit" value="Verificar Edad">
    </form>
    <?php
}
?>