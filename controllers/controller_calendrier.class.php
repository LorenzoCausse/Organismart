<?php

class ControllerCalendrier extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $template = $this->getTwig()->load('calendrier.html.twig');
        echo $template->render(array(
            'menu' => 'calendrier',
            'titre_page' => 'Votre Calendrier : '
        ));
    }

    public function evenements_test(): void {
    $events = [
        ['title' => 'Réunion', 'start' => '2026-11-12T14:00:00'],
        ['title' => 'Rendu rapport', 'start' => '2026-11-15'],
    ];
    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}
}