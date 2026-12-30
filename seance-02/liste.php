<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$research = $_GET['research'] ?? '';

// Préparer la requête SQL
$sql = "SELECT * FROM equipements
        WHERE designation LIKE :research
        ORDER BY reference";

$stmt = $pdo->prepare($sql);

// Associer le paramètre à la valeur recherchée
$stmt->execute([
    'research' => '%' . $research . '%'
]);

// Récupérer les résultats
$equipements = $stmt->fetchAll();

$couleurs = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
];

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
    <form action="liste.php" method="get" class="row g-2 mb-4" role="search">
      <div class="col">
        <label for="research" class="visually-hidden">Rechercher un équipement</label>
        <input type="search" class="form-control" id="research" name="research"
               value="<?= e($research) ?>" placeholder="Désignation ou référence">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">Aucun équipement</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge rounded-pill text-bg-<?= $couleurs[$eq['etat']] ?? 'secondary' ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
