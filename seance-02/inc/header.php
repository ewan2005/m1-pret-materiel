<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title><?= e($titrePage) ?></title>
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
                    <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                        href="index.php" <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
                    <a class="nav-link <?= $pageActive === 'equipements' ? 'active' : '' ?>"
                        href="liste.php" <?= $pageActive === 'equipements' ? 'aria-current="page"' : '' ?>>Équipements</a>
                    <a class="nav-link <?= $pageActive === 'pret' ? 'active' : '' ?>"
                        href="formulaire.php" <?= $pageActive === 'pret' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
                </div>
            </div>
        </div>
    </nav>
</header>
<main class="container my-5">