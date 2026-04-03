<?php 

    class Vote {
        private $id_vote;
        private $date_vote;
        private $id_user;
        private $id_candidature;
        private $id_scrutin;

        public function __construct($id_user, $id_candidature, $id_scrutin) {
            $this->date_vote = date('Y-m-d H:i:s');
            $this->id_user = $id_user;
            $this->id_candidature = $id_candidature;
            $this->id_scrutin = $id_scrutin;
        }

        // Getters pour acceder aux proprietes de la classe Vote

        public function getIdVote() {
            return $this->id_vote;
        }

        public function getDateVote() {
            return $this->date_vote;
        }

        public function getIdUser() {
            return $this->id_user;
        }

        public function getIdCandidature() {
            return $this->id_candidature;
        }

        public function getIdScrutin(){
            return $this->id_scrutin;
        }
    }