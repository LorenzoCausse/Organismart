<?php

class ControllerNewsletter extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Location: index.php');
        }
        
        $template = $this->getTwig()->load('newsletter.html.twig');
        echo $template->render(array(
            'titre_page' => 'Newsletter et cookies'
        ));
    }

    public function redirection():void{
        header('Location: index.php');
    }
}