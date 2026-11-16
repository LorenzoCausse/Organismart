<?php

class Utilisateur {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Vérifier si un identifiant existe dans la base de donnée
    public function identifiantExiste(string $identifiant): bool {
        $pdoStatement = $this->pdo->prepare('SELECT COUNT(*) FROM ORGANISMART_Utilisateur WHERE identifiant = :identifiant');
        $pdoStatement->execute(['identifiant' => $identifiant]);
        return $pdoStatement->fetchColumn() > 0;
    }

    // Vérifier si un email existe dans la base de donnée
    public function emailExiste(string $email): bool {
        $pdoStatement = $this->pdo->prepare('SELECT COUNT(*) FROM ORGANISMART_Utilisateur WHERE email = :email');
        $pdoStatement->execute(['email' => $email]);
        return $pdoStatement->fetchColumn() > 0;
    }

    // Ajoute l'utilisateur dans la base de donnée
    public function creer(string $identifiant, string $email, string $motDePasse): bool {
        $pdoStatement = $this->pdo->prepare(
            'INSERT INTO ORGANISMART_Utilisateur (identifiant, email, motDePasse, dateCreation)
             VALUES (:identifiant, :email, :mdp, CURDATE())'
        );
        return $pdoStatement->execute([
            'identifiant' => $identifiant,
            'email' => $email,
            // On hash le mot de passe à l'aide de bcrypt comme Chbeir l'a conseillé
            'mdp' => password_hash($motDePasse, PASSWORD_BCRYPT),
        ]);
    }

    // Récupérer la combinaison identifiant et mot de passe à partir d'un identifiant
    public function recuperer(string $identifiant) {
        $pdoStatement = $this->pdo->prepare('SELECT identifiant, motDePasse FROM ORGANISMART_Utilisateur WHERE identifiant = :identifiant');
        $pdoStatement->execute(['identifiant' => $identifiant]);
        return $pdoStatement->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer toutes les informations d'un utilisateur pour son profil
    public function recupererProfil(string $identifiant) {
        $pdoStatement = $this->pdo->prepare('SELECT identifiant, email, heureMin, heureMax FROM ORGANISMART_Utilisateur WHERE identifiant = :identifiant');
        $pdoStatement->execute(['identifiant' => $identifiant]);
        return $pdoStatement->fetch(PDO::FETCH_ASSOC);
    }

    // Modification des informations du profil (email, heureMin, heureMax)
    // PLUS TARD : ajout changement mot de passe
    public function modifierProfil(string $identifiant, string $email, string $heureMin, string $heureMax): bool {
        $pdoStatement = $this->pdo->prepare(
            'UPDATE ORGANISMART_Utilisateur 
            SET email = :email, heureMin = :heureMin, heureMax = :heureMax 
            WHERE identifiant = :identifiant'
        );
        return $pdoStatement->execute([
            'email' => $email,
            'heureMin' => $heureMin,
            'heureMax' => $heureMax,
            'identifiant' => $identifiant
        ]);
    }

}
