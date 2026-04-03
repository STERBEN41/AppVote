<?php 

require_once ("users.php");

    class Candidature {
        private $id_candidature;

        private $programme;
        private $photo;
        private $id_user;
        private $id_scrutin;
        private $etat;

        public function __construct($programme, $photo, $id_user, $id_scrutin, $etat = 'en_attente') {
            $this->programme = $programme;
            $this->photo = $photo;
            $this->id_user = $id_user;
            $this->id_scrutin = $id_scrutin;
            $this->etat = $etat;
        }

        // Getters pour acceder aux proprietes de la classe Candidature

        public function getIdCandidature() { 
            return $this->id_candidature; 
        }

        public function getProgramme() {
            return $this->programme;
        }

        public function getPhoto() {
            return $this->photo;
        }

        public function getUserId() { 
            return $this->id_user; 
        }

        public function getScrutinId() { 
            return $this->id_scrutin; 
        }

        public function getEtat() { 
            return $this->etat; 
        }

        // Setters pour modifier les proprietes de la classe Candidature

        public function setProgramme($programme) {
            $this->programme = $programme;
        }

        public function setPhoto($photo) {
            $this->photo = $photo;
        }

        public function setEtat($etat) {
            $this->etat = $etat;
        }
    }