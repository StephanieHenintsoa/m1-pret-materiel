<?php
// Partie commune du haut de page.
// À définir avant le require :
//   $titre      : titre de la page (onglet du navigateur)
//   $pageActive : lien actif du menu, 'liste' ou 'formulaire'
$titre = $titre ?? 'Accueil';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <script src="js/theme.js"></script>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-dark border-bottom" data-bs-theme="dark" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link<?= $pageActive === 'liste' ? ' active" aria-current="page' : '' ?>" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link<?= $pageActive === 'formulaire' ? ' active" aria-current="page' : '' ?>" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
          <button type="button" class="btn btn-sm btn-outline-light ms-md-3" id="bascule-theme">Thème sombre</button>
        </div>
      </div>
    </nav>
  </header>
