<?php
// Ejercicio 18: Funciones en PHP
// Formulario con usuario y clave (2 veces). Implementar una función que imprima un mensaje si las claves son distintas.

echo '<h3>18 - Funciones: Validación de Clave (Función)</h3>';

function verificarClavesDistintas($clave1, $clave2) {
    if ($clave1 !== $clave2) {
        echo '<p style="color: red; font-weight: bold;">¡ERROR! Las dos claves ingresadas son distintas. Por favor, verifique la entrada.</p>';
        return true;
    } else {
        echo '<p style="color: green;">Claves ingresadas son iguales. Verificación exitosa.</p>';
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['usuario']) && isset($_POST['clave1']) && isset($_POST['clave2'])) {
    $usuario = htmlspecialchars($_POST['usuario']);
    $clave1 = $_POST['clave1'];
    $clave2 = $_POST['clave2'];

    echo '<div class="resultado">';
    echo "Usuario registrado: <strong>$usuario</strong><br>";
    echo "Clave 1: " . (empty($clave1) ? '[Vacía]' : '********') . "<br>";
    echo "Clave 2: " . (empty($clave2) ? '[Vacía]' : '********') . "<br><hr>";
    
    verificarClavesDistintas($clave1, $clave2);

    echo '</div>';

} else {
    ?>
    <form action="index.php?modulo=ejercicio18" method="post">
        <div class="form-group">
            <label for="usuario">Nombre de Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>
        <div class="form-group">
            <label for="clave1">Clave (Ingreso 1):</label>
            <input type="password" id="clave1" name="clave1" required>
        </div>
        <div class="form-group">
            <label for="clave2">Clave (Ingreso 2 - Repetir):</label>
            <input type="password" id="clave2" name="clave2" required>
        </div>
        <input type="submit" value="Verificar Claves">
    </form>
    <?php
}
?>