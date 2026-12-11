<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */

$filas = [];
$columnas = [];

if (!empty($tablaSeleccionada)) {
    try {
        $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($filas)) {
            $columnas = array_keys($filas[0]);
        }
    } catch (PDOException $e) {
        echo "<p class='alerta-error'>Error al consultar la tabla (posiblemente falten permisos de SELECT).</p>";
    }
}
?>
