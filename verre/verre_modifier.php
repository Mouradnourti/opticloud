<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "select * from verre where code_verre = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier Verre</title>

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
                <i class="bi bi-pencil-square"></i> Modifier Verre 
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="verre_update.php">

                <!-- Code verre -->
                <div class="mb-3">
                    <label class="form-label">Code Verre</label>
                    <input type="text" 
                           name="code_verre" 
                           class="form-control"
                           value="<?php echo $dataS['code_verre']; ?>" readonly>
                </div>

                <!-- Hidden ID -->
                <input type="hidden" 
                       name="id" 
                       value="<?php echo $dataS['code_verre']; ?>">

                <!-- Nom -->
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="<?php echo $dataS['nom']; ?>" required>
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label class="form-label">Type Verre</label>
                    <input type="text" name="type_verre" class="form-control"
                           value="<?php echo $dataS['type_verre']; ?>" required>
                </div>

                <!-- Indice -->
                <div class="mb-3">
                    <label class="form-label">Indice</label>
                    <input type="text" name="indice" class="form-control"
                           value="<?php echo $dataS['indice']; ?>" required>
                </div>

                <!-- Traitement -->
                <div class="mb-3">
                    <label class="form-label">Traitement</label>
                    <input type="text" name="traitement" class="form-control"
                           value="<?php echo $dataS['traitement']; ?>" required>
                </div>

                <!-- Prix -->
                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" name="prix" class="form-control"
                           value="<?php echo $dataS['prix']; ?>" required>
                </div>

                <!-- Fournisseur -->
                <div class="mb-3">
                    <label class="form-label">Code Fournisseur</label>
                    <input type="text" name="code_fournisseur" class="form-control"
                           value="<?php echo $dataS['code_fournisseur']; ?>" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                           value="<?php echo $dataS['description']; ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="verre_list.php" class="btn btn-secondary">
                        Retour
                    </a>

                    <button type="submit" class="btn btn-success">
                        Enregistrer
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