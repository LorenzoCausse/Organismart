<?php

session_start();

//Ajout de l'autoload de composer
require_once 'vendor/autoload.php';

//Ajout du fichier constantes qui permet de configurer le site
require_once 'config/constantes.php';

//Ajout du code pour initialiser twig
require_once 'config/twig.php';

//Ajout du modèle qui gère la connexion mysql
require_once 'modeles/bd.class.php';
//Ajout du modèle qui gère les requêtes sql pour les utilisateur
require_once 'modeles/utilisateur.class.php';


//Ajout des contrôleurs
require_once 'controllers/controller.class.php';
require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_accueil.class.php';
require_once 'controllers/controller_calendrier.class.php';
require_once 'controllers/controller_inscription.class.php';
require_once 'controllers/controller_connexion.class.php';
<<<<<<< HEAD
require_once 'controllers/controller_newsletter.class.php';
=======
require_once 'controllers/controller_profil.class.php';
>>>>>>> 6a14c857d4a6a5a18f9c07d8e68d4aca14b2e270
?>