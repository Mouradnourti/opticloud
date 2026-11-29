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
    <title>Confirmation Suppression</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto border-danger">
        
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i> Confirmation de suppression
            </h4>
        </div>

        <div class="card-body">

            <div class="alert alert-warning">
                <i class="bi bi-info-circle"></i>
                Vous êtes sur le point de supprimer cette monture.
            </div>

            <!-- ID Monture -->
            <div class="mb-3">
                <label class="form-label fw-bold">ID Monture</label>
                <input type="text" 
                       class="form-control" 
                       value="<?php echo $dataS['idmonture']; ?>" 
                       disabled>
            </div>

            <!-- Modele -->
            <div class="mb-3">
                <label class="form-label fw-bold">Modele</label>
                <input type="text" 
                       class="form-control" 
                       value="<?php echo $dataS['modele']; ?>" 
                       disabled>
            </div>

            <div class="d-flex justify-content-between mt-4">
                
                <a href="monture_delete.php?id=<?php echo $id; ?>" 
                   class="btn btn-danger">
                    <i class="bi bi-trash"></i> Oui, Supprimer
                </a>

                <a href="monture_list.php" 
                   class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>

            </div>

        </div>
    </div>

</div>

</body>
</html>

<?php
mysqli_close($con);
?>