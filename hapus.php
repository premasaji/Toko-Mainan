<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM beli WHERE id='$id'");

header("Location: beli.php");
exit;
?>
