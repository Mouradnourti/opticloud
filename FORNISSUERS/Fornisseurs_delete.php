<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "delete from  fournisseur where idfournisseur = '".$id."'";
$res = mysqli_query($con, $r);
require("../fonctions.php");
redirection("Fornisseurs_list.php");

?>