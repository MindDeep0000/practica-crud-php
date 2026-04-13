<?php include '../includes/header.inc.php';
include '../config/db.php';
?>
<?php
if (isset($_GET["enviar"])) {
    $titulo = $_GET["titulo"];
    $descripcion = $_GET["descripcion"];
    $fecha = $_GET["fecha"];
    $modalidad = $_GET["modalidad"];
    $cupos = $_GET["cupos"];
    $sql = "insert into eventos_academicos (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo) values ('$titulo', '$descripcion', '$fecha', '$modalidad', '$cupos')";
    $r = mysqli_query($connection, $sql);
?>
    <div class="logo">
        <h2>SE HA REGISTRADO EXISTOSAMENTE 👌</h2>
        <button type="button" class="btn btn-primary"><a href="index.php" >volver</a></button>
    </div>
    
    <?php include '../includes/footer.inc.php'; ?>
<?php
} else {
    header("Location: index.php");
}
?>