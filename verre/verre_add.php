<?php
extract($_POST);
require("../connexion.php");

$r = "insert into verre values(
'".$code_verre."',
'".$nom."',
'".$type_verre."',
'".$indice."',
'".$traitement."',
'".$prix."',
'".$code_fournisseur."',
'".$description."'
)";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("verre_list.php");
?>