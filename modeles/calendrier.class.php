<?php

class Calendrier {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    
    /* ******************************* CALENDRIER ******************************* */

        // Récupérer toutes les tâches d'un utilisateur
        public function afficherTaches(string $identifiant) {
        /*
            SELECT titre, description, lieu, heureDeb, heureFin, jourDeb, jourFin
            FROM ORGANISMART_Tache
            WHERE identifiantUtilisateur = $identifiant;
        */
        }


    /* ******************************* TACHE ******************************* */

        // Créer une nouvelle tâche pour un utilisateur
        public function creerTache(string $identifiant, string $codeTache, string $titre, time $heureDeb, time $heureFin, date $jourDeb, date $jourFin, string $lieu = null, string $description, string $idCalendrierImporte = null) {
        /* 
            INSERT INTO ORGANISMART_Tache 
            VALUES ($codeTache, $titre, $heureDeb, $heureFin, $jourDeb, $jourFin, $lieu, $lieu, $description, $idCalendrierImporte);
        */

        }

        // Vérifier que la date de fin d’une tâche est supérieure à la date de début.
        public function dateFinEstSuperieureDateDebut(string $identifiant, string $codeTache): bool {
        /*
            SELECT (jourFin >= jourDeb) AS jourCorrect
            FROM ORGANISMART_Tache
            WHERE identifiantUtilisateur = $identifiant AND code = $codeTache;
        */

        }



}