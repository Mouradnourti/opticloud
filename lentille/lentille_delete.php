<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "delete from lentille where idlentille = '".$id."'";
$res = mysqli_query($con, $r);

require("../fonctions.php");
redirection("lentille_list.php");
?>