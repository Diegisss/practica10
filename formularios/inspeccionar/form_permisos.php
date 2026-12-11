<?php
/** @var array $usuariosMatriz */
/** @var array $tablasMatriz */
/** @var array $privilegios */
/** @var array $permisosActuales */
/** @var string $mensajePermisos */
?>

<h2>Matriz de Permisos</h2>

<?php if (!empty($mensajePermisos)): ?>
    <p class="<?php echo $claseAlerta; ?>"><strong><?php echo htmlspecialchars($mensajePermisos, ENT_QUOTES, 'UTF-8'); ?></strong></p>
<?php endif; ?>

<form action="index.php" method="post">
    <input type="hidden" name="tabla" value="permisos">
    <input type="hidden" name="op" value="PERMISOS">
    <input type="hidden" name="guardar_permisos" value="1">

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>User \ Obj inf</th>
                <?php foreach ($tablasMatriz as $t): ?>
                    <th><?php echo htmlspecialchars(ucfirst($t), ENT_QUOTES, 'UTF-8'); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuariosMatriz as $u): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($u, ENT_QUOTES, 'UTF-8'); ?></strong></td>

                    <?php foreach ($tablasMatriz as $t): ?>
                        <td>
                            <?php foreach ($privilegios as $sqlPriv => $etiqueta): ?>
                                <?php $estaMarcado = isset($permisosActuales[$u][$t][$sqlPriv]); ?>
                                <label style="display: block; white-space: nowrap;">
                                    <input
                                        type="checkbox"
                                        name="perm[<?php echo $u; ?>][<?php echo $t; ?>][<?php echo $sqlPriv; ?>]"
                                        value="1"
                                        <?php echo $estaMarcado ? 'checked' : ''; ?>
                                    >
                                    <?php echo $etiqueta; ?>
                                </label>
                            <?php endforeach; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <button type="submit" class="cerrar">Guardar cambios</button>
</form>