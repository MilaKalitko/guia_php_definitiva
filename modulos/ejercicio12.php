<?php
// Ejercicio 12: Formulario (select)
// Solicitar nombre e ingresos mensuales (select). Mostrar si debe pagar impuestos (>3000).

echo '<h3>12 - Formulario: Ingresos Mensuales (select)</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre']) && isset($_POST['ingresos'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $ingresos = htmlspecialchars($_POST['ingresos']);

    echo '<div class="resultado">';
    echo "Hola, <strong>$nombre</strong>.<br>";
    if ($ingresos == 'mayor3000') {
        echo "Sus ingresos superan los \$3000. <strong>Debe pagar impuestos a las ganancias.</strong>";
    } else {
        echo "Sus ingresos son inferiores o iguales a \$3000. No debe pagar impuestos.";
    }
    echo '</div>';

} else {
    ?>
    <form action="index.php?modulo=ejercicio12" method="post">
        <div class="form-group">
            <label for="nombre">Nombre de Persona:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="ingresos">Ingresos Mensuales:</label>
            <select id="ingresos" name="ingresos" required>
                <option value="">-- Seleccione un rango --</option>
                <option value="1000">1 - 1000</option>
                <option value="1001-3000">1001 - 3000</option>
                <option value="mayor3000">> 3000</option>
            </select>
        </div>
        <input type="submit" value="Verificar Impuesto">
    </form>
    <?php
}
?>