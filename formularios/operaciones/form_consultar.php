<?php
/** @var string $tablaSeleccionada */
/** @var array $filas */
/** @var array $columnas */
?>

<h2>Registros de la tabla: <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?></h2>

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
                        <td><?php echo htmlspecialchars($f[$col] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Total de registros: <?php echo count($filas); ?></p>
<?php else: ?>
    <p>No hay registros para mostrar en esta tabla.</p>
<?php endif; ?>