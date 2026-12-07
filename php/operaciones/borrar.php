<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */
if (isset($_POST['borrar'])) {
    $valor = $_POST['valor_borrado'];
    if (!empty($valor)) {
        try {
            if ($tablaSeleccionada === 'inscripcion') {
                list($estudiante, $curso) = explode('|', $valor);

                $sql = "DELETE FROM inscripcion WHERE id_usuario_estudiante = ? AND id_curso = ?";
                $stm = $con->prepare($sql);
                $stm->execute([$estudiante, $curso]);
            } else {
                $muestra = $con->query("SELECT * FROM " . $tablaSeleccionada);
                $fila = $muestra->fetch(PDO::FETCH_ASSOC);

                if ($fila !== false) {
                    $pk = array_keys($fila)[0];

                    $sql = "DELETE FROM $tablaSeleccionada WHERE $pk = ?";
                    $stm = $con->prepare($sql);
                    $stm->execute([$valor]);
                }
            }
            echo "<p>Registro eliminado correctamente</p>";
        } catch (PDOException $e) {
            echo "<p>No se pudo eliminar el registro (posiblemente tenga registros asociados a otras tablas)</p>";
        }
    } else {
        echo "<p>Seleccione un registro valido</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Error al cargar los datos de la tabla</p>";
}
