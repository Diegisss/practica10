<?php
/** @var string $tablaSeleccionada */
/** @var array $filas */
/** @var array|null $registroAEditar */
/** @var string $idSeleccionado */
?>

<?php if (!empty($filas)): ?>
    <form action="index.php" method="post">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="UPDATE">
        <input type="hidden" name="accion" value="ejecutar">

        <h2>Selecciona el registro que deseas actualizar:</h2>
        <select name="id_editar" required>
            <option value="">Elige un registro</option>
            <?php if ($tablaSeleccionada === 'inscripcion'): ?>
                <?php foreach ($filas as $f): ?>
                    <?php $llave_compuesta = $f['id_usuario_estudiante'] . '|' . $f['id_curso']; ?>
                    <option value="<?php echo htmlspecialchars($llave_compuesta, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo ($idSeleccionado === $llave_compuesta) ? 'selected' : ''; ?>>
                        Alumno: <?php echo htmlspecialchars($f['id_usuario_estudiante'], ENT_QUOTES, 'UTF-8'); ?> - Curso: <?php echo htmlspecialchars($f['id_curso'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($filas as $f): ?>
                    <?php
                    $llave = array_keys($f)[0];
                    $valor = (string)$f[$llave];
                    ?>
                    <option value="<?php echo htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo ($idSeleccionado === $valor) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($llave, ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <button type="submit">Cargar datos</button>
    </form>
    
    <?php if (!empty($registroAEditar)): ?>
        <hr>
        <form action="index.php" method="post" onsubmit="return confirm('¿Deseas guardar los cambios?');">
            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="op" value="UPDATE">
            <input type="hidden" name="accion" value="ejecutar">
            <input type="hidden" name="id_where" value="<?php echo htmlspecialchars($idSeleccionado, ENT_QUOTES, 'UTF-8'); ?>">

            <h3>Editando registro:</h3>
            <?php foreach ($registroAEditar as $columna => $valorActual): ?>
                <div>
                    <label><?php echo htmlspecialchars($columna, ENT_QUOTES, 'UTF-8'); ?>:</label>
                    <input
                        type="text"
                        name="campos[<?php echo htmlspecialchars($columna, ENT_QUOTES, 'UTF-8'); ?>]"
                        value="<?php echo htmlspecialchars((string)$valorActual, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>
            <?php endforeach; ?>

            <button type="submit" name="btn_actualizar">Guardar cambios</button>
        </form>
    <?php endif; ?>

<?php else: ?>
    <p>No existen registros para esta tabla</p>
<?php endif; ?>