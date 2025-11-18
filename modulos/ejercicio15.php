<?php
// Ejercicio 15: Creación de un archivo de texto.
// Formulario de pedido de pizzas y grabación en "pedidos.txt".

echo '<h3>15 - Formulario y Creación de Archivo (Pedido de Pizzas)</h3>';

$archivo = 'pedidos.txt';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $direccion = htmlspecialchars($_POST['direccion']);
    
    $pedido = "Nombre: " . $nombre . "\n";
    $pedido .= "Dirección: " . $direccion . "\n";
    
    $totalPizzas = 0;

    $tiposPizza = [
        'jamonyqueso' => 'Jamón y Queso', 
        'napolitana' => 'Napolitana', 
        'muzzarella' => 'Muzzarella'
    ];
    
    foreach ($tiposPizza as $key => $nombrePizza) {
        $cantidad = (isset($_POST[$key]) && isset($_POST['cantidad_'.$key])) ? (int)$_POST['cantidad_'.$key] : 0;
        
        if ($cantidad > 0) {
            $pedido .= $nombrePizza . ": Cantidad " . $cantidad . "\n";
            $totalPizzas += $cantidad;
        }
    }

    $pedido .= "Total de pizzas pedidas: " . $totalPizzas . "\n";
    $pedido .= "----------------------------------------------------\n"; 


    $fp = @fopen($archivo, 'a');

    if ($fp) {
        if (@fwrite($fp, $pedido)) {
            echo '<div class="resultado">';
            echo "¡Pedido de $nombre grabado con éxito en <strong>$archivo</strong>!<br>";
            echo "Total de pizzas: $totalPizzas";
            echo '</div>';
        } else {
            echo '<div class="resultado" style="border-left-color: red; background-color: #ffeaea;">';
            echo "ERROR: No se pudo escribir en el archivo $archivo. Verifique permisos.";
            echo '</div>';
        }
        fclose($fp);
    } else {
        echo '<div class="resultado" style="border-left-color: red; background-color: #ffeaea;">';
        echo "ERROR: No se pudo abrir el archivo $archivo para escritura. Verifique permisos o si existe la carpeta.";
        echo '</div>';
    }

}

?>
<form action="index.php?modulo=ejercicio15" method="post">
    <div class="form-group">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
    </div>
    <div class="form-group">
        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required>
    </div>
    
    <h4>Selección de Pizzas y Cantidad:</h4>
    <div class="checkbox-group">
        <div class="checkbox-option">
            <input type="checkbox" id="jyc" name="jamonyqueso" value="1">
            <label for="jyc">Jamón y Queso:</label>
            <input type="number" name="cantidad_jamonyqueso" min="0" value="0" style="width: 60px;">
        </div>
        <div class="checkbox-option">
            <input type="checkbox" id="nap" name="napolitana" value="1">
            <label for="nap">Napolitana:</label>
            <input type="number" name="cantidad_napolitana" min="0" value="0" style="width: 60px;">
        </div>
        <div class="checkbox-option">
            <input type="checkbox" id="muz" name="muzzarella" value="1">
            <label for="muz">Muzzarella:</label>
            <input type="number" name="cantidad_muzzarella" min="0" value="0" style="width: 60px;">
        </div>
    </div>
    <br>
    <input type="submit" value="Confirmar Pedido">
</form>