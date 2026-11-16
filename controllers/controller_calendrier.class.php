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
            'url_evenements' => 'index.php?controleur=calendrier&methode=evenements_test',
            'heure_debut' => '00:00:00',
            'heure_fin' => '24:00:00'
        ));
    }

    public function evenements_test(): void {
        header('Content-Type: application/json');
        echo json_encode($this->getEvenements());
        exit;
    }

    private function getEvenements(): array {
        return [
            [
                'id' => 1,
                'title' => 'Réunion',
                'start' => '2026-11-18T08:00:00',
                'end' => '2026-11-18T09:00:00',
                'desc' => 'je décrypte',
                'lieu' => 'IUT bayonne',
            ],
        ];
    }
}