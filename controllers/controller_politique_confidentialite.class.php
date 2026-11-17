<?php

class ControllerPolitiqueConfidentialite extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $template = $this->getTwig()->load('politique_confidentialite.html.twig');
        echo $template->render(array(
            'titre_page' => 'Politique de confidentialité'
        ));
    }
}