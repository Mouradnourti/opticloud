<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "delete from verre where code_verre = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("verre_list.php");
?>