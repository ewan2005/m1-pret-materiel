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
            <a class="nav-link active" href="liste.php" aria-current="page">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-5">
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
        <tr>
          <td>VP-001</td>
          <td>Vidéoprojecteur</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-002</td>
          <td>Ordinateur portable</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-003</td>
          <td>Écran externe</td>
          <td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-004</td>
          <td>Appareil photo</td>
          <td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer class="border-top py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>