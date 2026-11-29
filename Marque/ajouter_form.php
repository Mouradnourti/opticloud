<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter marque</title>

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
                <i class="bi bi-building"></i> Formulaire marque
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="marque_add.php">

                <div class="mb-3">
                    <label class="form-label">ID marque</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-hash"></i>
                        </span>
                        <input type="text" name="idmarque" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">NOM Marque</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">pays</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="pays" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">description</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" name="description" class="form-control" required>
                    </div>
                </div>

               

                <div class="d-flex justify-content-between">
                    <a href="marque_list.php" class="btn btn-secondary">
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