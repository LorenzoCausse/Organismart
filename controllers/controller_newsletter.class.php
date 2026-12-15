<?php

class ControllerNewsletter extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {

        $post = $this->getPost();
        //si on appuie sur suivant alors
        header('Location: index.php');

        $template = $this->getTwig()->load('newsletter.html.twig');
        echo $template->render(array(
            'titre_page' => 'Newsletter et Cookie'
        ));
    }
}