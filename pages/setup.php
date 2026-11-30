<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installation · Opti Cloud</title>
<link rel="stylesheet" href="assets/app.css">
</head>
<body class="setup-body">
<div class="setup">
  <span class="brand-mark lg"><?php echo icon('logo', 30); ?></span>
  <h1>Base de données introuvable</h1>
  <p><?php echo h($e->getMessage()); ?></p>
  <ol>
    <li>Démarrez MySQL (WAMP, XAMPP…).</li>
    <li>Importez <code>database/opticloud.sql</code> dans phpMyAdmin (onglet <em>Importer</em>) — la base <code>opticloud</code> est créée avec des données de démonstration.</li>
    <li>Si besoin, adaptez l’utilisateur et le mot de passe dans <code>config.php</code> ou un fichier <code>config.local.php</code>.</li>
  </ol>
  <a class="btn btn-primary" href="index.php">Réessayer</a>
</div>
</body>
</html>
