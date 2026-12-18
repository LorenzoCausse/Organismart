<?php
require_once 'include.php';

try {
    if (isset($_GET['controller'])) {
        $controllerName = $_GET['controller'];
    } else {
        $controllerName = '';
    }

    if (isset($_GET['methode'])) {
        $methode = $_GET['methode'];
    } else {
        $methode = '';
    }

    if ($controllerName == '' && $methode == '') {
        $controllerName = 'accueil';
        $methode = 'afficher';
    }

    if ($controllerName == '') {
        throw new Exception('Le controleur n\'est pas défini');
    }

    if ($methode == '') {
        throw new Exception('La méthode n\'est pas définie');
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);

    $controller->call($methode);
} catch (Exception $e) {
    die('Erreur : ' . htmlentities($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}