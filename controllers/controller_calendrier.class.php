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
            'url_evenements' => 'index.php?controleur=calendrier&methode=evenements',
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
            $pdo = $this->getPdo(); 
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



    public function evenements(): void {
        header('Content-Type: application/json');

        $session = $_SESSION['utilisateur'] ?? null;
        $identifiant = is_array($session) ? ($session['identifiant'] ?? null) : $session;

        if ($identifiant === null) {
            echo json_encode([]);
            exit;
        }

        $calendrier = new Calendrier($this->getPdo());
        $taches = $calendrier->afficherTachesCalendrier($identifiant);

        $evenements = [];
        foreach ($taches as $t) {
            $evenements[] = [
                'id'    => $t['code'],
                'title' => $t['titre'],
                'start' => $t['jourDeb'] . 'T' . $t['heureDeb'],
                'end'   => $t['jourFin'] . 'T' . $t['heureFin'],
                'desc'  => $t['description'],
                'lieu'  => $t['lieu'],
                'estTacheAuto' => (bool) $t['estTacheAuto'],
            ];
        }

        echo json_encode($evenements);
        exit;
    }
}