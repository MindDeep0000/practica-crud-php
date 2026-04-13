<?php
include '../config/db.php';
if (isset($_GET["actualizar"])) {
    try {
        $id = $_GET["id"];
        $titulo = $_GET["titulo"];
        $desc = $_GET["desc"];
        $fecha = $_GET["fecha"];
        $mod = $_GET["mod"];
        $cupos = $_GET["cupos"];
        $search = "update eventos_academicos set id='$id', titulo_evento='$titulo', ";
        $search .= "descripcion='$desc', fecha_evento='$fecha', modalidad='$mod', ";
        $search .= "cupo_maximo='$cupos' where id='$id'";
        mysqli_query($connection, $search);
        header("Location: index.php");
    } catch (Exception $e) {
?>
        <div class="logo">
            <h1>no se logro concretar la operacion</h1>
        </div>
<?php
    }
    
    include '../includes/footer.inc.php';
} else {
    header("Location: index.php");
}
?>