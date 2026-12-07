<?php
/** @var array $filas */
?>

<h2>Recuperar registro desde la Bitácora</h2>

<?php if (!empty($filas)): ?>
    <form action="index.php" method="post" onsubmit="return confirm('¿Estás seguro de que deseas recuperar este registro? Si tiene registros dependientes en otras tablas, la base de datos podría rechazar la operación.');">
        <input type="hidden" name="tabla" value="bitacora">
        <input type="hidden" name="op" value="RECUPERAR">

        <label>Selecciona el movimiento a recuperar:</label><br><br>
        <select name="codbit" required>
            <option value="">-- Elige un registro --</option>
            <?php foreach ($filas as $f): ?>
                <option value="<?php echo htmlspecialchars((string)$f['codbit'], ENT_QUOTES, 'UTF-8'); ?>">
                    #<?php echo htmlspecialchars((string)$f['codbit'], ENT_QUOTES, 'UTF-8'); ?>
                    | <?php echo htmlspecialchars($f['operacion'], ENT_QUOTES, 'UTF-8'); ?>
                    | Tabla: <?php echo htmlspecialchars($f['objeto_info'], ENT_QUOTES, 'UTF-8'); ?>
                    | <?php echo htmlspecialchars($f['fecha'] . ' ' . $f['hora'], ENT_QUOTES, 'UTF-8'); ?>
                    | <?php echo htmlspecialchars($f['valor_accesado'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="btn_recuperar" class="cerrar">Recuperar</button>
    </form>
<?php else: ?>
    <p>No hay registros en la bitácora para recuperar.</p>
<?php endif; ?>