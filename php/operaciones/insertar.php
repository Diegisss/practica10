<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */

if (isset($_POST['insertar'])) {
    $datos = $_POST['campos'] ?? [];

    if (!empty($datos)) {
        try {
            
            foreach (['nombre_pila', 'apellido_pat', 'apellido_mat', 'correo_elec', 'contrasena'] as $campo) {
                if (!empty($datos[$campo])) {
                    $datos[$campo] = ucfirst(strtolower(trim($datos[$campo])));
                }
            }

            $columnasAInsertar = array_keys($datos);
            $valoresAInsertar = array_values($datos);

            $camposSQL = implode(', ', $columnasAInsertar);
            $placeholders = implode(', ', array_fill(0, count($columnasAInsertar), '?'));

            $sql = "INSERT INTO $tablaSeleccionada ($camposSQL) VALUES ($placeholders)";
            $stm = $con->prepare($sql);
            $stm->execute($valoresAInsertar);

            echo "<p>Registro insertado correctamente.</p>";
        } catch (PDOException $e) {
            echo "<p>Error al insertar: Llave duplicada, violación de restricción (CHECK/FK) o faltan permisos de INSERT " . $e->getMessage() . "</p>";
        }
    }
}

$columnas = [];
if (!empty($tablaSeleccionada)) {
    try {
        $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada . " LIMIT 1");
        $totalColumnas = $stmt->columnCount();

        for ($i = 0; $i < $totalColumnas; $i++) {
            $meta = $stmt->getColumnMeta($i);
            $columnas[] = $meta['name'];
        }
    } catch (PDOException $e) {
        echo "<p>Error al obtener la estructura de la tabla.</p>";
    }
}
?>