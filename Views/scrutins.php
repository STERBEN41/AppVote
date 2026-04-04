<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

//Redirection vers la page de connexion si l'user ne l'est pas.
if (!isset($_SESSION['user'])) {
    $_SESSION['error_message'] = "Veuillez vous connecté.";
    header('location: ../Views/connexion.php');
    exit();
}

//Connexion a la base de donnée
require_once("../Config/config.php");

$id_user = $_SESSION['user']['id_user'];

// récupérer scrutins
$sql = $conn->query("SELECT * FROM scrutin ORDER BY date_debut DESC");
$scrutins = $sql->fetchAll(PDO::FETCH_ASSOC);

// date actuelle
$now = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Scrutin" content="Page de scrutin pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/scrutins.css">
    <title>Page de Scrutin</title>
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
                        <a class="btn btn-danger ms-3" href="../deconnexion.php">Déconnexion</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <h1>Scrutins</h1>

    <p>Bienvenue <?= $_SESSION['user']['prenom'] ?></p>

    <h2>Liste des scrutins</h2>

    <?php foreach ($scrutins as $s): ?>

        <div style="border:1px solid #ccc; padding:10px; margin:10px;">

            <div class="card p-3 mb-3 shadow">
                <h3><?= $s['titre'] ?></h3>
                <p><?= $s['description'] ?></p>
            </div>

            <p>Début : <?= $s['date_debut'] ?></p>
            <p>Fin : <?= $s['date_fin'] ?></p>

            <?php

            if ($now < $s['date_debut']) {
                echo "<p>⏳ Pas encore commencé</p>";
            } elseif ($now > $s['date_fin']) {
                echo "<p>🔒 Terminé</p>";
            } else {
                echo "<p>🟢 En cours</p>";
            }
            ?>


            <?php
            // vérifier si déjà voté
            $check = $conn->prepare("SELECT id_vote FROM vote WHERE id_user = ? AND id_scrutin = ?");
            $check->execute([$id_user, $s['id_scrutin']]);
            $alreadyVoted = $check->rowCount() > 0;
            ?>

            <?php if (!$alreadyVoted): ?>
                <a href="liste.php?id_scrutin=<?= $s['id_scrutin'] ?>">
                    <button>Voter</button>
                </a>
            <?php else: ?>
                <button disabled>Déjà voté</button>
            <?php endif; ?>

            <a href="resultat.php?id_scrutin=<?= $s['id_scrutin'] ?>">
                <button>Voir résultats</button>
            </a>

        </div>

    <?php endforeach; ?>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>