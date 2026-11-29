<?php
extract($_POST);
require("../connexion.php");
echo$r = "update  fournisseur set
idfournisseur ='".$idfournisseur."',
nom='". $nom."',
responsable ='".$responsable."',
adresse ='".$adresse."',
ville ='".$ville."',
telephone ='".$telephone."',
email ='".$email."'
where idfournisseur = '".$id."'";
mysqli_query($con,$r);
require("../fonctions.php");
redirection("Fornisseurs_list.php");
?>