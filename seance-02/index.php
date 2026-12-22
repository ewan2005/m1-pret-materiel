<?php
require __DIR__ . '/inc/db.php';

$titrePage = 'Accueil | Prêt de matériel';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>
<h1>Gestion du prêt de matériel</h1>
<p>Consultez les équipements ou enregistrez un nouveau prêt.</p>
<a class="btn btn-primary" href="liste.php">Voir les équipements</a>
<a class="btn btn-outline-primary" href="formulaire.php">Nouveau prêt</a>
<?php require __DIR__ . '/inc/footer.php'; ?>
