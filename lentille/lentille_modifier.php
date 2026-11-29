<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "select * from lentille where idlentille = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier Lentille</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square"></i> Modifier Lentille 
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="lentille_update.php">

                <!-- ID -->
                <div class="mb-3">
                    <label class="form-label">ID Lentille</label>
                    <input type="text" name="idlentille" class="form-control"
                           value="<?php echo $dataS['idlentille']; ?>" readonly>
                </div>

                <input type="hidden" name="id" value="<?php echo $dataS['idlentille']; ?>">

                <!-- Nom -->
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="<?php echo $dataS['nom']; ?>" required>
                </div>

                <!-- Marque -->
                <div class="mb-3">
                    <label class="form-label">Marque</label>
                    <input type="text" name="marque" class="form-control"
                           value="<?php echo $dataS['marque']; ?>" required>
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <input type="text" name="type" class="form-control"
                           value="<?php echo $dataS['type']; ?>" required>
                </div>

                <!-- Matériau -->
                <div class="mb-3">
                    <label class="form-label">Matériau</label>
                    <input type="text" name="materiau" class="form-control"
                           value="<?php echo $dataS['materiau']; ?>" required>
                </div>

                <!-- Correction -->
                <div class="mb-3">
                    <label class="form-label">Correction</label>
                    <input type="text" name="correction" class="form-control"
                           value="<?php echo $dataS['correction']; ?>" required>
                </div>

                <!-- Couleur -->
                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <input type="text" name="couleur" class="form-control"
                           value="<?php echo $dataS['couleur']; ?>">
                </div>

                <!-- Diamètre -->
                <div class="mb-3">
                    <label class="form-label">Diamètre</label>
                    <input type="text" name="diametre" class="form-control"
                           value="<?php echo $dataS['diametre']; ?>" required>
                </div>

                <!-- Rayon -->
                <div class="mb-3">
                    <label class="form-label">Rayon de courbure</label>
                    <input type="text" name="rayon_courbure" class="form-control"
                           value="<?php echo $dataS['rayon_courbure']; ?>" required>
                </div>

                <!-- Puissance min -->
                <div class="mb-3">
                    <label class="form-label">Puissance min</label>
                    <input type="text" name="puissance_min" class="form-control"
                           value="<?php echo $dataS['puissance_min']; ?>" required>
                </div>

                <!-- Puissance max -->
                <div class="mb-3">
                    <label class="form-label">Puissance max</label>
                    <input type="text" name="puissance_max" class="form-control"
                           value="<?php echo $dataS['puissance_max']; ?>" required>
                </div>

                <!-- Prix -->
                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" name="prix" class="form-control"
                           value="<?php echo $dataS['prix']; ?>" required>
                </div>

                <!-- Stock -->
                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="text" name="stock" class="form-control"
                           value="<?php echo $dataS['stock']; ?>" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                           value="<?php echo $dataS['description']; ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="lentille_list.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>

<?php
mysqli_close($con);
?>