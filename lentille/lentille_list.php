<?php
require("../connexion.php");

$r = "select * from lentille";
$res = mysqli_query($con, $r);

if (!$res) {
    die("Erreur SQL : " . mysqli_error($con));
}

$nombre = mysqli_num_rows($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des lentilles</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            font-family: "Segoe UI", Arial, sans-serif;
            color: #0f172a;
        }

        .page-wrapper {
            width: 96%;
            margin: 45px auto;
        }

        .hero-card {
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
            color: white;
            border-radius: 25px;
            padding: 45px 50px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .hero-card::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(56, 189, 248, 0.18);
            right: -70px;
            top: -80px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .hero-icon {
            width: 85px;
            height: 85px;
            min-width: 85px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            border: 2px solid rgba(255,255,255,0.35);
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 25px;
            font-size: 40px;
            color: white;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
        }

        .hero-text {
            display: flex;
            flex-direction: column;
        }

        .hero-card h2 {
            font-weight: 800;
            font-size: 40px;
            margin-bottom: 10px;
        }

        .hero-card p {
            color: #dbeafe;
            font-size: 18px;
            margin-bottom: 0;
        }

        .main-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.10);
            overflow: hidden;
        }

        .main-card-header {
            background: white;
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-card-header h4 {
            font-weight: 800;
            margin-bottom: 5px;
            color: #0f172a;
        }

        .main-card-header small {
            color: #64748b;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-add-custom {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 10px 16px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
            transition: 0.25s;
        }

        .btn-print-custom {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 10px 16px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.25);
            transition: 0.25s;
        }

        .btn-add-custom:hover,
        .btn-print-custom:hover {
            transform: translateY(-3px);
            color: white;
        }

        .stat-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .stat-box p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .stat-box h3 {
            margin: 0;
            font-weight: 800;
            color: #0f172a;
        }

        .table-container {
            border-radius: 18px;
            overflow: auto;
            border: 1px solid #e2e8f0;
            max-height: 650px;
        }

        .custom-table {
            margin-bottom: 0;
            min-width: 1650px;
        }

        .custom-table thead th {
            background: #0f172a;
            color: white;
            padding: 16px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 3;
        }

        .custom-table tbody td {
            padding: 16px 14px;
            vertical-align: middle;
            border-color: #e2e8f0;
            font-size: 14px;
            background: white;
        }

        .custom-table tbody tr {
            transition: 0.25s;
        }

        .custom-table tbody tr:hover td {
            background: #eff6ff;
        }

        .actions-header {
            position: sticky !important;
            right: 0;
            z-index: 6 !important;
            background: #0f172a !important;
            box-shadow: -8px 0 15px rgba(15, 23, 42, 0.15);
        }

        .actions-cell {
            position: sticky;
            right: 0;
            z-index: 5;
            background: white !important;
            box-shadow: -8px 0 15px rgba(15, 23, 42, 0.08);
            min-width: 140px;
        }

        .custom-table tbody tr:hover .actions-cell {
            background: #eff6ff !important;
        }

        .id-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 13px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
        }

        .lens-name {
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
        }

        .lens-sub {
            font-size: 13px;
            color: #64748b;
        }

        .badge-type {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 11px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            white-space: nowrap;
        }

        .badge-stock {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 11px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            white-space: nowrap;
        }

        .price-pill {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 11px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 13px;
            white-space: nowrap;
        }

        .info-text {
            color: #334155;
            font-size: 14px;
            white-space: nowrap;
        }

        .description-cell {
            max-width: 220px;
            color: #475569;
            font-size: 14px;
        }

        .action-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            margin: 2px;
            transition: 0.25s;
        }

        .edit-btn {
            background: #16a34a;
        }

        .delete-btn {
            background: #dc2626;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 45px;
            color: #94a3b8;
            margin-bottom: 15px;
        }

        @media(max-width: 768px) {
            .page-wrapper {
                width: 95%;
                margin-top: 25px;
            }

            .hero-card {
                padding: 30px;
            }

            .hero-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .hero-card h2 {
                font-size: 30px;
            }

            .hero-card p {
                font-size: 16px;
            }

            .main-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .header-actions {
                width: 100%;
            }

            .btn-add-custom,
            .btn-print-custom {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="hero-card">
        <div class="hero-content">

            <div class="hero-icon">
                <i class="bi bi-circle"></i>
            </div>

            <div class="hero-text">
                <h2>Gestion des lentilles</h2>

                <p>
                    Gérez les lentilles, corrections, matériaux, couleurs, prix et stock disponible.
                </p>
            </div>

        </div>
    </div>

    <div class="card main-card">

        <div class="main-card-header">
            <div>
                <h4 class="mb-0">
                    <i class="bi bi-list-ul text-primary"></i>
                    Liste des lentilles
                </h4>
                <small>Consultez, modifiez ou supprimez les lentilles existantes.</small>
            </div>

            <div class="header-actions">
                <a href="ajouter_form.php" class="btn-add-custom">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>

                <a href="lentille_print.php" class="btn-print-custom">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>

        <div class="card-body p-4">

            <div class="stat-box">
                <div class="stat-icon">
                    <i class="bi bi-eye"></i>
                </div>

                <div>
                    <p>Nombre de lentilles</p>
                    <h3><?php echo $nombre; ?></h3>
                </div>
            </div>

            <div class="table-responsive table-container">
                <table class="table custom-table align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Marque</th>
                            <th>Type</th>
                            <th>Matériau</th>
                            <th>Correction</th>
                            <th>Couleur</th>
                            <th>Diamètre</th>
                            <th>Rayon</th>
                            <th>Puissance min</th>
                            <th>Puissance max</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Fournisseur</th>
                            <th>Description</th>
                            <th width="140" class="actions-header">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($nombre > 0) { ?>

                            <?php while ($dataS = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="id-pill">
                                            <i class="bi bi-hash"></i>
                                            <?php echo $dataS['idlentille']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="lens-name">
                                            <?php echo $dataS['nom']; ?>
                                        </div>

                                        <div class="lens-sub">
                                            Lentille optique
                                        </div>
                                    </td>

                                    <td>
                                        <span class="info-text">
                                            <?php echo $dataS['marque']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge-type">
                                            <?php echo $dataS['type']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="info-text">
                                            <?php echo $dataS['materiau']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="info-text">
                                            <?php echo $dataS['correction']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="info-text">
                                            <?php echo $dataS['couleur']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="info-text">
                                            <?php echo $dataS['diametre']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="info-text">
                                            <?php echo $dataS['rayon_courbure']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="info-text">
                                            <?php echo $dataS['puissance_min']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="info-text">
                                            <?php echo $dataS['puissance_max']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="price-pill">
                                            <?php echo $dataS['prix']; ?> DH
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge-stock">
                                            <?php echo $dataS['stock']; ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="id-pill">
                                            <?php echo $dataS['idfournisseur']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="description-cell">
                                            <?php echo $dataS['description']; ?>
                                        </div>
                                    </td>

                                    <td class="text-center actions-cell">

                                        <a href="lentille_modifier.php?id=<?php echo $dataS['idlentille']; ?>" 
                                           class="action-btn edit-btn"
                                           title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="lentille_confirm.php?id=<?php echo $dataS['idlentille']; ?>" 
                                           class="action-btn delete-btn"
                                           title="Supprimer"
                                           onclick="return confirm('Confirmer la suppression ?');">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </td>
                                </tr>
                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="16">
                                    <div class="empty-state">
                                        <i class="bi bi-eye-slash"></i>
                                        <h5>Aucune lentille trouvée</h5>
                                        <p>Commencez par ajouter une nouvelle lentille.</p>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>

<?php
mysqli_close($con);
?>