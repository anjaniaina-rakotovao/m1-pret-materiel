<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <header>
        <h1 class="container py-3">Prêt de matériel</h1>
        <nav class="navbar navbar-expand-lg ">
            <div class="container">
                <a class="navbar-brand" href="index.php">marque</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNavMenu"
                    aria-controls="navbarNavMenu" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarNavMenu"
                    aria-labelledby="navbarNavMenuLabel">

                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="navbarNavMenuLabel">Menu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body">
                        <ul class="navbar-nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link active" href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button id="theme">mode sombre</button>

            </div>
        </nav>
    </header>

    <main class="container">
        <h2>Équipements</h2>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <tbody>
                <?php if (empty($equipements)): ?>

                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Aucun équipement
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= htmlspecialchars($eq['reference']) ?></td>
                            <td><?= htmlspecialchars($eq['designation']) ?></td>
                            <td>
                                <?php
                                if ($eq['etat'] == 'Disponible') {
                                    $couleur = 'bg-success';
                                } elseif ($eq['etat'] == 'Prêté') {
                                    $couleur = 'bg-warning text-dark';
                                } elseif ($eq['etat'] == 'En panne') {
                                    $couleur = 'bg-danger';
                                } else {
                                    $couleur = 'bg-secondary';
                                }
                                ?>
                                <span class="badge <?= $couleur ?>">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <footer class="border-top mt-5 py-3 text-center text-body-secondary">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bouton = document.getElementById("theme");
        bouton.addEventListener("click", function () {
            const themeActual = document.documentElement.getAttribute("data-bs-theme");
            if (themeActual === "dark") {
                document.documentElement.setAttribute("data-bs-theme", "light");
                bouton.textContent = "Mode sombre";
                bouton.className = "btn btn-dark";
            } else {
                document.documentElement.setAttribute("data-bs-theme", "dark");
                bouton.textContent = "Mode clair";
                bouton.className = "btn btn-light";
            }
        })
    </script>
</body>

</html>