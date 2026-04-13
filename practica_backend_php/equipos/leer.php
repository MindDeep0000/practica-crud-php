<?php
include '../includes/header.inc.php';
include '../config/db.php';
if (isset($_GET["buscar"])) {
    $nombre = $_GET["nombre"];
    $nom = "%" . $nombre . "%";
    $sql = "select * from equipos_laboratorio where nombre_equipo like '$nom'";
    $resultados = mysqli_query($connection, $sql);

?>



    <?php
    if (mysqli_num_rows($resultados) > 0) {
        include '../includes/menu.php';
    ?>
        
        <div class="buscar-elementos-nombre">
            <div>
                <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Nuevo</button>
            </div>
            <div>
                <form action="leer.php" method="GET">
                    <div class="input-group mb-3" style="top: 8px;">
                        <input type="text" class="form-control" placeholder="buscar por nombre del equipo" aria-label="Recipient’s username" aria-describedby="button-addon2" name="nombre" value="" style="width: 500px;">
                        <input type="submit" name="buscar" value="buscar" class="btn btn-outline-secondary">
                    </div>
                </form>
            </div>
        </div>
        <p class="d-inline-flex bb">
            <a href="../index.php" class="btn active" role="button" aria-pressed="true">volver</a>
        </p>
        <table class="table table-dark table-borderless table-bordered">

            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">número de serie</th>
                    <th scope="col">nombre de equipo</th>
                    <th scope="col">tipo</th>
                    <th scope="col">fecha de adquisicion</th>
                    <th scope="col">estado</th>
                    <th scope="col">acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php

                while ($registro = mysqli_fetch_array($resultados)) {
                    echo "<tr>";
                    echo "<th scope='row'>$registro[id]</th>";
                    echo "<td>$registro[numero_serie]</td>";
                    echo "<td>$registro[nombre_equipo]</td>";
                    echo "<td>$registro[tipo]</td>";
                    echo "<td>$registro[fecha_adquisicion]</td>";
                    echo "<td>$registro[estado_operativo]</td>";
                    echo "<td><button type='button' class='btn btn-info'><a href='editarRegistro.php?id=$registro[id]' style='color: black;'>editar</a></button>";
                    echo "</br><button type='button' class='btn btn-danger'><a href='eliminar.php?id=$registro[id]' style='color: black;'>eliminar</a></button>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                ?>
                <div class="logo">
                    <h2>NO SE ENCONTRO EL REGISTRO</h2>
                    <button type="button" class="btn btn-primary"><a href="index.php">volver</a></button>
                </div>
            <?php
            }
            ?>
            </tbody>
        </table>
    <?php
}
include '../includes/footer.inc.php';
    ?>