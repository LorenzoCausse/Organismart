<?php

class ControllerConnexion extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $erreurs = [];


        $post = $this->getPost();

        // Si le formulaire a bien été envoyé alors :
        if ($post != null) {
            $identifiant = trim($post['identifiant']);
            $mdp         = $post['motDePasse'];

            if ($identifiant == '' || $mdp == '') {
                $erreurs[] = 'Veuillez remplir tous les champs.';
            }

            if (empty($erreurs)) {
                $utilisateur = new Utilisateur($this->getPdo());
                $ligne = $utilisateur->recuperer($identifiant);

                // Si identifiant existe et le mot de passe correspond au hash stocké en base de donnée
                if ($ligne && password_verify($mdp, $ligne['motDePasse'])) {

                    // Redirection et on défini la session
                    $_SESSION['utilisateur'] = ['identifiant' => $ligne['identifiant']];
                    header('Location: index.php');
                } else {
                    $erreurs[] = 'Identifiant ou mot de passe incorrect.';
                }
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