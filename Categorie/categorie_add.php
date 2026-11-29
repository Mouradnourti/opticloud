<?php
extract($_POST);
require("../connexion.php");
$r = "insert into categorie values('".$id_categorie."','". $nom_categorie."')";
mysqli_query($con,$r);
require("../fonctions.php");
redirection("categorie_list.php");

?>