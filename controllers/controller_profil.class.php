<?php

class ControllerProfil extends Controller {

    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(): void {

        $identifiant = $_SESSION['utilisateur']['identifiant'];
        $utilisateurModel = new Utilisateur($this->getPdo());
        $erreurs = [];
        $success = false;

        $post = $this->getPost();

        // Si le formulaire a été envoyer 
        if ($post != null) {
            $heureMin = $post['heureMin'] ?? '';
            $heureMax = $post['heureMax'] ?? '';

            if ($heureMin == '' || $heureMax == '') {
                $erreurs[] = 'Veuillez sélectionner une heure de début et de fin.';
            } elseif ($heureMin >= $heureMax && $heureMax !== '00:00:00') {
                $erreurs[] = "L'heure de début doit être inférieure à l'heure de fin.";
            }

            if (empty($erreurs)) {
                $utilisateurModel->modifierHoraires($identifiant, $heureMin, $heureMax);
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