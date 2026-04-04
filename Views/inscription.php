<?php
session_start();

//Afficher les messages d'erreur et de succes
if (isset($_SESSION['error_message'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
    unset($_SESSION['error_message']);
}

if (isset($_SESSION['succes_message'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['succes_message'] . "</div>";
    unset($_SESSION['succes_message']);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Inscription" content="page d'inscription pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/inscription.css">
    <title>Page d'inscription</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="../index.php">
                <img src="../Assets/img/logo-IAM.png" width="60">
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/connexion.php">Connexion</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/inscription.php">Inscription</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <div class="register-box">

        <form action="../Features/auth.php" method="post">
            <h2>Inscription</h2>

            <div class="input-box">
                <input type="text" name="nom" required>
                <label>Nom</label>
            </div>

            <div class="input-box">
                <input type="text" name="prenom" required>
                <label>Prénom</label>
            </div>

            <div class="input-box">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Mot de passe</label>
            </div>

            <div class="input-box">
                <input type="password" name="confirm_password" required>
                <label>Confirmer le mot de passe</label>
            </div>

            <button type="submit">S'inscrire</button>

            <div class="login-link">
                <p>Vous avez déjà un compte ? <a href="connexion.php">Connexion</a></p>
            </div>


        </form>

    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>