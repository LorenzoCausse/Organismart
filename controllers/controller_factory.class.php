<?php

class ControllerFactory {

    public static function getController(string $controllerName, \Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig): Controller {
        switch ($controllerName) {
            case 'accueil':
                $controller = new ControllerAccueil($twig, $loader);
                break;
            case 'utilisateur':
                $controller = new ControllerUtilisateur($twig, $loader);
                break;
            case 'tache':
                $controller = new ControllerTache($twig, $loader);
                break;
            default:
                throw new Exception("Le contrôleur $controllerName n'existe pas");
        }
        return $controller;
    }
}