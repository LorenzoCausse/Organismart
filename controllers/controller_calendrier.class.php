<?php

class ControllerCalendrier extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $template = $this->getTwig()->load('calendrier.html.twig');
        echo $template->render(array(
            'menu' => 'calendrier',
            'titre_page' => 'Votre Calendrier : ',
            'url_evenements' => 'index.php?controleur=calendrier&methode=evenements_test'
        ));
    }

    public function evenements_test(): void {
    $events = [
        ['title' => 'Réunion', 'start' => '2026-11-12T08:00:00', 'end' => '2026-11-12T09:00:00', 'desc' => 'je décrypte'],
    ];
    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}
}
?>