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
            if ($e->getCode() === '23503') {
                echo "<p><strong>No se pudo eliminar el registro porque tiene datos asociados.</strong> Debes eliminar primero:</p><ul>";

                if ($tablaSeleccionada === 'usuario') {
                    foreach (['estudiante', 'instructor', 'administrador'] as $hija) {
                        try {
                            $st = $con->prepare("SELECT id_usuario FROM $hija WHERE id_usuario = ?");
                            $st->execute([$valor]);
                            if ($st->fetch()) {
                                echo "<li>Tabla <strong>$hija</strong>: id_usuario = " . htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') . "</li>";
                            }
                        } catch (PDOException $ex) {}
                    }

                } elseif ($tablaSeleccionada === 'categoria') {
                    try {
                        $st = $con->prepare("SELECT id_curso, titulocur FROM curso WHERE id_cat = ?");
                        $st->execute([$valor]);
                        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                            echo "<li>Tabla <strong>curso</strong>: " . htmlspecialchars($r['id_curso'] . ' - ' . $r['titulocur'], ENT_QUOTES, 'UTF-8') . "</li>";
                        }
                    } catch (PDOException $ex) {}

                } elseif ($tablaSeleccionada === 'instructor') {
                    try {
                        $st = $con->prepare("SELECT id_curso, titulocur FROM curso WHERE id_usuario_instructor = ?");
                        $st->execute([$valor]);
                        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                            echo "<li>Tabla <strong>curso</strong>: " . htmlspecialchars($r['id_curso'] . ' - ' . $r['titulocur'], ENT_QUOTES, 'UTF-8') . "</li>";
                        }
                    } catch (PDOException $ex) {}

                } elseif ($tablaSeleccionada === 'estudiante') {
                    try {
                        $st = $con->prepare("SELECT id_curso FROM inscripcion WHERE id_usuario_estudiante = ?");
                        $st->execute([$valor]);
                        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                            echo "<li>Tabla <strong>inscripcion</strong>: curso " . htmlspecialchars($r['id_curso'], ENT_QUOTES, 'UTF-8') . "</li>";
                        }
                    } catch (PDOException $ex) {}

                } elseif ($tablaSeleccionada === 'curso') {
                    try {
                        $st = $con->prepare("SELECT id_leccion FROM leccion WHERE id_curso = ?");
                        $st->execute([$valor]);
                        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                            echo "<li>Tabla <strong>leccion</strong>: " . htmlspecialchars($r['id_leccion'], ENT_QUOTES, 'UTF-8') . "</li>";
                        }
                    } catch (PDOException $ex) {}

                    try {
                        $st = $con->prepare("SELECT id_usuario_estudiante FROM inscripcion WHERE id_curso = ?");
                        $st->execute([$valor]);
                        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                            echo "<li>Tabla <strong>inscripcion</strong>: estudiante " . htmlspecialchars($r['id_usuario_estudiante'], ENT_QUOTES, 'UTF-8') . "</li>";
                        }
                    } catch (PDOException $ex) {}
                }

                echo "</ul>";
            } else {
                echo "<p>No se pudo eliminar el registro: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            }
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