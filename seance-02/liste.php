<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$recherchedesignation = $_GET['recherchedesignation'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
$stmt->execute(['recherche' => '%' . $recherchedesignation . '%']);
$equipements = $stmt->fetchAll();
// $equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$recherchedesignation%' ORDER BY reference")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php require __DIR__ . '/inc/header.php'; ?>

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
                <tr>
                    <th></th>
                    <th>
                        <div class="input-group">
                            <form action="" method="get">
                                <input type="text" class="form-control" placeholder="Rechercher" aria-label="Rechercher" name="recherchedesignation" id="recherchedesignation">
                                <button class="btn btn-outline-secondary" type="submit" id="rechercher">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>
                    </th>
                    <th></th>
                    <th></th>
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

    <?php require __DIR__ . '/inc/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bouton = document.getElementById("theme");
        bouton.addEventListener("click", function() {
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