<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

//Connexion à la base de donnée
require_once("../Config/config.php");

//Redirection vers la page de connexion si l'user ne l'est pas.
if (!isset($_SESSION['user'])) {
    $_SESSION['error_message'] = "Vous devez être connecté pour acceder à cette page.";
    header('location: ../Views/connexion.php');
}

if (!isset($_POST['id_candidature'], $_POST['id_scrutin'])) {
    $_SESSION['error_message'] = "Données invalides ou manquantes.";
    header('location: ../Views/scrutins.php');
    exit();
} else {

    // Récupèration des données du formulaire de vote
    $id_user = $_SESSION['user']['id_user'];
    $id_candidature = $_POST['id_candidature'];
    $id_scrutin = $_POST['id_scrutin'];

    // Verification d'unicite du vote pour un scrutin donné
    $checkVote = $conn->prepare("SELECT id_vote FROM vote WHERE id_user = ? AND id_scrutin = ?");
    $checkVote->execute([$id_user, $id_scrutin]);

    if ($checkVote->rowCount() > 0) {
        $_SESSION['error_message'] = "Vous avez déjà voté.";
        header("Location: ../Views/scrutins.php");
        exit();
    }

    // Verification d'appartenance de la candidature au scrutin
    $checkCandidature = $conn->prepare("SELECT * FROM candidature WHERE id_candidature = ? AND id_scrutin = ?");
    $checkCandidature->execute([$id_candidature, $id_scrutin]);

    if ($checkCandidature->rowCount() == 0) {
        $_SESSION['error_message'] = "Candidature invalide";
        header('location: ../Views/scrutins.php');
        exit();
    }

    // Verification de l'existance du scrutin et de sa validité (date de début et date de fin)
    $requete = $conn->prepare("SELECT * FROM scrutin WHERE id_scrutin = ? AND NOW() BETWEEN date_debut AND date_fin");
    $requete->execute([$id_scrutin]);

    if ($requete->rowCount() == 0) {
        $_SESSION['error_message'] = "Scrutin fermé ou invalide.";
        header('location: ../Views/scrutins.php');
        exit();
    }

    // Début de la Transaction (Sécurité des données)
    $conn->beginTransaction();

    // Insertion du vote dans la DB
    $sql = $conn->prepare("INSERT INTO vote (date_vote, id_user, id_candidature, id_scrutin) VALUES (NOW(), ?, ?, ?)");
    if ($sql->execute([$id_user, $id_candidature, $id_scrutin])) {
        $conn->commit(); // Validation de la transaction
        $_SESSION['succes_message'] = "votre vote a été enregistré avec succès.";
        header("location: ../Views/scrutins.php");
        exit();
    } else {
        $conn->rollBack(); // Annulation de la transaction en cas d'erreur si le reseau est couper par exemple.
        $_SESSION['error_message'] = "Une erreur est survenue lors de l'enregistrement de votre vote. Veuillez reessayer.";
        header("location: ../Views/scrutins.php");
        exit();
    }

}


/** SELECT c.id_candidature, u.nom, COUNT(v.id_vote) as total_votes 
 * FROM candidature c 
 * LEFT JOIN vote v ON c.id_candidature = v.id_candidature 
 * JOIN users u ON u.id_user = c.id_user
 * GROUP BY c.id_candidature */
