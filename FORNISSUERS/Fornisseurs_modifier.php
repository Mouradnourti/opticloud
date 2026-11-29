<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "select * from  fournisseur where idfournisseur = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier Fornisseur</title>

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
                <i class="bi bi-pencil-square"></i> Modifier Fornisseur 
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="fournisseur_update.php">

                <!-- ID fournisseur -->
                <div class="mb-3">
                    <label class="form-label">ID Fornisseur</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-hash"></i>
                        </span>
                        <input type="text" 
                               name="idfournisseur" 
                               class="form-control"
                               value="<?php echo $dataS['idfournisseur']; ?>" 
                               >
                    </div>
                </div>

                <!-- Champ caché -->
                <input type="hidden" 
                       name="id" 
                       value="<?php echo $dataS['idfournisseur']; ?>">

                <!-- NOM fournisseur -->
                <div class="mb-3">
                    <label class="form-label">Nom fournisseur</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="nom" 
                               class="form-control"
                               value="<?php echo $dataS['nom']; ?>" 
                               required>
                    </div>
                </div>


                 <!-- responsable -->
                <div class="mb-3">
                    <label class="form-label">responsable</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="responsable" 
                               class="form-control"
                               value="<?php echo $dataS['responsable']; ?>" 
                               required>
                    </div>
                </div>



                 <!-- adresse -->
                <div class="mb-3">
                    <label class="form-label">adresse</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="adresse" 
                               class="form-control"
                               value="<?php echo $dataS['adresse']; ?>" 
                               required>
                    </div>
                </div>


                 <!-- ville -->
                <div class="mb-3">
                    <label class="form-label">ville</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="ville" 
                               class="form-control"
                               value="<?php echo $dataS['ville']; ?>" 
                               required>
                    </div>
                </div>



                 <!-- telephone -->
                <div class="mb-3">
                    <label class="form-label">telephone</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="telephone" 
                               class="form-control"
                               value="<?php echo $dataS['telephone']; ?>" 
                               required>
                    </div>
                </div>



                 <!-- email -->
                <div class="mb-3">
                    <label class="form-label">email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="email" 
                               class="form-control"
                               value="<?php echo $dataS['email']; ?>" 
                               required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="Fornisseurs_list.php" class="btn btn-secondary">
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