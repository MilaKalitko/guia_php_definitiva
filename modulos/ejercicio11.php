<?php
// Ejercicio 11: Formulario (checkbox)
// Solicitar nombre y lista de deportes que practica. Mostrar la cantidad de deportes.

echo '<h3>11 - Formulario: Deportes que Practica (checkbox)</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre'])) {

    $nombre = htmlspecialchars($_POST['nombre']);

    if (isset($_POST['deportes']) && is_array($_POST['deportes'])) {
        $cantidadDeportes = count($_POST['deportes']);
        $listaDeportes = implode(", ", array_map('htmlspecialchars', $_POST['deportes']));
    } else {
        $cantidadDeportes = 0;
        $listaDeportes = "ninguno";
    }

    echo '<div class="resultado">';
    echo "<strong>$nombre</strong>, practica <strong>$cantidadDeportes</strong> deporte(s).<br>";
    echo "Deportes seleccionados: $listaDeportes";
    echo '</div>';

} else {
    ?>
    <form action="index.php?modulo=ejercicio11" method="post">
        <div class="form-group">
            <label for="nombre">Nombre de Persona:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Deportes que practica:</label>
            <div class="checkbox-group">
                <div class="checkbox-option">
                    <input type="checkbox" id="futbol" name="deportes[]" value="Fútbol">
                    <label for="futbol">Fútbol</label>
                </div>
                <div class="checkbox-option">
                    <input type="checkbox" id="basket" name="deportes[]" value="Básket">
                    <label for="basket">Básket</label>
                </div>
                <div class="checkbox-option">
                    <input type="checkbox" id="tennis" name="deportes[]" value="Tenis">
                    <label for="tennis">Tenis</label>
                </div>
                <div class="checkbox-option">
                    <input type="checkbox" id="voley" name="deportes[]" value="Voley">
                    <label for="voley">Voley</label>
                </div>
            </div>
        </div>
        <input type="submit" value="Contar Deportes">
    </form>
    <?php
}
?>