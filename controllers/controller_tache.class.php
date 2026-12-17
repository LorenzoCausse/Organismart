<?php

class ControllerTache extends Controller
{

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }

    // Identifiant de l'utilisateur connecté (null si personne)
    private function getIdentifiantSession(): ?string
    {
        $session = $_SESSION['utilisateur'] ?? null;
        return is_array($session) ? ($session['identifiant'] ?? null) : $session;
    }

    // Page du calendrier
    public function calendrier(): void
    {
        $preferences = ['heureMin' => '08:00:00', 'heureMax' => '20:00:00'];

        $identifiant = $this->getIdentifiantSession();
        if ($identifiant === null) {
            header('Location: index.php?controller=utilisateur&methode=connexion');
            exit;
        }

        if ($identifiant !== null) {
            $utilisateurDao = new UtilisateurDao($this->getPdo());
            $utilisateur = $utilisateurDao->find($identifiant);

            if ($utilisateur) {
                $preferences['heureMin'] = $utilisateur->getHeureMin();
                $preferences['heureMax'] = $utilisateur->getHeureMax();
            }
        }

        $template = $this->getTwig()->load('calendrier.html.twig');
        echo $template->render([
            'menu' => 'calendrier',
            'titre_page' => 'Votre Calendrier',
            'url_evenements' => 'index.php?controller=tache&methode=evenements',
            'heure_debut' => '00:00:00',
            'heure_fin' => '24:00:00',
            'pref_min' => $preferences['heureMin'],
            'pref_max' => $preferences['heureMax'],
        ]);
    }

    // Les tâches de l'utilisateur en JSON pour FullCalendar
    public function evenements(): void
    {
        header('Content-Type: application/json');

        $identifiant = $this->getIdentifiantSession();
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
