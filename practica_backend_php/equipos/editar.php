<?php

include '../config/db.php';
if (isset($_GET["actualizar"])) {
    try {
        $id = $_GET["id"];
        $num = $_GET["serie"];
        $nom = $_GET["nombre"];
        $t = $_GET["tipo"];
        $fecha = $_GET["fecha"];
        $estado = $_GET["estado"];
        $search = "update equipos_laboratorio set id='$id', numero_serie='$num', ";
        $search .= "nombre_equipo='$nom', tipo='$t', fecha_adquisicion='$fecha', ";
        $search .= "estado_operativo='$estado' where id='$id'";
        mysqli_query($connection, $search);
        
    } catch (Exception $e) {
?>
        <div class="logo">
            <h1>no se logro concretar la operacion</h1>
        </div>
<?php
    }
    header("Location: index.php");
    include '../includes/footer.inc.php';
} else {
    header("Location: index.php");
}
        ?>