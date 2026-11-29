<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE lentille SET
nom = '".$nom."',
marque = '".$marque."',
type = '".$type."',
materiau = '".$materiau."',
correction = '".$correction."',
couleur = '".$couleur."',
diametre = '".$diametre."',
rayon_courbure = '".$rayon_courbure."',
puissance_min = '".$puissance_min."',
puissance_max = '".$puissance_max."',
prix = '".$prix."',
stock = '".$stock."',
idfournisseur = '".$idfournisseur."',
description = '".$description."'
WHERE idlentille = '".$id."'";

mysqli_query($con, $r);

// DEBUG (IMPORTANT to see errors)
if (!mysqli_query($con, $r)) {
    echo "Error: " . mysqli_error($con);
    exit;
}

require("../fonctions.php");
redirection("lentille_list.php");
?>