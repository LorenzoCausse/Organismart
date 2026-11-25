<?php

class ControllerCalendrier extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $preferences = $this->getPreferences();

        $template = $this->getTwig()->load('calendrier.html.twig');
        echo $template->render(array(
            'menu' => 'calendrier',
            'titre_page' => 'Votre Calendrier',
            'url_evenements' => 'index.php?controleur=calendrier&methode=evenements_test',
            'heure_debut' => '00:00:00',
            'heure_fin' => '24:00:00',
            'pref_min' => $preferences['heureMin'],
            'pref_max' => $preferences['heureMax'],
        ));
    }

    private function getPreferences(): array {
        $preferences = ['heureMin' => '08:00:00', 'heureMax' => '20:00:00'];

        $session = $_SESSION['utilisateur'] ?? null;
        $identifiant = is_array($session) ? ($session['identifiant'] ?? null) : $session;

        if ($identifiant !== null) {
            $pdo = $this->getPdo(); // voir plus bas
            $utilisateur = new Utilisateur($pdo);
            $profil = $utilisateur->recupererProfil($identifiant);

            if ($profil) {
                $preferences['heureMin'] = $profil['heureMin'];
                $preferences['heureMax'] = $profil['heureMax'];
            }
        }

        return $preferences;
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
                'start' => '2026-11-25T08:00:00',
                'end' => '2026-11-25T10:00:00',
                'desc' => 'je décrypte',
                'lieu' => 'IUT bayonne',
            ],
        ];
    }
}