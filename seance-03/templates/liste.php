<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$designation = trim($_GET['designation'] ?? '');
$etat = $_GET['etat'] ?? '';

$conditions = [];
$parametres = [];

if ($designation !== '') {
    $conditions[] = 'designation LIKE ?';
    $parametres[] = '%' . $designation . '%';
}

if (in_array($etat, ['Disponible', 'Prêté', 'En panne'], true)) {
    $conditions[] = 'etat = ?';
    $parametres[] = $etat;
}

$sql = 'SELECT * FROM equipements';

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY reference';

$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$equipements = $requete->fetchAll();

$titrePage = 'Équipements | Prêt de matériel';
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>
    <h2 class="mb-4">Équipements</h2>

    <form method="get" action="liste.php" class="row g-2 mb-4">
        <div class="col-md-5">
            <label for="designation" class="form-label">Désignation</label>
            <input class="form-control" id="designation" name="designation"
                   value="<?= e($designation) ?>">
        </div>

        <div class="col-md-5">
            <label for="etat" class="form-label">État</label>
            <select class="form-select" id="etat" name="etat">
                <option value="">Tous les états</option>
                <option value="Disponible" <?= $etat === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="Prêté" <?= $etat === 'Prêté' ? 'selected' : '' ?>>Prêté</option>
                <option value="En panne" <?= $etat === 'En panne' ? 'selected' : '' ?>>En panne</option>
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary" type="submit">Rechercher</button>
        </div>
    </form>

    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        <?php if (empty($equipements)): ?>
          <tr><td colspan="4" class="text-center">Aucun équipement</td></tr>
        <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td>
              <?php
              $couleur = 'secondary';

              if ($eq['etat'] === 'Disponible') {
                  $couleur = 'success';
              } elseif ($eq['etat'] === 'Prêté') {
                  $couleur = 'warning';
              } elseif ($eq['etat'] === 'En panne') {
                  $couleur = 'danger';
              }
              ?>
              <span class="badge text-bg-<?= $couleur ?>">
                <?= e($eq['etat']) ?>
              </span>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
<?php require __DIR__ . '/inc/footer.php'; ?>