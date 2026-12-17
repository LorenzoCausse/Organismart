<?php

class ControllerUtilisateur extends Controller
{

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }

    // Page + traitement du formulaire d'inscription
    public function inscription(): void
    {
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
    public function connexion(): void
    {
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
                    if ($utilisateur->getBloqueDepuis() !== NULL) {
                        $bloqueDepuis = new DateTime($utilisateur->getBloqueDepuis());

                        if ($bloqueDepuis > new DateTime('-5 minutes')) {
                            $maintenant = new DateTime();
                            $diff = $bloqueDepuis->diff($maintenant);
                            $erreurs[] = "L'utilisateur est bloqué depuis moins de 5 minutes, temps actuel :" . $diff->format('%i minutes, %s secondes');
                        } else {
                            $utilisateurDao->debloquerUtilisateur($utilisateur);
                            $_SESSION['utilisateur'] = ['identifiant' => $utilisateur->getIdentifiant()];
                            header('Location: index.php');
                            exit;
                        }
                    } else {
                        $utilisateurDao->debloquerUtilisateur($utilisateur);
                        $_SESSION['utilisateur'] = ['identifiant' => $utilisateur->getIdentifiant()];
                        header('Location: index.php');
                        exit;
                    }
                } elseif (!$utilisateur) {
                    $erreurs[] = 'Identifiant inconnu.';
                } 
                else {
                    $utilisateurDao->tentativeConnexionEchouee($utilisateur);
                    $erreurs[] = 'Identifiant ou mot de passe incorrect.';
                }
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

    public function deconnexion(): void
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    // Page profil + modification
    public function profil(): void
    {
        $erreurs = [];
        $success = false;

        $identifiant = $_SESSION['utilisateur']['identifiant'] ?? '';

        if ($identifiant === '') {
            header('Location: index.php?controller=utilisateur&methode=connexion');
            exit;
        }

        $utilisateurDao = new UtilisateurDao($this->getPdo());
        $utilisateur = $utilisateurDao->find($identifiant);


        if ($utilisateur === null) {
            header('Location: index.php?controller=utilisateur&methode=connexion');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($this->lireChamp('email'));
            $heureMin = $this->lireChamp('heureMin');
            $heureMax = $this->lireChamp('heureMax');

            $regles = ['email' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100, 'format' => FILTER_VALIDATE_EMAIL], 'heureMin' => ['obligatoire' => true, 'type' => 'heure'], 'heureMax' => ['obligatoire' => true, 'type' => 'heure', 'heure_apres' => 'heureMin']];
            $donnees = ['email' => $email, 'heureMin' => $heureMin, 'heureMax' => $heureMax];

            $validator = new Validator($regles);
            $validator->valider($donnees);
            $erreurs = $validator->getMessagesErreurs();

            if (empty($erreurs)) {
                if ($email !== $utilisateur->getEmail() && $utilisateurDao->emailExiste($email)) {
                    $erreurs[] = 'Cette adresse email est déjà utilisée.';
                } else {
                    $utilisateur->setEmail($email);
                    $utilisateur->setHeureMin($heureMin);
                    $utilisateur->setHeureMax($heureMax);
                    $success = $utilisateurDao->updateProfil($utilisateur);
                }
            }

            // Réafficher les valeurs saisies, y compris après une erreur.
            $utilisateur->setEmail($email);
            $utilisateur->setHeureMin($heureMin);
            $utilisateur->setHeureMax($heureMax);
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
