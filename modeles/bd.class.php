<?php

class Bd{
    private static ?Bd $instance = null;

    private ?PDO $pdo;

    private function __construct(){
        try {
            $this->pdo = new PDO('mysql:host=' . $GLOBALS['config']['db']['host'] .';dbname=' . $GLOBALS['config']['db']['name'], $GLOBALS['config']['db']['user'], $GLOBALS['config']['db']['password']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e){
    
            die('Connexion à la base de données échouée : ' . $e->getMessage());
        }
    }

    public static function getInstance(): Bd{
        if (self::$instance == null){
            self::$instance = new Bd();
        }
        return self::$instance;
    }

    public function getConnexion(): PDO{
        return $this->pdo;
    }

    //empecherd de cloner l'objet
    private function __clone(){

    }

    //empecher de deserialiser l'objet
    public function __wakeup(){
            throw new Exception("Un singleton ne doit pas être deserialisé");
    }

}
?>