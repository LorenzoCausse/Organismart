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
            $utilisateurDao = new UtilisateurDao($this->getPdo());
            $utilisateur = $utilisateurDao->find($identifiant);

            if ($utilisateur) {
                $preferences['heureMin'] = $utilisateur->getHeureMin();
                $preferences['heureMax'] = $utilisateur->getHeureMax();
            }
        }

        return $preferences;
    }

    public function evenements(): void {
        header('Content-Type: application/json');

        $session = $_SESSION['utilisateur'] ?? null;
        $identifiant = is_array($session) ? ($session['identifiant'] ?? null) : $session;

        if ($identifiant === null) {
            echo json_encode([]);
            exit;
        }

        $tacheDao = new TacheDao($this->getPdo());
        $taches = $tacheDao->findAll($identifiant);

        $evenements = [];
        foreach ($taches as $t) {
            $evenements[] = [
                'id'    => $t->getCode(),
                'title' => $t->getTitre(),
                'start' => $t->getJourDeb() . 'T' . $t->getHeureDeb(),
                'end'   => $t->getJourFin() . 'T' . $t->getHeureFin(),
                'desc'  => $t->getDescription(),
                'lieu'  => $t->getLieu(),
                'estTacheAuto' => $t->getEstTacheAuto(),
            ];
        }

        echo json_encode($evenements);
        exit;
    }
}