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
                echo "<p class='alerta-exito'>Registro eliminado correctamente</p>";
            } else {
                echo "<p class='alerta-error'>No se encontró el registro a eliminar</p>";
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23503') {
                echo "<div class='alerta-error'><p style='margin: 0 0 6px 0;'><strong>No se pudo eliminar el registro porque tiene datos asociados.</strong> Debes eliminar primero:</p><ul style='margin: 0; padding-left: 20px;'>";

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

                echo "</ul></div>";
            } elseif ($e->getCode() === '42501'){
                echo "<p class='alerta-error'><strong>Error al eliminar:</strong> No tienes permisos suficientes para eliminar registros en esta tabla.</p>";
            } else {
                echo "<p class='alerta-error'>No se pudo eliminar el registro: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            }
        }
    } else {
        echo "<p class='alerta-aviso'>Seleccione un registro valido</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='alerta-error'>Error al cargar los datos de la tabla</p>";
}