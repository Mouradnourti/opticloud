<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE verre SET
code_verre ='".$code_verre."',
nom ='".$nom."',
type_verre ='".$type_verre."',
indice ='".$indice."',
traitement ='".$traitement."',
prix ='".$prix."',
code_fournisseur ='".$code_fournisseur."',
description ='".$description."'
WHERE code_verre ='".$id."'";

mysqli_query($con,$r);

require("../fonctions.php");
redirection("verre_list.php");
?>