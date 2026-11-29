<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE marque SET
idmarque ='".$idmarque."',
nom='".$nom."',
pays='".$pays."',
description='".$description."'
WHERE idmarque='".$id."'";

mysqli_query($con,$r);

require("../fonctions.php");
redirection("marque_list.php");
?>