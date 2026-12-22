<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    http_response_code(404);
    echo 'Équipement introuvable.';
    exit;
}

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([$id]);
$equipement = $requete->fetch();

if (!$equipement) {
    http_response_code(404);
    echo 'Équipement introuvable.';
    exit;
}

$requete = $pdo->prepare(
    'SELECT * FROM prets
     WHERE equipement_id = ?
     ORDER BY date_sortie DESC, id DESC'
);
$requete->execute([$id]);
$prets = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Détail équipement | Prêt de matériel</title>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="liste.php">
                Prêt de matériel
            </a>
        </div>
    </nav>
    <main class="container my-5">
        <h1>Détail de l'équipement</h1>

        <p><strong>Référence :</strong> <?= e($equipement['reference']) ?></p>
        <p><strong>Désignation :</strong> <?= e($equipement['designation']) ?></p>
        <p><strong>État :</strong> <?= e($equipement['etat']) ?></p>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary"
               href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">
                Emprunter
            </a>
        <?php endif; ?>

        <a class="btn btn-secondary" href="liste.php">Retour à la liste</a>

        <h2 class="mt-4">Historique des prêts</h2>

        <?php if (!$prets): ?>
            <p>Aucun prêt enregistré.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> —
                        sortie le <?= e($pret['date_sortie']) ?>,
                        retour prévu le <?= e($pret['date_retour_prevue']) ?>

                        <?php if ($pret['date_retour_effective']): ?>
                            , retour effectif le
                            <?= e($pret['date_retour_effective']) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>