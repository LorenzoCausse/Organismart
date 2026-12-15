<?php

/**
* @file    bd.class.php
* @author  Ewen Goignan
* @brief   Définit une classe permettant de représenter une connexion PDO
* @version 0.2
* @date    15/12/2026
*/

/**
 * @brief Classe BD pour représenter la base de données
 *
 * @details Cette classe est responsable de fournir une instance unique (Singleton)
 * pour gérer la connexion à la base de données à travers PDO.
 */
class Bd {

    /**
     * @var ?Bd Instance statique Bd ou null si non encore initialisée.
     */
    private static ?Bd $instance = null;

    /**
     * @var ?PDO Instance de connexion PDO à la base de données
     */
    private ?PDO $pdo;

    /**
     * Construit une instance PDO pour se connecter à la base de données.
     *
     * @return PDO Instance PDO pour la base de données.
     * @throws PDOException En cas d'échec de connexion.
     */
    private function __construct() {
        try {
            $this->pdo = new PDO('mysql:host=' . DB_HOST .';dbname=' . DB_NAME, DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e){
    
            die('Connexion à la base de données échouée : ' . $e->getMessage());
        }
    }

    /**
     * Retourne l'unique instance Bd statique
     *
     * @return PDO Instance PDO pour la base de données.
     * @throws PDOException En cas d'échec de connexion.
     */
    public static function getInstance(): Bd{
        if (self::$instance == null){
            self::$instance = new Bd();
        }
        return self::$instance;
    }

    /**
     * Retourne une instance PDO pour se connecter à la base de données.
     *
     * @return PDO Instance PDO pour la base de données.
     */
    public function getConnexion(): PDO{
        return $this->pdo;
    }

    /**
     * @brief Empecher le clonage de l'objet
     */
    private function __clone(){
    }

    /**
     * @brief Empecher de deserialiser l'objet
     */
    public function __wakeup(){
            throw new Exception("Un singleton ne doit pas être deserialisé");
    }

}
?>