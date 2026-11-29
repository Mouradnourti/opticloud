<?php
extract($_POST);
require("../connexion.php");

$r = "insert into lentille 
(idlentille, nom, marque, type, materiau, correction, couleur, diametre, rayon_courbure, puissance_min, puissance_max, prix, stock, idfournisseur, description)
values(
'".$idlentille."',
'".$nom."',
'".$marque."',
'".$type."',
'".$materiau."',
'".$correction."',
'".$couleur."',
'".$diametre."',
'".$rayon_courbure."',
'".$puissance_min."',
'".$puissance_max."',
'".$prix."',
'".$stock."',
'".$idfournisseur."',
'".$description."'
)";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("lentille_list.php");
?>