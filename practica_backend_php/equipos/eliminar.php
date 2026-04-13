<?php
    include '../includes/header.inc.php';
    include '../config/db.php';
    $id = $_GET["id"];
    $sql = "delete from equipos_laboratorio where id=$id";
    $r=mysqli_query($connection, $sql);
    header("Location: index.php?id=".$_GET['id']);
    include '../includes/footer.inc.php';?>