<?php

class TacheDao {
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo;
    }

    public function getPdo(): ?PDO { return $this->pdo; }
    public function setPdo(?PDO $pdo): void { $this->pdo = $pdo; }

    // Une tâche précise d'un utilisateur
    public function find(string $identifiant, string $codeTache): ?Tache {
        $pdoStatement = $this->pdo->prepare(
            'SELECT * FROM ORGANISMART_Tache
             WHERE identifiantUtilisateur = :identifiant AND code = :codeTache'
        );
        $pdoStatement->execute(['identifiant' => $identifiant, 'codeTache' => $codeTache]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        return $tableauAssoc ? $this->hydrate($tableauAssoc) : null;
    }

    // Toutes les tâches d'un utilisateur
    public function findAll(string $identifiant): array {
        $pdoStatement = $this->pdo->prepare(
            'SELECT * FROM ORGANISMART_Tache WHERE identifiantUtilisateur = :identifiant'
        );
        $pdoStatement->execute(['identifiant' => $identifiant]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    // Toutes les tâches d'un utilisateur venant d'un calendrier importé
    public function findAllByCalendrierImporte(string $identifiant, string $codeCalendrierImporte): array {
        $pdoStatement = $this->pdo->prepare(
            'SELECT * FROM ORGANISMART_Tache
             WHERE identifiantUtilisateur = :identifiant
             AND identifiantCalendrierImp = :codeCalendrier'
        );
        $pdoStatement->execute(['identifiant' => $identifiant, 'codeCalendrier' => $codeCalendrierImporte]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    // Créer une tâche
    public function insert(Tache $tache): bool {
        $pdoStatement = $this->pdo->prepare(
            'INSERT INTO ORGANISMART_Tache
             (code, titre, heureDeb, heureFin, jourDeb, jourFin, lieu, description, identifiantUtilisateur, identifiantCalendrierImp, estTacheAuto)
             VALUES (:code, :titre, :heureDeb, :heureFin, :jourDeb, :jourFin, :lieu, :description, :identifiantUtilisateur, :identifiantCalendrierImp, :estTacheAuto)'
        );
        return $pdoStatement->execute([
            'code' => $tache->getCode(),
            'titre' => $tache->getTitre(),
            'heureDeb' => $tache->getHeureDeb(),
            'heureFin' => $tache->getHeureFin(),
            'jourDeb' => $tache->getJourDeb(),
            'jourFin' => $tache->getJourFin(),
            'lieu' => $tache->getLieu(),
            'description' => $tache->getDescription(),
            'identifiantUtilisateur' => $tache->getIdentifiantUtilisateur(),
            'identifiantCalendrierImp' => $tache->getIdentifiantCalendrierImp(),
            'estTacheAuto' => (int) $tache->getEstTacheAuto()
        ]);
    }

    // Supprimer une tâche
    public function delete(string $identifiant, string $codeTache): bool {
        $pdoStatement = $this->pdo->prepare(
            'DELETE FROM ORGANISMART_Tache
             WHERE identifiantUtilisateur = :identifiant AND code = :codeTache'
        );
        return $pdoStatement->execute(['identifiant' => $identifiant, 'codeTache' => $codeTache]);
    }

    // Vérifier que le jour de fin est >= au jour de début
    public function jourFinValide(string $identifiant, string $codeTache): bool {
        $pdoStatement = $this->pdo->prepare(
            'SELECT (jourFin >= jourDeb) FROM ORGANISMART_Tache
             WHERE identifiantUtilisateur = :identifiant AND code = :codeTache'
        );
        $pdoStatement->execute(['identifiant' => $identifiant, 'codeTache' => $codeTache]);
        return $pdoStatement->fetchColumn() > 0;
    }

    // Vérifier que l'heure de fin est >= à l'heure de début
    public function heureFinValide(string $identifiant, string $codeTache): bool {
        $pdoStatement = $this->pdo->prepare(
            'SELECT (heureFin >= heureDeb) FROM ORGANISMART_Tache
             WHERE identifiantUtilisateur = :identifiant AND code = :codeTache'
        );
        $pdoStatement->execute(['identifiant' => $identifiant, 'codeTache' => $codeTache]);
        return $pdoStatement->fetchColumn() > 0;
    }

    public function hydrate(array $tableauAssoc): Tache {
        $tache = new Tache();
        $tache->setCode($tableauAssoc['code'] ?? null);
        $tache->setTitre($tableauAssoc['titre'] ?? null);
        $tache->setDescription($tableauAssoc['description'] ?? null);
        $tache->setLieu($tableauAssoc['lieu'] ?? null);
        $tache->setHeureDeb($tableauAssoc['heureDeb'] ?? null);
        $tache->setHeureFin($tableauAssoc['heureFin'] ?? null);
        $tache->setJourDeb($tableauAssoc['jourDeb'] ?? null);
        $tache->setJourFin($tableauAssoc['jourFin'] ?? null);
        $tache->setIdentifiantUtilisateur($tableauAssoc['identifiantUtilisateur'] ?? null);
        $tache->setIdentifiantCalendrierImp($tableauAssoc['identifiantCalendrierImp'] ?? null);
        $tache->setEstTacheAuto((bool) ($tableauAssoc['estTacheAuto'] ?? false));
        return $tache;
    }

    public function hydrateAll(array $tableau): array {
        $taches = [];
        foreach ($tableau as $tableauAssoc) {
            $taches[] = $this->hydrate($tableauAssoc);
        }
        return $taches;
    }
}