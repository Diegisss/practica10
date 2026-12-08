<?php
/** @var PDO $con */

$tablaFiltro = $_POST['tabla_filtro'] ?? '';
$operacionFiltro = $_POST['operacion_filtro'] ?? '';
$filas = [];
$columnas = [];

$tieneTabla = !empty($tablaFiltro);
$tieneOperacion = !empty($operacionFiltro);

$sql = "SELECT * FROM consultar_bitacora()";
$parametros = [];

if($tieneTabla && $tieneOperacion){
    $sql .= " WHERE objeto_info = ? AND operacion = ?";
    $parametros[] = $tablaFiltro;
    $parametros[] = $operacionFiltro;
}elseif($tieneTabla){
    $sql .= " WHERE objeto_info = ?";
    $parametros[] = $tablaFiltro;
}elseif ($tieneOperacion){
    $sql .= " WHERE operacion = ?";
    $parametros[] = $operacionFiltro;
}

$sql .= " ORDER BY codbit DESC";

try {
    $stm = $con->prepare($sql);
    $stm->execute($parametros);

    $filas = $stm->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($filas)) {
        $columnas = array_keys($filas[0]);
    }
} catch (PDOException $e) {
    echo "<p>Error al consultar la bitácora: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
}