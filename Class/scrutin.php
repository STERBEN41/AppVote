<?php 

    class Scrutin {
        private $id_scrutin;
        private $titre;
        private $description;
        private $date_debut;
        private $date_fin;
        private $statut;

        public function __construct($titre, $description, $date_debut, $date_fin, $statut = 'brouillon'){
            $this->titre =$titre;
            $this->description = $description;
            $this->date_debut = $date_debut;
            $this->date_fin = $date_fin;
            $this->statut = $statut;
        }

        // Getters pour acceder aux proprietes de la classe Scrutin

        public function getIdScrutin() {
            return $this->id_scrutin;
        }

        public function getTitre() {
            return $this->titre;
        }

        public function getDescription() {
            return $this->description;
        }

        public function getDateDebut() {
            return $this->date_debut;
        }

        public function getDateFin() {
            return $this->date_fin;
        }

        public function getStatut() {
            return $this->statut;
        }

        // Setters pour modifier les proprietes de la classe Scrutin


        public function setTitre($titre) {
            $this->titre = $titre;
        }

        public function setDescription($description) {
            $this->description = $description;
        }

        public function setStatut($statut) {
            $this->statut = $statut;
        }
        
    }