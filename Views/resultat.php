<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

//Redirection vers la page de connexion si l'user ne l'est pas.
if (!isset($_SESSION['user'])) {
    $_SESSION['error_message'] = "Veuillez vous connecté.";
    header('location: ../Views/connexion.php');
    exit();
}

//Connexion a la base de donnée
require_once("../Config/config.php");
require_once("../Class/candidature.php");
require_once("../Class/users.php");

// Recuperation du scrutin en cours 
$id_scrutin = isset($_GET['id_scrutin']) ? $_GET['id_scrutin'] : null;

$sql = $conn->prepare("SELECT u.nom, u.prenom, COUNT(v.id_vote) as total 
    FROM vote v
    JOIN candidature c ON v.id_candidature = c.id_candidature
    JOIN users u ON c.id_user = u.id_user
    WHERE v.id_scrutin = ?
    GROUP BY c.id_candidature
    ORDER BY total DESC ");
$sql->execute([$id_scrutin]);
$resultats = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Résultats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/Css/resultat.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="../index.php">
                <img src="../Assets/img/logo-IAM.png" width="60">
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') { ?>

                        <li class="nav-item>">
                            <a class="nav-link" href="../Views/admin.php">Espace admin</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="../Views/dashboard.php">Dashboard</a>
                        </li>
                        
                    <?php } ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/scrutins.php">Scrutins</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-3" href="../deconnexion.php">Déconnexion</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <h2 class="text-center mt-4">📊 Résultats des votes</h2>

    <div class="result-container">

        <table class="result-table">
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Votes</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($resultats as $index => $r) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($r['nom']) ?></td>
                        <td><?= htmlspecialchars($r['prenom']) ?></td>
                        <td><?= $r['total'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

    <div class="footer">

        <!-- FOOTER -->
        <footer class="text-center mt-5 p-4">
            <p>© 2026 IAM - Plateforme de vote étudiant</p>
        </footer>

    </div>

</body>

</html>