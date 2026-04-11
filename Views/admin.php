<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

//Connexion a la base de donnée
require_once("../Config/config.php");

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

// Récupérer les scrutins pour la liste déroulante
$scrutinsStmt = $conn->query("SELECT id_scrutin, titre FROM scrutin");
$scrutins = $scrutinsStmt->fetchAll(PDO::FETCH_ASSOC);

// Récuperer les utilisateurs pour liste deroulante
$usersStmt = $conn->query("SELECT id_user, nom, prenom FROM users");
$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les candidatures pour la liste déroulante
$id_scrutin = isset($_POST['id_scrutin']) ? $_POST['id_scrutin'] : $scrutins[0]['id_scrutin']; // Prendre le premier scrutin par défaut
$candidaturesStmt = $conn->prepare("SELECT c.id_candidature, u.nom, u.prenom, s.titre FROM candidature c 
JOIN users u ON c.id_user = u.id_user
JOIN scrutin s ON c.id_scrutin = s.id_scrutin
WHERE s.id_scrutin = ?");
$candidaturesStmt->execute([$id_scrutin]);
$candidatures = $candidaturesStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Administrateur" content="Page d'administration pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/admin.css">
    <title>Page Admin</title>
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
                        <a class="nav-link" href="../Views/scrutins.php">Scrutins</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/dashboard.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-3" href="../deconnexion.php">Déconnexion</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <h1>Espace Admin</h1>

    <!-- FORMULAIRE SCRUTIN -->
    <form method="POST" action="../Features/maker.php">
        <h2>1. Créer un nouveau Scrutin</h2>

        <label>Titre</label>
        <input type="text" name="titre" required>

        <label>Description</label>
        <textarea name="description"></textarea>

        <label>Date de début</label>
        <input type="datetime-local" name="date_debut" required>

        <label>Date de fin</label>
        <input type="datetime-local" name="date_fin" required>

        <button type="submit" name="creer_scrutin">Enregistrer le Scrutin</button>
    </form>

    <!-- FORMULAIRE CANDIDATURE -->
    <form method="POST" enctype="multipart/form-data" action="../Features/maker.php">
        <h2>2. Ajouter un Candidat</h2>

        <label>Choisir le Scrutin</label>
        <select name="id_scrutin" required>
            <?php foreach ($scrutins as $s): ?>
                <option value="<?= $s['id_scrutin'] ?>">
                    <?= htmlspecialchars($s['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Choisir l'ustilisateur</label>
        <select name="id_user">
            <?php foreach ($users as $u): ?>
                <option value="<?= $u['id_user'] ?>">
                    <?= $u['nom'] . " " . $u['prenom'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Programme</label>
        <textarea name="programme"></textarea>

        <label>Photo du candidat</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" name="ajouter_candidat">Ajouter le Candidat</button>
    </form>

    <!-- FORMULAIRE DE SUPPRESSION DE SCRUTIN -->
    <form method="POST" action="../Features/maker.php">
        <h2>3. Supprimer un scrutin</h2>

        <label>Choisir le scrutin</label>
        <select name="id_scrutin" id="">
            <?php foreach ($scrutins as $s): ?>
                <option value="<?= $s['id_scrutin'] ?>">
                    <?= htmlspecialchars($s['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="del_scrutin">Supprimer le scrutin</button>
    </form>

    <!-- FORMULAIRE DE SUPPRESSION DE CANDIDAT -->
    <form method="POST" action="">
        <h2>4. Supprimer un candidat</h2>

        <label>Choisir le scrutin</label>
        <select name="id_scrutin" onchange="this.form.submit()">
            <?php foreach ($scrutins as $s): ?>
                <option value="<?= $s['id_scrutin'] ?>" <?= $id_scrutin == $s['id_scrutin'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
    <form method="POST" action="../Features/maker.php">
        <label>Choisir le candidat</label>
        <select name="id_candidature">
            <?php foreach ($candidatures as $c): ?>
                <option value="<?= $c['id_candidature'] ?>">
                    <?= htmlspecialchars($c['nom'] . " " . $c['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="del_candidat">Supprimer le candidat</button>
    </form>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>