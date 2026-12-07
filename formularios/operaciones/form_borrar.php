<?php
/** @var string $tablaSeleccionada */
/** @var array $filas */
?>
<?php if (!empty($filas)): ?>
    <form action="index.php" method="post" onsubmit="return confirm('¿Estas seguro de que deseas eliminar el registro?');">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="DELETE">
        <input type="hidden" name="accion" value="ejecutar">

        <h2>Selecciona el registro que deseas eliminar:</h2>
        <select name="valor_borrado" required>
            <option value="">Elije un registro </option>
            <?php if ($tablaSeleccionada === 'inscripcion'): ?>
                <?php foreach ($filas as $f): ?>
                    <?php $llave_compuesta = $f['id_usuario_estudiante'] . '|' . $f['id_curso']; ?>
                    <option value="<?php echo htmlspecialchars($llave_compuesta, ENT_QUOTES, 'UTF-8'); ?>">
                        Alumno: <?php echo htmlspecialchars($f['id_usuario_estudiante'], ENT_QUOTES, 'UTF-8'); ?> - Curso: <?php echo htmlspecialchars($f['id_curso'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php elseif($tablaSeleccionada === 'leccion'): ?>
                <?php foreach($filas as $f): ?>
                    <?php $llave_compuesta = $f['id_leccion'] . '|' . $f['id_curso']; ?>
                    <option value="<?php echo htmlspecialchars($llave_compuesta, ENT_QUOTES, 'UTF-8'); ?>">
                        Lección: <?php echo htmlspecialchars($f['id_leccion'], ENT_QUOTES, 'UTF-8'); ?> Curso: <?php echo htmlspecialchars($f['id_curso'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php elseif ($tablaSeleccionada === 'curso'): ?>
                <?php foreach ($filas as $f): ?>
                    <?php $llave = $f['id_curso'] . '|' . $f['id_cat'] . '|' . $f['id_usuario_instructor']; ?>
                    <option value="<?php echo htmlspecialchars($llave, ENT_QUOTES, 'UTF-8'); ?>">
                        Curso: <?php echo htmlspecialchars($f['id_curso'], ENT_QUOTES, 'UTF-8'); ?> - Cat: <?php echo htmlspecialchars($f['id_cat'], ENT_QUOTES, 'UTF-8'); ?> - Inst: <?php echo htmlspecialchars($f['id_usuario_instructor'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($filas as $f): ?>
                    <?php $llave = array_keys($f)[0];
                    $valor = $f[$llave]; ?>
                    <option value="<?php echo htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($llave, ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <button type="submit" class="cerrar" name="borrar">Eliminar registro</button>
    </form>
<?php else: ?>
    <p>No existen registros para esta tabla</p>
<?php endif; ?>