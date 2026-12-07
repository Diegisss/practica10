<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */
if (isset($_POST['borrar'])) {
    $valor = $_POST['valor_borrado'] ?? '';
    if (!empty($valor)) {
        try {
            $eliminado = false;

            if ($tablaSeleccionada === 'inscripcion') {
                list($estudiante, $curso) = explode('|', $valor);

                $sql = "DELETE FROM inscripcion WHERE id_usuario_estudiante = ? AND id_curso = ?";
                $stm = $con->prepare($sql);
                $stm->execute([$estudiante, $curso]);
                $eliminado = ($stm->rowCount() > 0);
            } else {
                $muestra = $con->query("SELECT * FROM " . $tablaSeleccionada . " LIMIT 1");
                $fila = $muestra->fetch(PDO::FETCH_ASSOC);

                if ($fila !== false) {
                    $pk = array_keys($fila)[0];

                    $sql = "DELETE FROM $tablaSeleccionada WHERE $pk = ?";
                    $stm = $con->prepare($sql);
                    $stm->execute([$valor]);
                    $eliminado = ($stm->rowCount() > 0);
                }
            }

            if ($eliminado) {
                echo "<p>Registro eliminado correctamente</p>";
            } else {
                echo "<p>No se encontró el registro a eliminar</p>";
            }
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