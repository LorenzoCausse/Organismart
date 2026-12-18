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

        $erreurs = [];
        $saisie = [];
 
        // Traitement du formulaire AVANT l'affichage de la page
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($this->lireChamp('titre'));
            $debut = $this->lireChamp('debut');
            $fin = $this->lireChamp('fin');
            $lieu = trim($this->lireChamp('lieu'));
            $desc = trim($this->lireChamp('desc'));
            $collab = $this->lireChamp('collabo');

            $collaborateur = array_filter(
                array_map('trim', explode(',', $collab)),
                fn($v) => $v !== ''
            );
            $collaborateur = array_values($collaborateur);
 
            $regles = [
                'titre' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100],
                'debut' => ['obligatoire' => true, 'type' => 'dateheure'],
                'fin' => ['obligatoire' => true, 'type' => 'dateheure', 'dateheure_apres' => 'debut'],
                'lieu' => ['obligatoire' => false, 'type' => 'string', 'longueur_max' => 100],
                'desc' => ['obligatoire' => false, 'type' => 'string', 'longueur_max' => 255],
                'collaborateurs' => ['obligatoire' => false, 'type' => 'array', 'utilisateur_existe' => new UtilisateurDao($this->getPdo())],
            ];
            $saisie = ['titre' => $titre, 'debut' => $debut, 'fin' => $fin, 'lieu' => $lieu, 'desc' => $desc, 'collabo' => $collab];
            $donnees = $saisie;
            $donnees['collaborateurs'] = $collaborateur;
            $validator = new Validator($regles);
 
            if ($identifiant === null) {
                $erreurs[] = 'Vous devez être connecté pour ajouter une tâche.';
            } elseif ($validator->valider($donnees)) {
                $dtdeb = new DateTime($debut);
                $dtfin = new DateTime($fin);
 
                $maTache = new Tache(
                    null, $titre, $desc, $lieu,
                    $dtdeb->format('H:i'), $dtfin->format('H:i'),
                    $dtdeb->format('Y-m-d'), $dtfin->format('Y-m-d'),
                    $identifiant
                );
 
                $tacheDao = new TacheDao($this->getPdo());
 
                if ($tacheDao->insert($maTache)) {
                    header('Location: index.php?controller=tache&methode=calendrier');
                    exit;
                }
                $erreurs[] = "La tâche n'a pas pu être enregistrée.";
            } else {
                $erreurs = $validator->getMessagesErreurs();
            }

        }
        $template = $this->getTwig()->load('calendrier.html.twig');
        echo $template->render([
            'menu' => 'calendrier',
            'titre_page' => 'Votre Calendrier',
            'erreurs' => $erreurs,
            'saisie' => $saisie,
            'url_evenements' => 'index.php?controller=tache&methode=evenements',
            'heure_debut' => '00:00:00',
            'heure_fin' => '24:00:00',
            'pref_min' => $preferences['heureMin'],
            'pref_max' => $preferences['heureMax'],
        ]);
    }

    public function supprimer(): void {
        $identifiant = $this->getIdentifiantSession();

        // Supprimer une tâche de l'utilisateur connecté
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $identifiant !== null) {
            $code = $this->lireChamp('code');

            if ($code !== '') {
                $tacheDao = new TacheDao($this->getPdo());
                $tacheDao->delete($identifiant, $code);
            }
        }

        header('Location: index.php?controller=tache&methode=calendrier');
        exit;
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
