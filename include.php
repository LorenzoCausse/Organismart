<?php

session_start();

//Ajout de l'autoload de composer
require_once 'vendor/autoload.php';

//Ajout du fichier constantes qui permet de configurer le site
require_once 'config/constantes.php';

//Ajout du code pour initialiser twig
require_once 'config/twig.php';

require_once 'modeles/bd.class.php';

//Ajout des modèles (entités) et de leurs DAO
require_once 'modeles/utilisateur.class.php';
require_once 'modeles/utilisateur.dao.php';
require_once 'modeles/tache.class.php';
require_once 'modeles/tache.dao.php';


//Ajout des contrôleurs
require_once 'controllers/controller.class.php';
require_once 'controllers/validator.class.php';
require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_accueil.class.php';
require_once 'controllers/controller_calendrier.class.php';
require_once 'controllers/controller_inscription.class.php';
require_once 'controllers/controller_connexion.class.php';
require_once 'controllers/controller_newsletter.class.php';
require_once 'controllers/controller_profil.class.php';
<<<<<<< HEAD
require_once 'controllers/controller_politique_confidentialite.class.php';
=======
>>>>>>> main
?>