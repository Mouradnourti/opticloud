<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter lentille</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-eye"></i> Formulaire lentille
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="lentille_add.php">

                <div class="mb-3">
                    <label class="form-label">ID lentille</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-hash"></i>
                        </span>
                        <input type="text" name="idlentille" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Marque</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="marque" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="type" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matériau</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="materiau" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correction</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-eye"></i>
                        </span>
                        <input type="text" name="correction" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-palette"></i>
                        </span>
                        <input type="text" name="couleur" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diamètre</label>
                    <input type="text" name="diametre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rayon de courbure</label>
                    <input type="text" name="rayon_courbure" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance min</label>
                    <input type="text" name="puissance_min" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance max</label>
                    <input type="text" name="puissance_max" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" name="prix" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="text" name="stock" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ID fournisseur</label>
                    <input type="text" name="idfournisseur" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control">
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