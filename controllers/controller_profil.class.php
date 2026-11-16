<?php

class ControllerProfil extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {

        
        $identifiant = $_SESSION['utilisateur']['identifiant'];
        $utilisateurModel = new Utilisateur($this->getPdo());
        $infosUtilisateur = $utilisateurModel->recupererProfil($identifiant);
        $email = $infosUtilisateur['email'];
        $erreurs = [];
        $success = false;

        $post = $this->getPost();

        // Si le formulaire a été envoyer 
        if ($post != null) {
            $email = $post['email'] ?? '';
            $heureMin = $post['heureMin'] ?? '';
            $heureMax = $post['heureMax'] ?? '';

            // Vérification de base pour l'horaire
            if ($heureMin == '' || $heureMax == '') {
                $erreurs[] = 'Veuillez sélectionner une heure de début et de fin.';
            } elseif ($heureMin >= $heureMax && $heureMax !== '00:00:00') {
                $erreurs[] = "L'heure de début doit être inférieure à l'heure de fin.";
            }

            // Vérification de base pour l'email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'adresse email n'est pas valide.";
            } elseif ($email !== $infosUtilisateur['email'] && $utilisateurModel->emailExiste($email)) {
                $erreurs[] = 'Cette adresse email est déjà utilisée.';
            }

            if (empty($erreurs)) {
                $utilisateurModel->modifierProfil($identifiant, $email, $heureMin, $heureMax);
                $success = true;
            }
        }

        // On récupère les informations fraîches de l'utilisateur depuis la BDD
        $infosUtilisateur = $utilisateurModel->recupererProfil($identifiant);

        $template = $this->getTwig()->load('profil_page.html.twig');
        echo $template->render([
            'menu' => 'profil',
            'titre_page' => 'Mon Profil',
            'utilisateur' => $infosUtilisateur,
            'erreurs' => $erreurs,
            'success' => $success
        ]);
    }
}

?>