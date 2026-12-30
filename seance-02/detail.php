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
    "SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective FROM prets
     WHERE equipement_id = :id
     ORDER BY date_sortie DESC"
);

$request->execute(['id' => $id]);

$prets = $request->fetchAll();

$titre = $equipement['reference'];
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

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
                            <form action="retour.php" method="POST" class="d-inline">

                                <input type="hidden" name="id" value="<?= (int) $pret['id'] ?>">

                                <button type="submit" class="btn btn-sm btn-success">
                                    Enregistrer le retour
                                </button>

                            </form>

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

<?php require __DIR__ . '/inc/footer.php'; ?>
