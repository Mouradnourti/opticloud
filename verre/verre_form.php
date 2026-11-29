<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter Verre</title>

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
                <i class="bi bi-box"></i> Ajouter Verre
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="verre_add.php">

                <!-- Code verre -->
                <div class="mb-3">
                    <label class="form-label">Code Verre</label>
                    <input type="text" name="code_verre" class="form-control" required>
                </div>

                <!-- Nom -->
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label class="form-label">Type Verre</label>
                    <input type="text" name="type_verre" class="form-control" required>
                </div>

                <!-- Indice -->
                <div class="mb-3">
                    <label class="form-label">Indice</label>
                    <input type="text" name="indice" class="form-control" required>
                </div>

                <!-- Traitement -->
                <div class="mb-3">
                    <label class="form-label">Traitement</label>
                    <input type="text" name="traitement" class="form-control" required>
                </div>

                <!-- Prix -->
                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" name="prix" class="form-control" required>
                </div>

                <!-- Fournisseur -->
                <div class="mb-3">
                    <label class="form-label">Code Fournisseur</label>
                    <input type="text" name="code_fournisseur" class="form-control" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <!-- Buttons -->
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