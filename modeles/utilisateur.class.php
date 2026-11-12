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
}
