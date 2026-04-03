<?php
session_start();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Accueil" content="Page d'accueil pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../App_Vote2/Assets/Css/style.css">
    <title>Page d'accueil</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <img src="/App_Vote2/Assets/img/logo-IAM.png" width="60">
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">

                    <?php
                    if (!isset($_SESSION['user'])) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/App_Vote2/Views/connexion.php">Connexion</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/App_Vote2/Views/inscription.php">Inscription</a>
                        </li>

                    <?php } ?>


                    <?php if (isset($_SESSION['user'])) { ?>

                        <?php if ($_SESSION['user']['role'] == 'admin') { ?>

                            <li class="nav-item">
                                <a class="nav-link" href="/App_Vote2/Views/admin.php">Espace Admin</a>
                            </li>

                        <?php } ?>

                        <li class="nav-item">
                            <a class="nav-link" href="/App_Vote2/Views/dashboard.php">Tableau de bord</a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-danger ms-3" href="/App_Vote2/deconnexion.php">Déconnexion</a>
                        </li>

                    <?php } ?>

                </ul>
            </div>

        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero text-center">

        <div class="container">
            <h1 class="mt-5">Plateforme de Vote Étudiant IAM</h1>

            <p class="lead mt-3">
                Participez activement à la vie de votre établissement en élisant vos représentants.
            </p>

            <?php
            if (isset($_SESSION['user'])) {
                ?>
                <a href="/App_Vote2/Views/dashboard.php" class="btn btn-main mt-4">
                    Voter maintenant
                </a>

            <?php } else { ?>

                <a href="/App_Vote2/Views/connexion.php" class="btn btn-main mt-4">
                    Voter maintenant
                </a>

            <?php } ?>
        </div>

    </section>

    <!-- FEATURES -->
    <section class="features text-center mt-5">

        <div class="container">
            <div class="row">

                <div class="col-md-4">
                    <h3>🔒 Sécurisé</h3>
                    <p>Chaque étudiant ne peut voter qu'une seule fois grâce à un système sécurisé.</p>
                </div>

                <div class="col-md-4">
                    <h3>⚡ Rapide</h3>
                    <p>Votez en quelques secondes depuis votre espace personnel.</p>
                </div>

                <div class="col-md-4">
                    <h3>📊 Transparent</h3>
                    <p>Un système fiable garantissant l'intégrité des résultats.</p>
                </div>

            </div>
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>


</body>

</html>