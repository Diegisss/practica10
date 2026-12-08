<?php
/** @var PDO $con */

$tablaFiltro = $_POST['tabla_filtro'] ?? '';
$filas = [];
$columnas = [];

try {
    if (!empty($tablaFiltro)) {
        $stm = $con->prepare("SELECT * FROM consultar_bitacora(?) ORDER BY codbit DESC");
        $stm->execute([$tablaFiltro]);
    } else {
        $stm = $con->query("SELECT * FROM consultar_bitacora() ORDER BY codbit DESC");
    }

    $filas = $stm->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($filas)) {
        $columnas = array_keys($filas[0]);
    }
} catch (PDOException $e) {
    echo "<p>Error al consultar la bitácora: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
}
?>