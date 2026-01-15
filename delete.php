<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM subjects WHERE id = $id";
mysqli_query($conn, $sql);

header("Location: result.php");
?>
