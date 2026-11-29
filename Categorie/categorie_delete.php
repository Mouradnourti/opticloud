<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "delete from categorie where id_categorie = '".$id."'";
$res = mysqli_query($con, $r);
require("../fonctions.php");
redirection("categorie_list.php");

?>