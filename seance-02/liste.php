<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$titrePage = 'Équipements | Prêt de matériel';
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>
    <h2 class="mb-4">Équipements</h2>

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