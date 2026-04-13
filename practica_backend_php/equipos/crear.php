<?php include '../includes/header.inc.php';
include '../config/db.php';
if (isset($_GET["enviar"])) {
    $serie = $_GET["serie"];
    $nombre = $_GET["nombre"];
    $tipo = $_GET["tipo"];
    $fecha = $_GET["fecha"];
    $estado = $_GET["estado"];
    $sql = "insert into equipos_laboratorio (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo) values ('$serie', '$nombre', '$tipo', '$fecha', '$estado')";
    $r = mysqli_query($connection, $sql);
?>
    <div class="logo">
        <h1>SE HA REGISTRADO EXISTOSAMENTE 👌</h1>
        <button type="button" class="btn btn-primary"><a href="index.php" >volver</a></button>
    </div>
    <?php include '../includes/footer.inc.php'; ?>
<?php
} else {
    header("Location: index.php");
}
?>