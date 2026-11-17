<?php

class ControllerFactory {

    public static function getController(string $controllerName, \Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig): Controller {
        switch ($controllerName) {
            case 'accueil':
                $controller = new ControllerAccueil($twig, $loader);
                break;
            case 'calendrier':
                $controller = new ControllerCalendrier($twig, $loader);
                break;
            case 'profil':
                $controller = new ControllerProfil($twig, $loader);
                break;
            case 'inscription':
                $controller = new ControllerInscription($twig, $loader);
                break;
            case 'connexion':
                $controller = new ControllerConnexion($twig, $loader);
                break;
            case 'newsletter':
                $controller = new ControllerNewsletter($twig, $loader);
                break;
            case 'politique_confidentialite':
                $controller = new ControllerPolitiqueConfidentialite($twig, $loader);
                break;
            default:
                throw new Exception("Le contrôleur $controllerName n'existe pas");
        }
        return $controller;
    }
}
?>