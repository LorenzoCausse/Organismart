<?php

class ControllerInscription extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $erreurs = [];
        $succes = false;
        $identifiant = '';
        $email = '';

        $post = $this->getPost();

        // Si le formulaire a bien été envoyé alors :
        if ($post != null) {
            $identifiant = trim($post['identifiant']);
            $email = trim($post['email']);
            $mdp = $post['motDePasse'];
            $confirmation = $post['confirmation'];

            // Vérifications
            if ($identifiant == '') {
                $erreurs[] = "L'identifiant est obligatoire.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'adresse email n'est pas valide.";
            }
            if (strlen($mdp) < 12) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 12 caractères.';
            }
            if (!preg_match('/[A-Z]/', $mdp)) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 1 lettre majuscule.';
            }
            if (!preg_match('/[a-z]/', $mdp)) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 1 lettre minuscule.';
            }
            if (!preg_match('/[0-9]/', $mdp)) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 1 chiffre.';
            }
            if (!preg_match('/[^A-Za-z0-9]/', $mdp)) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 1 caractère spécial.';
            }
            if ($mdp != $confirmation) {
                $erreurs[] = 'Les mots de passe ne correspondent pas.';
            }

            // Vérifications en base, seulement si le reste est correct
            if (empty($erreurs)) {
                $utilisateur = new Utilisateur($this->getPdo());

                if ($utilisateur->identifiantExiste($identifiant)) {
                    $erreurs[] = 'Cet identifiant est déjà utilisé.';
                }
                if ($utilisateur->emailExiste($email)) {
                    $erreurs[] = 'Cette adresse email est déjà utilisée.';
                }
            }

            // Tout est bon : on enregistre
            if (empty($erreurs)) {
                $utilisateur->creer($identifiant, $email, $mdp);
                $succes = true;
                $identifiant = '';
                $email = '';
            }
        }

        $template = $this->getTwig()->load('signup_page.html.twig');
        echo $template->render([
            'menu' => 'inscription',
            'titre_page' => 'Inscription',
            'erreurs' => $erreurs,
            'succes' => $succes,
            'valeurs' => ['identifiant' => $identifiant, 'email' => $email],
        ]);
    }
}