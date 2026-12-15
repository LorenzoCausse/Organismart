<?php

class ControllerConnexion extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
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

    public function deconnecter(): void {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}