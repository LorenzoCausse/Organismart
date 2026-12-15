<?php

class ControllerInscription extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant = trim($this->lireChamp('identifiant'));
            $email = trim($this->lireChamp('email'));
            $mdp = $this->lireChamp('motDePasse');
            $confirmation = $this->lireChamp('confirmation');

            $regles = ['identifiant' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100], 'email' => ['obligatoire' => true, 'type' => 'string', 'longueur_max' => 100, 'format' => FILTER_VALIDATE_EMAIL], 'motDePasse' => ['obligatoire' => true, 'type' => 'string', 'longueur_min' => 12, 'longueur_max' => 128, 'format' => '~^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9])(?!.*[<>\x22\x27\x60;\x5C&|]).+$~sD'], 'confirmation' => ['obligatoire' => true, 'type' => 'string', 'identique_a' => 'motDePasse']];
            $donnees = ['identifiant' => $identifiant, 'email' => $email, 'motDePasse' => $mdp, 'confirmation' => $confirmation];

            $validator = new Validator($regles);

            if ($validator->valider($donnees)) {
                $utilisateurDao = new UtilisateurDao($this->getPdo());

                // Vérifier les doublons avant de créer le compte
                if ($utilisateurDao->identifiantExiste($identifiant)) {
                    $erreurs[] = 'Cet identifiant est déjà utilisé.';
                }

                if ($utilisateurDao->emailExiste($email)) {
                    $erreurs[] = 'Cette adresse email est déjà utilisée.';
                }

                if (empty($erreurs)) {
                    $utilisateur = new Utilisateur($identifiant, $email, $mdp);

                    if ($utilisateurDao->insert($utilisateur)) {
                        header('Location: index.php');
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
}