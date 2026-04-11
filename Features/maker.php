<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Redirection si l'utilisateur n'est pas administrateur
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    $_SESSION['error_message'] = "Acces refusé. Vous devez être administrateur pour acceder à cette page.";
    header("location: ../index.php");
    exit();
}

//Connexion à la base de donnée
require_once("../Config/config.php");
require_once("../Class/scrutin.php");
require_once("../Class/candidature.php");
require_once("../Class/users.php");

/************** CREER UN SCRUTIN  ******************/

if (isset($_POST['creer_scrutin'])) {
    $titre = htmlspecialchars(trim($_POST['titre']));
    $description = htmlspecialchars(trim($_POST['description']));
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];

    //Validation des champs
    if (empty($titre) || empty($date_debut) || empty($date_fin)) {
        $_SESSION['error_message'] = "Le remplissage des champs sont obligatoire.";
        header('location: ../Views/admin.php');
        exit();
    }

    // Insertion du scrutin à la base de donnée
    $stmt = $conn->prepare("INSERT INTO scrutin (`titre`, `description`, `date_debut`, `date_fin`, `statut`) VALUES (?, ?, ?, ?, 'actif')");
    if ($stmt->execute([$titre, $description, $date_debut, $date_fin])) {
        $_SESSION['success-message'] = "Scrutin créé avec succes.";
        header('location: ../Views/scrutins.php');
        exit();
    } else {
        $_SESSION['error_message'] = "Une erreur est survenue lors de la creation du scrutin.";
        header('location: ../Views/admin.php');
        exit();
    }

}

/************** AJOUTER UN CANDIDAT  ******************/

if (isset($_POST['ajouter_candidat'])) {
    $id_scrutin = $_POST['id_scrutin'];
    $id_user = $_POST['id_user'];
    $programme = htmlspecialchars(trim($_POST['programme']));

    // Validation des champs
    if (empty($id_scrutin) || empty($id_user) || empty($programme) || !isset($_FILES['photo'])) {
        $_SESSION['error_message'] = "Le remplissage des champs est obligatoire.";
        header('location: ../Views/admin.php');
        exit();
    }

    // Verification du fichier image
    $file = $_FILES['photo'];
    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];

    // Déclaration et vérification du type 
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Format non autorisé");
    }

    // Vérification de la taille
    if ($fileSize > 2 * 1024 * 1024) {
        die("Fichier trop lourd (max 2MB)");
    }

    // Nom unique
    $newName = uniqid() . "." . $ext;
    $uploadPath = "../Uploads/" . $newName;

    //Vérification Upload
    if (!move_uploaded_file($fileTmp, $uploadPath)) {
        die("Erreur lors de l'upload");
    }

    // Sécurité contre double candidature
    $check = $conn->prepare("SELECT * FROM candidature WHERE id_user = ? AND id_scrutin = ?");
    $check->execute([$id_user, $id_scrutin]);

    if ($check->rowCount() > 0) {
        $_SESSION['error_message'] = "L'utilisateur est déjà candidat.";
        header('location: ../Views/admin.php');
        exit();
    }

    // Insertion du candidat à la base de donnée
    $stmt = $conn->prepare("INSERT INTO candidature (`programme`, `photo`, `id_user`, `id_scrutin`) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$programme, $newName, $id_user, $id_scrutin])) {
        $sql = $conn->prepare("UPDATE `users` SET `role` = 'candidat' WHERE `users`.`id_user` = ?");
        $sql->execute([$id_user]);
        $_SESSION['success_message'] = "Candidature ajoutee avec succes.";
        header('location: ../Views/scrutins.php');
        exit();
    } else {
        $_SESSION['error_message'] = "Une erreur est survenue lors de l'ajout du candidat.";
        header('location: ../Views/admin.php');
        exit();
    }


}

/************** SUPPRIMER UN CANDIDAT  ******************/

if(isset($_POST['del_candidat'])) {
    $id_candidature = $_POST['id_candidature'];

    // Recuperer l'id_user du candidat pour mettre à jour le role après suppression
    $userStmt = $conn->prepare("SELECT id_user FROM candidature WHERE id_candidature = ? ");
    $userStmt->execute([$id_candidature]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    $id_user = $user['id_user'];

    $sql = $conn->prepare("DELETE FROM candidature WHERE id_candidature = ? ");
    if($sql->execute([$id_candidature])) {
        //Mise à jour du role du candidat supprimer
        $updateRole = $conn->prepare("UPDATE users SET role = 'etudiant' WHERE id_user = ? ");
        $updateRole->execute([$id_user]);
        $_SESSION['succes_message'] = "Candidat supprimé avec succes.";
        header('location: ../Views/scrutins.php');
        exit();
    } else{
        $_SESSION['error_message'] = "Une erreur est survenue lors de la suppression du candidat.";
        header('location: ../Views/admin.php');
        exit();
    }
}

/************** SUPPRIMER UN SCRUTIN  ******************/

if(isset($_POST['del_scrutin'])) {
    $id_scrutin = $_POST['id_scrutin'];

    //Verifier que les candidats ont été supprimer
    $sqlCheck = $conn->prepare("SELECT COUNT(*) FROM candidature WHERE id_scrutin = ?");
    $sqlCheck->execute([$id_scrutin]);
    $nb_candidature = $sqlCheck->fetchColumn();    
    if($nb_candidature > 0) {
        $_SESSION['error_message'] = "Veuillez supprimer tous les candidats de ce scrutin avant de le supprimer.";
        header('location: ../Views/admin.php');
        exit();
    } else{
        $sql = $conn->prepare("DELETE FROM scrutin WHERE id_scrutin = ?");
        if($sql->execute([$id_scrutin])) {
            $_SESSION['succes_message'] = "Suppression du scrutin réussie.";
            header('location: ../Views/scrutins.php');
            exit();
        } else{
            $_SESSION['error_message'] = "Une erreur est survenue lors de la suppression du scrutin.";
            header('location: ../Views/admin.php');
            exit();
        }
    }
}