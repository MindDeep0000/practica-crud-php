<?php
include '../includes/header.inc.php';
include '../config/db.php';
$id = $_GET["id"];
$search = "select * from eventos_academicos where id='$id'";
$results = mysqli_query($connection, $search);
$row = mysqli_fetch_array($results);
$titulo = $row["titulo_evento"];
$desc = $row["descripcion"];
$fecha = $row["fecha_evento"];
$mod = $row["modalidad"];
$cupos = $row["cupo_maximo"];

?>
<div class="registro">
    <form action="editar.php" method="GET">
        <div class="formulario">
            <table class="table">
                <tr>
                    <td>id</td>
                    <td><input type="text" name="id" value="<?php echo "$id" ?>"></td>
                </tr>
                <tr>
                    <td>titulo de evento</td>
                    <td><input type="text" name="titulo" value="<?php echo "$titulo" ?>" class="in"></td>
                </tr>
                <tr>
                    <td>descripcion</td>
                    <td><input type="text" name="desc" value="<?php echo "$desc" ?>" class="in"></td>
                </tr>
                <tr>
                    <td>fecha</td>
                    <td><input type="text" name="fecha" value="<?php echo "$fecha" ?>" class="in"></td>
                </tr>
                <tr>
                    <td>modalidad</td>
                    <td><input type="text" name="mod" value="<?php echo "$mod" ?>" class="in""></td>
                </tr>
                <tr>
                    <td>cupos maximo</td>
                    <td><input type="text" name="cupos" value="<?php echo "$cupos" ?>" class="in""></td>
                </tr>
            </table>

        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button class="btn btn-danger me-md-2" type="button"><input type="submit" name="actualizar" value="actualizar" style="background-color: transparent;"></button>
            <button class="btn btn-secondary" type="button"><input type="submit" name="cancelar" value="cancelar" style="background-color: transparent;"></button>
        </div>
    </form>
</div>
<?php include '../includes/footer.inc.php' ?>