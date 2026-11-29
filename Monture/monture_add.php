<?php
extract($_POST);
require("../connexion.php");

$r = "insert into monture values(
'".$idmonture."',
'".$reference."',
'".$modele."',
'".$couleur."',
'".$materiau."',
'".$genre."',
'".$prix."',
'".$stock."',
'".$idmarque."',
'".$idfournisseur."',
'".$idcategorie."',
'".$description."'
)";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>