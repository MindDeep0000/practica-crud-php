<?php
include '../includes/header.inc.php';
include '../includes/menu.php';
include '../config/db.php';
$query = "select * from equipos_laboratorio";
$results = mysqli_query($connection, $query);
?>

<!-- Button trigger modal -->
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
<!-- Modal -->
<div class="creacion">
    <form action="crear.php" method="GET">
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: black; color: white;">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: white;">Formulario</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="background-color: black; color: white;">

                        <div>
                            <table class="table">
                                <tr>
                                    <td>número de serie</td>
                                    <td><input type="text" name="serie" value="" style="background-color: black; color: white; width: 100%; "></td>

                                </tr>
                                <tr>
                                    <td>nombre de equipo</td>
                                    <td><input type="text" name="nombre" value="" style="background-color: black; color: white; width: 100%; border: 1px solid white;"></td>
                                </tr>
                                <tr>
                                    <td>tipo</td>
                                    <td><input type="text" name="tipo" value="" style="background-color: black; color: white; width: 100%; border-bottom: 1px solid white;"></td>
                                </tr>
                                <tr>
                                    <td>fecha de adquisición</td>
                                    <td><input type="text" name="fecha" value="" style="background-color: black; color: white; width: 100%; border-bottom: 1px solid white;"></td>
                                </tr>
                                <tr>
                                    <td>estado</td>
                                    <td><input type="text" name="estado" value="" style="background-color: black; color: white; width: 100%; border-bottom: 1px solid white;"></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer" style="background-color: black; color: white;">
                        <input type="submit" name="cancelar" value="cancelar" style="background-color: transparent; color: red;">
                        <input type="submit" name="enviar" value="enviar" style="background-color: transparent; color: green;">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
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
        while ($registro = mysqli_fetch_array($results)) {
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
        ?>
    </tbody>
</table>

<?php include '../includes/footer.inc.php' ?>