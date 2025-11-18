<?php
// Ejercicio 13: Formulario (textarea)
// Mostrar un contrato con puntos suspensivos para que el operador ingrese texto.

echo '<h3>13 - Formulario: Modificación de Contrato (textarea)</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contrato'])) {
    $contrato_modificado = htmlspecialchars($_POST['contrato']);

    echo '<div class="resultado">';
    echo "<h4>Contrato Modificado:</h4>";
    echo nl2br($contrato_modificado); 
    echo '</div>';

} else {
    $contrato_base = "En la ciudad de [........], se acuerda entre la Empresa [..........] \n" .
                     "representada por el Sr. [..............] en su carácter de Apoderado,\n" .
                     "con domicilio en la calle [..............] y el Sr. [..............],\n" .
                     "futuro empleado con domicilio en [..............], celebrar el presente\n" .
                     "contrato a Plazo Fijo, de acuerdo a la normativa vigente de los\n" .
                     "artículos 90, 92, 93, 94, 95 y concordantes de la Ley de Contrato de Trabajo N° 20.744.";
    
    ?>
    <form action="index.php?modulo=ejercicio13" method="post">
        <div class="form-group">
            <label for="contrato">Edite el siguiente contrato (complete los [........]):</label>
            <textarea id="contrato" name="contrato" rows="10" required><?php echo $contrato_base; ?></textarea>
        </div>
        <input type="submit" value="Mostrar Contrato Modificado">
    </form>
    <?php
}
?>