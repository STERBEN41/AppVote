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


// Récuperation de la liste des candidats pour le scrutin en cours
$id_scrutin = isset($_GET['id_scrutin']) ? $_GET['id_scrutin'] : null;
$stmt = $conn->prepare("SELECT c.id_candidature, c.programme, c.photo, u.nom, u.prenom, c.id_scrutin
FROM candidature c 
JOIN users u ON c.id_user = u.id_user WHERE c.id_scrutin = ?");
$stmt->execute([$id_scrutin]);
$listeCandidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Vérification d'unicité de vote pour l'user connecté et le scrutin en cours
$check = $conn->prepare("SELECT id_vote FROM vote WHERE id_user = ? AND id_scrutin = ?");
$check->execute([$_SESSION['user']['id_user'], $id_scrutin]);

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
    <meta name="Liste" content="Page de liste pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/liste.css">
    <title>Page de liste</title>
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

                        <li class="nav-item">
                            <a class="nav-link" href="../Views/admin.php">Espace Admin</a>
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

    <h2>Bienvenue <?= $_SESSION['user']['nom'] ?> <?= $_SESSION['user']['prenom'] ?></h2>

    <div class="candidat-card">

        <?php foreach ($listeCandidats as $c) { ?>

            <div class="card candidat-item" style="width: 18rem;">
                <img src="../Uploads/<?= htmlspecialchars($c['photo']); ?>" class="card-img-top">

                <div class="card-body">
                    <h3><?= htmlspecialchars($c['prenom'] . " " . htmlspecialchars($c['nom'])); ?></h3>
                    <p><?= nl2br(htmlspecialchars($c['programme'])); ?></p>
                    <!-- Vérification d'unicité du vote -->
                    <?php if ($check->rowCount() <= 0) {
                        ; ?>

                        <form action="../Features/voter.php" method="POST">
                            <input type="hidden" name="id_candidature" value="<?= $c['id_candidature']; ?>">
                            <input type="hidden" name="id_scrutin" value="<?= $c['id_scrutin']; ?>">
                            <button class="btn-vote" type="submit">Voter</button>
                        </form>

                    <?php } else { ?>
                        <button class="btn-disabled" disabled>Déjà voté</button>
                    <?php } ?>
                </div>

            </div>

        <?php } ?>


    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>