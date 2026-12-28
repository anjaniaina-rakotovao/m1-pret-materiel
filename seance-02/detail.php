<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();

    $id_produit = $_GET['id'];
    $stmtproduit = $pdo ->prepare('select * from equipements where id = :id');
    $stmtproduit->execute(['id' => $id_produit]);
    $produit = $stmtproduit->fetch();

    
if (!$produit) {
    http_response_code(404);
    echo "Erreur 404 : équipement introuvable. identifiant invalide ou inexistant";
    exit;
}

    $stmtliste_pret = $pdo ->prepare('select * from prets where equipement_id = :id ORDER BY date_sortie desc');
    $stmtliste_pret->execute(['id' => $id_produit]);
    $liste_pret = $stmtliste_pret->fetchAll();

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
                                <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <main class="container">
        <h2>Détail matériel</h2>
        <a href="liste.php">retour à la liste</a>
            <p><?= e($produit['reference']) ?> . <?= e($produit['designation']) ?> . <?= e($produit['etat']) ?></p>
            <form action="formulaire.php" method="get">
            <?php if ($produit['etat'] == 'Disponible') : ?>
                <input type="hidden" name="equipement" value="<?= (int) $produit['id'] ?>">
                <button type="submit">Emprunter</button>
            <?php endif; ?>
            </form>
            <p>Historique des prêts</p>
            <ul>
                <?php foreach($liste_pret as $pret) : ?>
                <li> <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?> </li>
                <?php endforeach;?>
            </ul>
    </main>
    <footer class="border-top mt-5 py-3 text-center text-body-secondary">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const params = new URLSearchParams(window.location.search);
        const reference = params.get("reference");
        const designation = params.get("designation");
        const etat = params.get("etat");
        const classe = params.get("classe");


        document.getElementById("reference").textContent = reference;
        document.getElementById("designation").textContent = designation;
        document.getElementById("etat").textContent = etat;
        document.getElementById("etat").classList.add(...classe.split(" "));
    </script>
</body>

</html>