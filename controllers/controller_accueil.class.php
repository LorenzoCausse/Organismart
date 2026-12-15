<?php

// Pages sans entité associée : accueil, newsletter, politique de confidentialité
class ControllerAccueil extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $template = $this->getTwig()->load('index.html.twig');
        echo $template->render([
            'menu' => 'accueil',
            'titre_page' => 'Accueil'
        ]);
    }

    public function newsletter(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Location: index.php');
            exit;
        }

        $template = $this->getTwig()->load('newsletter.html.twig');
        echo $template->render([
            'titre_page' => 'Newsletter et cookies'
        ]);
    }

    public function politiqueConfidentialite(): void {
        $template = $this->getTwig()->load('politique_confidentialite.html.twig');
        echo $template->render([
            'titre_page' => 'Politique de confidentialité'
        ]);
    }
}