<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Vérifier que la requête utilise POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Récupérer et vérifier l'identifiant du prêt
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Identifiant du prêt invalide.');
}

try {

    // Commencer la transaction
    $pdo->beginTransaction();

    // Récupérer le prêt
    $sql = "SELECT id, equipement_id, date_retour_effective
            FROM prets
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $pret = $stmt->fetch();

    // Vérifier que le prêt existe
    if (!$pret) {
        throw new Exception("Prêt introuvable.");
    }

    // Vérifier que le retour n'a pas déjà été effectué
    if ($pret['date_retour_effective'] !== null) {
        throw new Exception("Ce prêt a déjà été retourné.");
    }

    // Enregistrer la date de retour effective
    $sql = "UPDATE prets SET date_retour_effective = CURRENT_DATE WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    // Remettre l'équipement à l'état Disponible
    $sql = "UPDATE equipements SET etat = 'Disponible' WHERE id = :equipement_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'equipement_id' => $pret['equipement_id']
    ]);

    // Valider la transaction
    $pdo->commit();

    // Retourner à la page de détail
    header('Location: detail.php?id=' . (int) $pret['equipement_id']);
    exit;

} catch (Throwable $e) {

    // Annuler les modifications en cas d'erreur
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);
    exit('Impossible d\'enregistrer le retour : ' . e($e->getMessage()));
}