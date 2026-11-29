<?php
extract($_POST);
require("../connexion.php");

$r = "update monture set
reference = '".$reference."',
modele = '".$modele."',
couleur = '".$couleur."',
materiau = '".$materiau."',
genre = '".$genre."',
prix = '".$prix."',
stock = '".$stock."',
idmarque = '".$idmarque."',
idfournisseur = '".$idfournisseur."',
idcategorie = '".$idcategorie."',
description = '".$description."'
where idmonture = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>