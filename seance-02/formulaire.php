<?php 
  require __DIR__ . '/inc/db.php';
  $pdo = connecter();
  $request = $pdo->query(
    "SELECT id, reference, designation
     FROM equipements
     WHERE etat = 'Disponible'"
    );
  $equipements = $request->fetchAll();
  $selected_equipement = $_GET['equipement'] ?? '';
  $erreurs = [];
  $emprunteur = '';
  $email = '';
  $dateSortie = '';
  $dateRetour = '';
  $remarques = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour'] ?? '';
    $equipementId = $_POST['equipement'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    $selected_equipement = $equipementId;

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($email === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($dateSortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }

    if ($dateRetour === '') {
      $erreurs[] = "La date de retour est obligatoire.";
    }

    $sortie = false;
    $retour = false;

    if ($dateSortie !== '') {
      $sortie = DateTime::createFromFormat('!Y-m-d', $dateSortie);
      if (!$sortie || $sortie->format('Y-m-d') !== $dateSortie) {
        $erreurs[] = "La date de sortie est invalide.";
        $sortie = false;
      }
    }
    

    if ($dateRetour !== '') {
      $retour = DateTime::createFromFormat('!Y-m-d', $dateRetour);
      if (!$retour || $retour->format('Y-m-d') !== $dateRetour) {
        $erreurs[] = "La date de retour est invalide.";
        $retour = false;
      }
    }

    if ($sortie && $retour && $retour < $sortie) {
      $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    if ($equipementId === '' || !ctype_digit($equipementId)) {
      $erreurs[] = "Veuillez sélectionner un équipement valide.";
    } else {
       // Vérification de l'équipement
        $requete = $pdo->prepare("SELECT id FROM equipements
          WHERE id = :id AND etat = 'Disponible'"
        );
        $requete->execute([':id' => $equipementId]);
        if (!$requete->fetch()) {
            $erreurs[] = "L'équipement sélectionné n'existe pas ou n'est plus disponible.";
        }
    }

if (empty($erreurs)) {
    try {
     
        $pdo->beginTransaction();
        // Sélection de la transaction
        $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");

        $requete->execute([':id' => $equipementId]);

        if (!$requete->fetch()) {
            throw new Exception("Cet équipement n'est plus disponible.");
        }

        // Enregistrer le prêt.
        $requete = $pdo->prepare(
            "INSERT INTO prets (emprunteur,email,equipement_id,date_sortie,date_retour_prevue,remarques)
            VALUES ( :emprunteur, :email, :equipement_id,:date_sortie, :date_retour, :remarques)");

        $requete->execute([
            ':emprunteur' => $emprunteur,
            ':email' => $email,
            ':equipement_id' => $equipementId,
            ':date_sortie' => $dateSortie,
            ':date_retour' => $dateRetour,
            ':remarques' => $remarques
        ]);

        $requete = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
        );

        $requete->execute([
            ':id' => $equipementId
        ]);

        $pdo->commit();

        header('Location: detail.php?id=' . (int) $equipementId);
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $erreurs[] = "Impossible d'enregistrer le prêt : "
            . $e->getMessage();
    }
}
  }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
          <button type="button" class="btn btn-sm btn-outline-light ms-md-3" id="bascule-theme">Thème sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="h2 mb-4">Nouveau prêt</h1>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach ?>
        </ul>
      </div>
    <?php endif ?>
    <form action="formulaire.php" method="post">
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
      </div>

      
     <div class="mb-3">
      <label for="equipement" class="form-select" >Equipement</label>
      <select name="equipement" id="equipement" required>
        <?php foreach ($equipements as $equipement): ?>
          <option value="<?= e((string) $equipement['id']) ?>" <?= (string) $equipement['id'] === $selected_equipement ? 'selected' : '' ?>>
            <?= e($equipement['designation'] ?? $equipement['reference']) ?>
          </option>
        <?php endforeach; ?>

      </select>
      </div>


      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($dateSortie) ?>"required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques)?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="container border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
