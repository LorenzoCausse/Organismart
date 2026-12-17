<?php

class UtilisateurDao
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    // Récupérer un utilisateur à partir de son identifiant (null s'il n'existe pas)
    public function find(?string $identifiant): ?Utilisateur
    {
        $sql = "SELECT * FROM ORGANISMART_Utilisateur WHERE identifiant = :identifiant";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(['identifiant' => $identifiant]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        return $tableauAssoc ? $this->hydrate($tableauAssoc) : null;
    }

    // Vérifier si un identifiant existe
    public function identifiantExiste(string $identifiant): bool
    {
        $pdoStatement = $this->pdo->prepare('SELECT COUNT(*) FROM ORGANISMART_Utilisateur WHERE identifiant = :identifiant');
        $pdoStatement->execute(['identifiant' => $identifiant]);
        return $pdoStatement->fetchColumn() > 0;
    }

    // Vérifier si un email existe
    public function emailExiste(string $email): bool
    {
        $pdoStatement = $this->pdo->prepare('SELECT COUNT(*) FROM ORGANISMART_Utilisateur WHERE email = :email');
        $pdoStatement->execute(['email' => $email]);
        return $pdoStatement->fetchColumn() > 0;
    }

    // Ajouter un utilisateur (le mot de passe est hashé en bcrypt ici)
    public function insert(Utilisateur $utilisateur): bool
    {
        $pdoStatement = $this->pdo->prepare(
            'INSERT INTO ORGANISMART_Utilisateur (identifiant, email, motDePasse, dateCreation)
             VALUES (:identifiant, :email, :mdp, CURDATE())'
        );
        return $pdoStatement->execute([
            'identifiant' => $utilisateur->getIdentifiant(),
            'email' => $utilisateur->getEmail(),
            'mdp' => password_hash($utilisateur->getMotDePasse(), PASSWORD_BCRYPT),
        ]);
    }

    // Modifier email, heureMin, heureMax
    public function updateProfil(Utilisateur $utilisateur): bool
    {
        $pdoStatement = $this->pdo->prepare(
            'UPDATE ORGANISMART_Utilisateur
             SET email = :email, heureMin = :heureMin, heureMax = :heureMax
             WHERE identifiant = :identifiant'
        );
        return $pdoStatement->execute([
            'email' => $utilisateur->getEmail(),
            'heureMin' => $utilisateur->getHeureMin(),
            'heureMax' => $utilisateur->getHeureMax(),
            'identifiant' => $utilisateur->getIdentifiant()
        ]);
    }

    public function bloquerUtilisateur(Utilisateur $utilisateur): void
    {

        $pdoStatement = $this->pdo->prepare(
            'UPDATE ORGANISMART_Utilisateur
             SET bloqueDepuis = :dateBloque
             WHERE identifiant = :identifiant'
        );
        $pdoStatement->execute([
            'dateBloque' => (new DateTime())->format('Y-m-d H:i:s'),
            'identifiant' => $utilisateur->getIdentifiant()
        ]);
    }

    public function debloquerUtilisateur(Utilisateur $utilisateur): void
    {
        $pdoStatement = $this->pdo->prepare(
            'UPDATE ORGANISMART_Utilisateur
             SET bloqueDepuis = :dateBloque, nbTentativesEchouees = 0
             WHERE identifiant = :identifiant'
        );
        $pdoStatement->execute([
            'dateBloque' => null,
            'identifiant' => $utilisateur->getIdentifiant()
        ]);
    }

    public function tentativeConnexionEchouee(Utilisateur $utilisateur): void
    {
        if ($utilisateur->getNbTentativesEchouees() > 5) {
            $this->bloquerUtilisateur($utilisateur);
        } else {
            $pdoStatement = $this->pdo->prepare(
                'UPDATE ORGANISMART_Utilisateur
                 SET nbTentativesEchouees = nbTentativesEchouees + 1
                 WHERE identifiant = :identifiant'
            );
            $pdoStatement->execute([
                'identifiant' => $utilisateur->getIdentifiant()
            ]);
        }
    }

    public function hydrate(array $tableauAssoc): Utilisateur
    {
        $utilisateur = new Utilisateur();
        $utilisateur->setIdentifiant($tableauAssoc['identifiant'] ?? null);
        $utilisateur->setEmail($tableauAssoc['email'] ?? null);
        $utilisateur->setMotDePasse($tableauAssoc['motDePasse'] ?? null);
        $utilisateur->setDateCreation($tableauAssoc['dateCreation'] ?? null);
        $utilisateur->setHeureMin($tableauAssoc['heureMin'] ?? null);
        $utilisateur->setHeureMax($tableauAssoc['heureMax'] ?? null);
        $utilisateur->setBloqueDepuis($tableauAssoc['bloqueDepuis'] ?? null);
        $utilisateur->setNbTentativesEchouees($tableauAssoc['nbTentativesEchouees'] ?? null);
        return $utilisateur;
    }
}
