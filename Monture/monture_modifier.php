<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "select * from monture where idmonture = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier Monture</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square"></i> Modifier Monture 
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="monture_update.php">

                <!-- ID Monture -->
                <div class="mb-3">
                    <label class="form-label">ID Monture</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-hash"></i>
                        </span>
                        <input type="text" 
                               name="idmonture" 
                               class="form-control"
                               value="<?php echo $dataS['idmonture']; ?>"
                               readonly>
                    </div>
                </div>

                <!-- Hidden ID -->
                <input type="hidden" 
                       name="id" 
                       value="<?php echo $dataS['idmonture']; ?>">

                <!-- Reference -->
                <div class="mb-3">
                    <label class="form-label">Reference</label>
                    <input type="text" name="reference" class="form-control"
                           value="<?php echo $dataS['reference']; ?>" required>
                </div>

                <!-- Modele -->
                <div class="mb-3">
                    <label class="form-label">Modele</label>
                    <input type="text" name="modele" class="form-control"
                           value="<?php echo $dataS['modele']; ?>" required>
                </div>

                <!-- Couleur -->
                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <input type="text" name="couleur" class="form-control"
                           value="<?php echo $dataS['couleur']; ?>" required>
                </div>

                <!-- Materiau -->
                <div class="mb-3">
                    <label class="form-label">Materiau</label>
                    <input type="text" name="materiau" class="form-control"
                           value="<?php echo $dataS['materiau']; ?>" required>
                </div>

                <!-- Genre -->
                <div class="mb-3">
                    <label class="form-label">Genre</label>
                    <input type="text" name="genre" class="form-control"
                           value="<?php echo $dataS['genre']; ?>" required>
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

                <!-- Marque -->
                <div class="mb-3">
                    <label class="form-label">Marque (ID)</label>
                    <input type="text" name="idmarque" class="form-control"
                           value="<?php echo $dataS['idmarque']; ?>" required>
                </div>

                <!-- Fournisseur -->
                <div class="mb-3">
                    <label class="form-label">Fournisseur (ID)</label>
                    <input type="text" name="idfournisseur" class="form-control"
                           value="<?php echo $dataS['idfournisseur']; ?>" required>
                </div>

                <!-- Categorie -->
                <div class="mb-3">
                    <label class="form-label">Categorie (ID)</label>
                    <input type="text" name="idcategorie" class="form-control"
                           value="<?php echo $dataS['idcategorie']; ?>" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                           value="<?php echo $dataS['description']; ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="monture_list.php" class="btn btn-secondary">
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