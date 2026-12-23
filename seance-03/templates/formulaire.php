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
$titrePage = 'Nouveau prêt | Prêt de matériel';
$pageActive = 'pret';
require __DIR__ . '/inc/header.php';
?>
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
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
            </div>

            <button class="btn btn-primary w-100" type="submit">Enregistrer le prêt</button>
        </form>
<?php require __DIR__ . '/inc/footer.php'; ?>