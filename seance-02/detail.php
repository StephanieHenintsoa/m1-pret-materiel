
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// 1. Récupérer et valider l'identifiant depuis l'URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

// 2. Récupérer les informations de l'équipement
$request = $pdo->prepare(
    "SELECT id, reference, designation, etat FROM equipements WHERE id = :id"
);

$request->execute(['id' => $id]);

$equipement = $request->fetch();

// Vérifier si l'équipement existe
if (!$equipement) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

// 3. Select :Historique des prêts du plus récent
$request = $pdo->prepare(
    "SELECT emprunteur, date_sortie, date_retour_prevue,date_retour_effective FROM prets
     WHERE equipement_id = :id
     ORDER BY date_sortie DESC"
);

$request->execute(['id' => $id]);

$prets = $request->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($equipement['reference']) ?> | Prêt de matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <script src="js/theme.js"></script>
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-md bg-dark border-bottom"
             data-bs-theme="dark"
             aria-label="Navigation principale">

            <div class="container">

                <a class="navbar-brand" href="index.html">
                    Prêt de matériel
                </a>

                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#menu"
                        aria-controls="menu"
                        aria-expanded="false"
                        aria-label="Afficher le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link active"
                               aria-current="page"
                               href="liste.php">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>

                    </ul>

                    <button type="button"
                            class="btn btn-sm btn-outline-light ms-md-3"
                            id="bascule-theme">
                        Thème sombre
                    </button>

                </div>

            </div>
        </nav>
    </header>

    <main class="container my-4">

        <p>
            <a href="liste.php">&larr; Retour à la liste</a>
        </p>

        <!-- Informations de l'équipement -->
        <div class="card mb-4">

            <div class="card-body">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">

                    <h1 class="card-title h4 mb-0">
                        <?= e($equipement['reference']) ?>
                        ·
                        <?= e($equipement['designation']) ?>
                    </h1>

                    <span class="badge rounded-pill text-bg-secondary">
                        <?= e($equipement['etat']) ?>
                    </span>

                </div>

                <!-- Afficher le bouton uniquement si disponible -->
                <?php if ($equipement['etat'] === 'Disponible'): ?>

                    <a class="btn btn-primary"
                       href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">
                        Emprunter
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- Historique des prêts -->
        <h2 class="h5">Historique des prêts</h2>

        <?php if (!empty($prets)): ?>

            <ul>

                <?php foreach ($prets as $pret): ?>

                    <li>

                        <?= e($pret['emprunteur']) ?>
                        ·
                        <?= e($pret['date_sortie']) ?>

                        &rarr;

                        <?php if ($pret['date_retour_effective'] !== null): ?>

                            <?= e($pret['date_retour_effective']) ?>

                        <?php else: ?>

                            <span class="text-body-secondary">
                                Retour non effectué
                            </span>

                        <?php endif; ?>

                    </li>

                <?php endforeach; ?>

            </ul>

        <?php else: ?>

            <p class="text-body-secondary">
                Aucun prêt enregistré pour cet équipement.
            </p>

        <?php endif; ?>

    </main>

    <footer class="container border-top py-3 text-center text-body-secondary small">

        <p class="mb-0">© 2026 ITUniversity</p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
