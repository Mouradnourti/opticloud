<?php
extract($_POST);
require("../connexion.php");
echo$r = "update categorie set
id_categorie ='".$id_categorie."',
nom_categorie='". $nom_categorie."'
where id_categorie = '".$id."'";


mysqli_query($con,$r);
require("../fonctions.php");
redirection("categorie_list.php");


?>