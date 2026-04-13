<?php
    include '../config/db.php';
    $id = $_GET["id"];
    $sql = "delete from eventos_academicos where id=$id";
    $r=mysqli_query($connection, $sql);
    header("Location: index.php?id=".$_GET['id']);
?>