<?php

class ControllerProfil extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {
        $erreurs = [];
        $success = false;

        $identifiant = $_SESSION['utilisateur']['identifiant'] ?? '';

        if ($identifiant === '') {
            header('Location: index.php?controleur=connexion&methode=afficher');
            exit;
        }

        $utilisateur = new Utilisateur($this->getPdo());
        $profil = $utilisateur->recupererProfil($identifiant);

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
                if ($email !== $profil['email'] && $utilisateur->emailExiste($email)) {
                    $erreurs[] = 'Cette adresse email est déjà utilisée.';
                } else {
                    $success = $utilisateur->modifierProfil($identifiant, $email, $heureMin, $heureMax);
                }
            }

            // Réafficher les valeurs saisies, y compris après une erreur.
            $profil['email'] = $email;
            $profil['heureMin'] = $heureMin;
            $profil['heureMax'] = $heureMax;
        }

        $template = $this->getTwig()->load('profil_page.html.twig');
        echo $template->render([
            'menu' => 'profil',
            'titre_page' => 'Mon profil',
            'utilisateur' => $profil,
            'erreurs' => $erreurs,
            'success' => $success,
        ]);
    }
}