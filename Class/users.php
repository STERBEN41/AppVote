<?php 

    class Users {
        private $id_user;
        private $nom;
        private $prenom;
        private $email;
        private $password;
        private $role;

        public function __construct($nom, $prenom, $email, $password, $role = 'etudiant'){
            $this->nom = $nom;
            $this->prenom =$prenom;
            $this->email = $email;
            $this->password = password_hash($password, PASSWORD_DEFAULT);
            $this->role = $role;
        }

        // Getters pour acceder aux proprietes de la classe Users

        public function getIdUser() {
            return $this->id_user;
        }

        public function getNom(){
            return $this->nom;
        }

        public function getPrenom() {
            return $this->prenom;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getPassword() {
            return $this->password;
        }

        public function getRole() {
            return $this->role;
        }

        // Setters pour modifier les proprietes de la classe Users

        public function setNom($nom) {
            $this->nom = $nom;
        }

        public function setPrenom($prenom) {
            $this->prenom = $prenom;
        }

        public function setEmail($email) {
            $this->email = $email;
        }

        public function setRole($role) {
            $this->role = $role;
        }

        // Methode pour verifier le mot de passe lors de la connexion

        public function verifierMotDePasse($password) {
            return password_verify($password, $this->password);
        }
    }
