<?php
// Ejercicio 10: Formulario (radio)
// Solicitar nombre y nivel de estudios (no tiene, primarios, secundarios).

echo '<h3>10 - Formulario: Nivel de Estudios (radio)</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre']) && isset($_POST['estudios'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $estudios = htmlspecialchars($_POST['estudios']);

    $mensaje_estudios = "";
    switch ($estudios) {
        case 'ninguno':
            $mensaje_estudios = "no tiene estudios formales.";
            break;
        case 'primario':
            $mensaje_estudios = "posee estudios primarios.";
            break;
        case 'secundario':
            $mensaje_estudios = "posee estudios secundarios.";
            break;
        default:
            $mensaje_estudios = "no se pudo determinar su nivel de estudios.";
    }

    echo '<div class="resultado">';
    echo "<strong>$nombre</strong>, se ha registrado que usted $mensaje_estudios";
    echo '</div>';

} else {
    ?>
    <form action="index.php?modulo=ejercicio10" method="post">
        <div class="form-group">
            <label for="nombre">Nombre de Persona:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Nivel de Estudios:</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="ninguno" name="estudios" value="ninguno" required>
                    <label for="ninguno">1 - No tiene estudios</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="primario" name="estudios" value="primario">
                    <label for="primario">2 - Estudios Primarios</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="secundario" name="estudios" value="secundario">
                    <label for="secundario">3 - Estudios Secundarios</label>
                </div>
            </div>
        </div>
        <input type="submit" value="Enviar Datos">
    </form>
    <?php
}
?>