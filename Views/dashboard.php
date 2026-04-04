<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("../Config/config.php");

// sécurité admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
/**************** STATISTIQUES ******************/

// Users
$users = $conn->query("SELECT COUNT(*) AS total_users FROM users")->fetch(PDO::FETCH_ASSOC);

// Scrutins
$scrutins = $conn->query("SELECT COUNT(*) AS total_scrutins FROM scrutin")->fetch(PDO::FETCH_ASSOC);

// Votes
$votes = $conn->query("SELECT COUNT(*) AS total_votes FROM vote")->fetch(PDO::FETCH_ASSOC);

// Candidatures
$candidatures = $conn->query("SELECT COUNT(*) AS total_candidatures FROM candidature")->fetch(PDO::FETCH_ASSOC);

/**************** ACTIVITÉS RÉCENTES ******************/
$activities = $conn->query("SELECT u.nom, u.prenom, v.date_vote
FROM vote v
JOIN users u ON v.id_user = u.id_user
ORDER BY v.date_vote DESC
LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Dashboard" content="Page de dashboard pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/dashboard.css">
    <title>Page de Dashboard</title>
</head>

<body>
    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="side-bar" style="width: 250px; min-height:100vh;">
            <h3>Admin</h3>
            <ul class="nav flex-column">
                <li><a href="../index.php" class="nav-link">Accueil</a></li>
                <li><a href="admin.php" class="nav-link">Gestion</a></li>
                <li><a href="scrutins.php" class="nav-link">Scrutins</a></li>
                <li><a href="../deconnexion.php" class="nav-link">Déconnexion</a></li>
            </ul>
        </div>

        <!-- MAIN -->
        <div class="container-main">

            <h1>Tableau de bord</h1>
            <p>Bienvenue <?= $_SESSION['user']['prenom'] ?></p>

            <!-- CARDS -->
            <div class="row">

                <div class="col-md-3">
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <h5>Utilisateurs</h5>
                            <h2><?= $users['total_users'] ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <h5>Votes</h5>
                            <h2><?= $votes['total_votes'] ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <h5>Scrutins</h5>
                            <h2><?= $scrutins['total_scrutins'] ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <h5>Candidats</h5>
                            <h2><?= $candidatures['total_candidatures'] ?></h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ACTIVITÉS -->
            <h2 class="mt-5">Activités récentes</h2>

            <table class="table table-striped shadow">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Action</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($activities as $a): ?>
                        <tr>
                            <td><?= $a['prenom'] . " " . $a['nom'] ?></td>
                            <td>Vote</td>
                            <td><?= $a['date_vote'] ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>