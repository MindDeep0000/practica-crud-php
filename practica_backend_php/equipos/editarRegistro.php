<?php
include '../includes/header.inc.php';
include '../config/db.php';
$id = $_GET["id"];
$search = "select * from equipos_laboratorio where id='$id'";
$results = mysqli_query($connection, $search);
$row = mysqli_fetch_array($results);
$num = $row["numero_serie"];
$nom = $row["nombre_equipo"];
$tip = $row["tipo"];
$fecha = $row["fecha_adquisicion"];
$estado = $row["estado_operativo"];

?>
<div class="registro">
    <form action="editar.php" method="GET">
        <div class="formulario">
            <table class="table">
                <tr>
                    <td>id</td>
                    <td><input type="text" name="id" value="<?php echo "$id" ?>" style="background-color: black; color: white; width: 100%; "></td>
                </tr>
                <tr>
                    <td>número de serie</td>
                    <td><input type="text" name="serie" value="<?php echo "$num" ?>" style="background-color: black; color: white; width: 100%; "></td>
                </tr>
                <tr>
                    <td>nombre de equipo</td>
                    <td><input type="text" name="nombre" value="<?php echo "$nom" ?>" style="background-color: black; color: white; width: 100%;"></td>
                </tr>
                <tr>
                    <td>tipo</td>
                    <td><input type="text" name="tipo" value="<?php echo "$tip" ?>" style="background-color: black; color: white; width: 100%; "></td>
                </tr>
                <tr>
                    <td>fecha de adquisición</td>
                    <td><input type="text" name="fecha" value="<?php echo "$fecha" ?>" style="background-color: black; color: white; width: 100%;"></td>
                </tr>
                <tr>
                    <td>estado</td>
                    <td><input type="text" name="estado" value="<?php echo "$estado" ?>" style="background-color: black; color: white; width: 100%;"></td>
                </tr>
            </table>

        </div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end" style=" margin-left: 20%; margin-right: 20%;">
            <button class="btn btn-danger me-md-2" type="button"><input type="submit" name="actualizar" value="actualizar" style="background-color: transparent;"></button>
            <button class="btn btn-secondary" type="button"><input type="submit" name="cancelar" value="cancelar" style="background-color: transparent;"></button>
        </div>
    </form>
</div>
<?php include '../includes/footer.inc.php' ?>