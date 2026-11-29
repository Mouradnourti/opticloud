<?php
extract($_POST);
require("../connexion.php");
$r = "insert into  marque values('".$idmarque."','". $nom."','". $pays."','". $description."')";
mysqli_query($con,$r);
require("../fonctions.php");
redirection("marque_list.php");

?>