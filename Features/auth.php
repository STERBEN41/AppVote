<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

//Connexion à la base de donnée
require_once("../Config/config.php");


/****************** INSCRIPTION *******************/

if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])) {
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $confirm_password = $_POST['confirm_password'];


    //Validation champs obligatoires
    if (empty($nom) || empty($prenom) || empty($email) || empty($confirm_password)) {
        $_SESSION['error_message'] = "Le remplissage des tous les champs sont obligatoire.";
        header('location:../Views/inscription.php');
        exit();
    }


    // On hash le mot de passe et on verifie la taille
    $password = $_POST['password'];

    if (strlen($password) < 8) {
        $_SESSION['error_message'] = "Le mot de passe doit contenir au moins 8 caractères.";
        header('location:../Views/inscription.php');
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);


    //Verification de mot de passe 
    if ($confirm_password !== $password) {
        $_SESSION['error_message'] = "Les mots de passes ne correspondent pas.";
        header('location:../Views/inscription.php');
        exit();
    }


    //Verification email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Adresse mail invalide.";
        header('location:../Views/inscription.php');
        exit();
    }


    // Vérifier si email existe
    $check = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $_SESSION['error_message'] = "Email déjà utilisé.";
        header('Location: ../Views/inscription.php');
        exit();
    }


    //Requete SQL d'insertion à la db
    $sql = "INSERT INTO users (`nom`, `prenom`, `email`, `password`) VALUES (?, ?, ?, ?)";
    $requete = $conn->prepare($sql);


    if (!$requete->execute([$nom, $prenom, $email, $password_hash])) {

        $_SESSION['error_message'] = "Une erreur est survenue lors de la création du compte.";
        header('location: ../Views/inscription.php');
        exit();
    } else {
        $_SESSION['succes_message'] = "Inscription reussie";
        header('Location:../Views/connexion.php');
        exit();
    }

}


/****************** CONNEXION *******************/

if (isset($_POST['email'], $_POST['password']) && !isset($_POST['confirm_password'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);


    //Validation

    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Veuillez remplire tous les champs obligatoir";
        header('location:../Views/connexion.php');
        exit();
    }

    //Requette SQL de connextion à la bd

    $sql = "SELECT * FROM users WHERE email = ?";
    $requete = $conn->prepare($sql);
    $requete->execute([$email]);
    $user = $requete->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, time() + (86400 * 30), "/");
        }

        // Redirection en fonction du role
        if ($user['role'] === 'admin') {
            header('location:../Views/admin.php');
            exit();

        } else {

            $_SESSION['succes_message'] = "connexion reussie.";
            header('Location:../Views/scrutins.php');
            exit();
        }

    } else {

        $_SESSION['error_message'] = "Email ou mot de passe incorrecte.";
        header('Location:../Views/connexion.php');
        exit();
    }

}
