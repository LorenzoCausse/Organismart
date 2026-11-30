<?php

class Calendrier {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    
    /* ******************************* CALENDRIER ******************************* */

        // Afficher toutes les tâches d'un utilisateur
        public function afficherTachesCalendrier(string $identifiant): array {
            $pdoStatement = $this->pdo->prepare(
                'SELECT code, titre, description, lieu, heureDeb, heureFin, jourDeb, jourFin, estTacheAuto
                FROM ORGANISMART_Tache
                WHERE identifiantUtilisateur = :identifiant'
            );
            $pdoStatement->execute(['identifiant' => $identifiant]);
            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        }

        // Afficher toutes les tâches d'un utilisateur venant d'un calendrier importé
        public function afficherTachesCalendrierImporte(string $identifiant, string $codeCalendrierImporte) {
            $pdoStatement = $this->pdo->prepare(
                'SELECT titre, description, lieu, heureDeb, heureFin, jourDeb, jourFin, estTacheAuto
                FROM ORGANISMART_Tache
                WHERE identifiantUtilisateur = :identifiant
                AND identifiantCalendrierImp = :codeCalendrier
            ');

            $pdoStatement->execute([
                'identifiant' => $identifiant,
                'codeCalendrier' => $codeCalendrierImporte    
            ]);

            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        }


    /* ******************************* TACHE ******************************* */

        // Créer une nouvelle tâche pour un utilisateur
        public function creerTache(string $identifiant, string $codeTache, string $titre, time $heureDeb, time $heureFin, date $jourDeb, date $jourFin, string $lieu, string $description, string $idCalendrierImporte) {
            $pdoStatement = $this->pdo->prepare(
                'INSERT INTO ORGANISMART_Tache 
                VALUES (:codeTache, :titre, :heureDeb, :heureFin, :jourDeb, :jourFin, :lieu, :description, :identifiantUtilisateur, :idCalendrierImporte, :estTacheAuto)
            ');

            return $pdoStatement->execute([
                'codeTache' => $codeTache,
                'titre' => $titre,
                'heureDeb' => $heureDeb,
                'heureFin' => $heureFin,
                'jourDeb' => $jourDeb,
                'jourFin' => $jourFin,
                'lieu' => $lieu,
                'description' => $description,
                'identifiantUtilisateur' => $identifiant,
                'idCalendrierImporte' => $idCalendrierImporte,
                'estTacheAuto' => $estTacheAuto
            ]);
        
        }

        // Vérifier que le jour de fin d’une tâche est postérieur au jour de début.
        public function estSuperieurJourFinJourDebut(string $identifiant, string $codeTache): bool {
            $pdoStatement = $this->pdo->prepare(
                'SELECT (jourFin >= jourDeb) AS jourCorrect
                FROM ORGANISMART_Tache
                WHERE identifiantUtilisateur = :identifiant AND code = :codeTache
            ');

            $pdoStatement->execute([
                'identifiant' => $identifiant,
                'codeTache' => $codeTache
            ]);

            return $pdoStatement->fetchColumn() > 0;

        }
            
        // Vérifier que l'heure de fin d’une tâche est postérieur à l'heure de début.
        public function estSuperieureHeureFinHeureDebut(string $identifiant, string $codeTache): bool {
            $pdoStatement = $this->pdo->prepare(
                'SELECT (heureFin >= heureDeb) AS heureCorrecte
                FROM ORGANISMART_Tache
                WHERE identifiantUtilisateur = :identifiant AND code = :codeTache
            ');

            $pdoStatement->execute([
                'identifiant' => $identifiant,
                'codeTache' => $codeTache
            ]);

            return $pdoStatement->fetchColumn() > 0;
        
        }

        // Afficher toutes les informations d'une tâche
        public function afficherTache(string $identifiant) {
            $pdoStatement = $this->pdo->prepare(
                'SELECT titre, description, lieu, heureDeb, heureFin, jourDeb, jourFin, lieu, description
                FROM ORGANISMART_Tache
                WHERE identifiantUtilisateur = :identifiant
            ');

            $pdoStatement->execute(['identifiant' => $identifiant]);
            return $pdoStatement->fetch(PDO::FETCH_ASSOC);

        }

        // Supprimer une tâche de l'utilisateur
        public function supprimerTache(string $identifiant, string $codeTache) {
            $pdoStatement = $this->pdo->prepare(
                'DELETE * 
                FROM Tache 
                WHERE identifiantUtilisateur = :identifiant
                AND code = :codeTache
            ');
        
            return $pdoStatement->execute([
                'identifiant' => $identifiant,
                'codeTache' => $codeTache
            ]);
            
        } 

}