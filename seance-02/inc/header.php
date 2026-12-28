<?php
$page = basename($_SERVER['PHP_SELF']);
?>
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
                                <a class="nav-link <?= $page === 'liste.php' ? 'active' : '' ?>" href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $page === 'formulaire.php' ? 'active' : '' ?>" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
       </header> 
 