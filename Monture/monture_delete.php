<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "delete from monture where idmonture = '".$id."'";
$res = mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>