<?php
/** @var array $filas */
/** @var array $columnas */
/** @var string $tablaFiltro */
/** @var string $operacionFiltro */
$tablasBD = ['usuario', 'estudiante', 'instructor', 'administrador', 'categoria', 'curso', 'leccion', 'inscripcion'];
$Operaciones = ['INSERT', 'DELETE', 'UPDATE', 'SELECT'];
?>

<h2>Consultar Bitácora</h2>

<form action="index.php" method="post">
    <input type="hidden" name="tabla" value="bitacora">
    <input type="hidden" name="op" value="CONSULTAR">

    <label>Filtrar por tabla:</label>
    <select name="tabla_filtro">
        <option value="">-- Todas las tablas --</option>
        <?php foreach ($tablasBD as $t): ?>
            <option value="<?php echo $t; ?>" <?php echo ($tablaFiltro === $t) ? 'selected' : ''; ?>>
                <?php echo $t; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label> Y Filtrar por Operacion </label>
    <select name="operacion_filtro">
        <option value="">-- Todas las operaciones --</option>
        <?php foreach ($Operaciones as $op): ?>
            <option value="<?php echo $op; ?>" <?php echo ($operacionFiltro === $op) ? 'selected' : ''; ?>>
                <?php echo $op; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrar</button>
</form>

<br>

<?php if (!empty($filas)): ?>
    <table border="1">
        <thead>
            <tr>
                <?php foreach ($columnas as $col): ?>
                    <th><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($filas as $f): ?>
                <tr>
                    <?php foreach ($columnas as $col): ?>
                        <td><?php echo htmlspecialchars((string)($f[$col] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Total de registros: <?php echo count($filas); ?></p>
<?php else: ?>
    <p>No hay movimientos registrados en la bitácora.</p>
<?php endif; ?>