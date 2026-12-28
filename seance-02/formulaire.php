<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements WHERE etat= "Disponible" ORDER BY reference')->fetchAll();

$equipementid = $_GET['equipement'] ?? null;
$equipementpreselectionneanswer = false;
if ($equipementid !== null) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $equipementid]);

    $equipementpreselectionneanswer = $stmt->fetch();
}
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipementid = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = $_POST['remarques'] ?? '';


    if ($nom === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }

    if ($date_retour === '') {
        $erreurs[] = "La date de retour est obligatoire.";
    }
    if ($date_sortie !== '' && $date_retour !== '') {
        if ($date_retour < $date_sortie) {
            $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
        }
    }
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)');
            $stmt->execute(['id' => $equipementid, 'emprunteur' => $nom, 'email' => $email, 'date_sortie' => $date_sortie, 'date_retour_prevue' => $date_retour, 'remarques' => $remarques]);

            $stmt = $pdo->prepare('UPDATE equipements SET etat = "Prêté" WHERE id = :id');
            $stmt->execute(['id' => $equipementid]);

            $pdo->commit();
            header('Location: detail.php?id=' . (int) $equipementid);
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}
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
        <nav class="navbar navbar-expand-lg">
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
                                <a class="nav-link" href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <main class="container">
        <h2>Nouveau prêt</h2>
        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="" method="post">

            <label for="emprunteur">Nom de l'emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= !empty($erreurs) ? e($nom) : '' ?>" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= !empty($erreurs) ? e($email) : '' ?>" required>

            <label for="equipement">Équipement</label>

            <select id="equipement" name="equipement" class="form-control" required>

                <?php if ($equipementpreselectionneanswer): ?>

                    <option value="<?= (int) $equipementpreselectionneanswer['id'] ?>" selected>
                        <?= e($equipementpreselectionneanswer['designation']) ?>
                    </option>

                <?php elseif (empty($equipements)): ?>

                    <option value="">Aucun équipement disponible</option>

                <?php else: ?>

                    <option value="">Choisir un équipement</option>

                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>"
                            <?= !empty($erreurs)  && $equipementid == $eq['id'] ? 'selected' : '' ?>>
                            <?= e($eq['designation']) ?>
                        </option>
                    <?php endforeach; ?>

                <?php endif; ?>

            </select>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= !empty($erreurs) ? e($date_sortie) : '' ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= !empty($erreurs) ? e($date_retour) : '' ?>" required>
                </div>
            </div>

            <label for="remarques">Remarques</label>
            <textarea id="remarques" name="remarques" rows="3" class="form-control"> <?= !empty($erreurs) ? e($remarques) : '' ?> </textarea>

            <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
        </form>
    </main>
    <footer class="border-top mt-5 py-3 text-center text-body-secondary">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>