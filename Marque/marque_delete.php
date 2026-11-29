<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "delete from  marque where idmarque = '".$id."'";
$res = mysqli_query($con, $r);
require("../fonctions.php");
redirection("marque_list.php");

?>