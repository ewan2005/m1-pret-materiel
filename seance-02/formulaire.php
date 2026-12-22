<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$requette = $pdo->prepare("SELECT id, reference, designation FROM equipements WHERE etat = ?");
$requette->execute(['Disponible']);

$equipements = $requette->fetchAll();

$valeurs = [
    'emprunteur' => '',
    'email' => '',
    'equipement' => $_GET['equipement'] ?? '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques' => '',
];

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $valeur) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }

    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $equipementId = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT);

    if (!$equipementId || $equipementId < 1) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    } else {
        $verifier = $pdo->prepare(
            "SELECT id FROM equipements
             WHERE id = ? AND etat = 'Disponible'"
        );
        $verifier->execute([$equipementId]);

        if (!$verifier->fetch()) {
            $erreurs[] = 'Cet équipement n’est pas disponible.';
        }
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $modifier = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = ? AND etat = 'Disponible'"
            );
            $modifier->execute([$equipementId]);

            if ($modifier->rowCount() !== 1) {
                throw new Exception('Cet équipement n’est plus disponible.');
            }

            $ajouter = $pdo->prepare(
                'INSERT INTO prets
                 (equipement_id, emprunteur, email, date_sortie,
                  date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajouter->execute([
                $equipementId,
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'],
            ]);

            $pdo->commit();
            header('Location: detail.php?id=' . $equipementId);
            exit;
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'Impossible d’enregistrer le prêt. Vérifiez que l’équipement est disponible.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">Prêt de matériel</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav ms-auto">
                        <a class="nav-link" href="index.php">Accueil</a>
                        <a class="nav-link" href="liste.php">Équipements</a>
                        <a class="nav-link active" href="formulaire.php" aria-current="page">Nouveau prêt</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <h2>Nouveau prêt</h2>

        <?php if ($erreurs): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="formulaire.php" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement" required>
                    <option value="">Choisir un équipement</option>

                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>"
                            <?= (string) $eq['id'] === (string) $valeurs['equipement'] ? 'selected' : '' ?>>
                            <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?php e($valeurs['remarques']); ?></textarea>
            </div>

            <button class="btn btn-primary w-100" type="submit">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="border-top py-3">
        <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>