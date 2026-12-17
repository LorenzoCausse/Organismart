<?php

class ControllerUtilisateur extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    // Page + traitement du formulaire d'inscription
    public function inscription(): void {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant = trim($this->lireChamp('identifiant'));
            $email = trim($this->lireChamp('email'));
            $mdp = $this->lireChamp('motDePasse');
            $confirmation = $this->lireChamp('confirmation');

            $regles = ['identifiant' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100], 'email' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100, 'format' => FILTER_VALIDATE_EMAIL], 'motDePasse' => ['obligatoire' => true, 'type' => 'string', 'longueur_min' => 12, 'format' => '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/s'], 'confirmation' => ['obligatoire' => true, 'type' => 'string', 'identique_a' => 'motDePasse']];
            $donnees = ['identifiant' => $identifiant, 'email' => $email, 'motDePasse' => $mdp, 'confirmation' => $confirmation];

            $validator = new Validator($regles);

            if ($validator->valider($donnees)) {
                $utilisateurDao = new UtilisateurDao($this->getPdo());

                if ($utilisateurDao->identifiantExiste($identifiant)) {
                    $erreurs[] = 'Cet identifiant est déjà utilisé.';
                }
                if ($utilisateurDao->emailExiste($email)) {
                    $erreurs[] = 'Cette adresse email est déjà utilisée.';
                }

                if (empty($erreurs)) {
                    $utilisateur = new Utilisateur($identifiant, $email, $mdp);

                    if ($utilisateurDao->insert($utilisateur)) {
                        header('Location: index.php?controller=accueil&methode=newsletter');
                        exit;
                    }
                    $erreurs[] = "L'inscription n'a pas pu être enregistrée.";
                }
            } else {
                $erreurs = $validator->getMessagesErreurs();
            }
        }

        $template = $this->getTwig()->load('signup_page.html.twig');
        echo $template->render([
            'menu' => 'inscription',
            'titre_page' => 'Inscription',
            'erreurs' => $erreurs,
        ]);
    }

    // Page + traitement du formulaire de connexion
    public function connexion(): void {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant = $this->lireChamp('identifiant');
            $mdp = $this->lireChamp('motDePasse');

            $regles = ['identifiant' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100], 'motDePasse' => ['obligatoire' => true, 'type' => 'string']];
            $donnees = ['identifiant' => $identifiant, 'motDePasse' => $mdp];

            $validator = new Validator($regles);

            if ($validator->valider($donnees)) {
                $utilisateurDao = new UtilisateurDao($this->getPdo());
                $utilisateur = $utilisateurDao->find($identifiant);

                if ($utilisateur && password_verify($mdp, $utilisateur->getMotDePasse())) {
                    $_SESSION['utilisateur'] = ['identifiant' => $utilisateur->getIdentifiant()];
                    header('Location: index.php');
                    exit;
                }
                $erreurs[] = 'Identifiant ou mot de passe incorrect.';
            } else {
                $erreurs = $validator->getMessagesErreurs();
            }
        }

        $template = $this->getTwig()->load('login_page.html.twig');
        echo $template->render([
            'menu' => 'connexion',
            'titre_page' => 'Connexion',
            'erreurs' => $erreurs,  
        ]);
    }

    public function deconnexion(): void {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    // Page profil + modification
    public function profil(): void {
        $erreurs = [];
        $success = false;
 
        $identifiantSession = $_SESSION['utilisateur']['identifiant'] ?? '';
 
        if ($identifiantSession === '') {
            header('Location: index.php?controller=utilisateur&methode=connexion');
            exit;
        }
 
        $utilisateurDao = new UtilisateurDao($this->getPdo());
        $utilisateur = $utilisateurDao->find($identifiantSession);
 
        if ($utilisateur === null) {
            header('Location: index.php?controller=utilisateur&methode=connexion');
            exit;
        }
 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->lireChamp('action');
 
            if ($action === 'supprimer') {
                // Suppression du compte
                if ($utilisateurDao->delete($identifiantSession)) {
                    session_destroy();
                    header('Location: index.php');
                    exit;
                }
                $erreurs[] = "Le compte n'a pas pu être supprimé.";
            } else {
                // Modification du profil
                $identifiant = trim($this->lireChamp('identifiant'));
                $email = trim($this->lireChamp('email'));
                $heureMin = $this->lireChamp('heureMin');
                $heureMax = $this->lireChamp('heureMax');
 
                $regles = ['identifiant' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100], 'email' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100, 'format' => FILTER_VALIDATE_EMAIL], 'heureMin' => ['obligatoire' => true, 'type' => 'heure'], 'heureMax' => ['obligatoire' => true, 'type' => 'heure', 'heure_apres' => 'heureMin']];
                $donnees = ['identifiant' => $identifiant, 'email' => $email, 'heureMin' => $heureMin, 'heureMax' => $heureMax];
 
                $validator = new Validator($regles);
                $validator->valider($donnees);
                $erreurs = $validator->getMessagesErreurs();
 
                if (empty($erreurs)) {
                    if ($identifiant !== $identifiantSession && $utilisateurDao->identifiantExiste($identifiant)) {
                        $erreurs[] = 'Cet identifiant est déjà utilisé.';
                    }
                    if ($email !== $utilisateur->getEmail() && $utilisateurDao->emailExiste($email)) {
                        $erreurs[] = 'Cette adresse email est déjà utilisée.';
                    }
                }
 
                if (empty($erreurs)) {
                    $utilisateur->setIdentifiant($identifiant);
                    $utilisateur->setEmail($email);
                    $utilisateur->setHeureMin($heureMin);
                    $utilisateur->setHeureMax($heureMax);
 
                    $success = $utilisateurDao->updateProfil($utilisateur, $identifiantSession);
 
                    if ($success) {
                        // La session doit suivre le nouvel identifiant
                        $_SESSION['utilisateur']['identifiant'] = $identifiant;
                    }
                } else {
                    // Réafficher les valeurs saisies après une erreur
                    $utilisateur->setIdentifiant($identifiant);
                    $utilisateur->setEmail($email);
                    $utilisateur->setHeureMin($heureMin);
                    $utilisateur->setHeureMax($heureMax);
                }
            }
        }
 
        $template = $this->getTwig()->load('profil_page.html.twig');
        echo $template->render([
            'menu' => 'profil',
            'titre_page' => 'Mon profil',
            'utilisateur' => $utilisateur,
            'erreurs' => $erreurs,
            'success' => $success,
        ]);
    }
}