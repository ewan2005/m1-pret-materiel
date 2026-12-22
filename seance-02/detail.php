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

        <a class="btn btn-secondary" href="liste.php">
            Retour à la liste
        </a>
        <a class="btn btn-primary" href="formulaire.php">
            Emprunter
        </a>

        <div class="mt-4">
            <p><strong>Référence :</strong> VP-001</p>
            <p><strong>Désignation :</strong> Vidéoprojecteur</p>
            <p><strong>État :</strong> Disponible</p>
            <p><strong>Salle :</strong> B12</p>
            <p><strong>acheté en :</strong> 2023</p>
        </div>

        <h2>Historique des prêts</h2>

        <ul>
            <li>Rakoto — 12/11 au 14/11</li>
            <li>Raso — 03/11 au 05/11</li>
        </ul>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>