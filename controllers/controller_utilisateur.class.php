<?php

<<<<<<< HEAD
class ControllerUtilisateur extends Controller
{
=======
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ControllerUtilisateur extends Controller {
>>>>>>> mdp_oublie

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

    private function envoyerEmailReset(string $destinataire, string $lienReset): bool {
        $mail = new PHPMailer();

        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';

        // Expéditeur et destinataire
        $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
        $mail->addAddress($destinataire);

        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = 'Réinitialisation de votre mot de passe - Organismart';
        $mail->Body = "
            <h2>Réinitialisation de mot de passe</h2>
            <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
            <p>Cliquez sur le lien ci-dessous (valable 1 heure) :</p>
            <p><a href=\"$lienReset\">Réinitialiser mon mot de passe</a></p>
            <p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.</p>";
        $mail->AltBody = "Lien de réinitialisation (valable 1h) : $lienReset";

        return $mail->send();
    }

    // Page + traitement de la demande de mot de passe oublié
    public function motDePasseOublie(): void {
        $erreurs = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($this->lireChamp('email'));

            $regles = ['email' => ['obligatoire' => true, 'type' => 'string', 'format' => FILTER_VALIDATE_EMAIL]];
            $validator = new Validator($regles);

            if ($validator->valider(['email' => $email])) {
                $utilisateurDao = new UtilisateurDao($this->getPdo());
                $utilisateur = $utilisateurDao->findByEmail($email);

                if ($utilisateur !== null) {
                    $token = bin2hex(random_bytes(32)); // token aléatoire de 64 caractère
                    $expiration = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');

                    if ($utilisateurDao->sauvegarderResetToken($email, $token, $expiration)) {
                        $protocole = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                        $host = $_SERVER['HTTP_HOST'];
                        $dossier = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                        $lien = "$protocole://$host$dossier/index.php?controller=utilisateur&methode=reinitialiserMotDePasse&token=$token";

                        $this->envoyerEmailReset($email, $lien);
                    }
                }
                // Message identique que l'email existe ou non (sécurité)
                $success = true;
            } else {
                $erreurs = $validator->getMessagesErreurs();
            }
        }

        $template = $this->getTwig()->load('forgot_password_page.html.twig');
        echo $template->render([
            'menu' => 'connexion',
            'titre_page' => 'Mot de passe oublié',
            'erreurs' => $erreurs,
            'success' => $success,
        ]);
    }

    // Page + traitement de la saisie du nouveau mot de passe
    public function reinitialiserMotDePasse(): void {
        $erreurs = [];
        $success = false;
        $token = $_GET['token'] ?? '';

        $utilisateurDao = new UtilisateurDao($this->getPdo());
        $utilisateur = ($token !== '') ? $utilisateurDao->findByResetToken($token) : null;

        if ($utilisateur === null) {
            $erreurs[] = 'Ce lien de réinitialisation est invalide ou a expiré.';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mdp = $this->lireChamp('motDePasse');
            $confirmation = $this->lireChamp('confirmation');

            $regles = ['motDePasse' => ['obligatoire' => true, 'type' => 'string', 'longueur_min' => 12, 'format' => '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/s'], 'confirmation' => ['obligatoire' => true, 'type' => 'string', 'identique_a' => 'motDePasse']];

            $validator = new Validator($regles);

            if ($validator->valider(['motDePasse' => $mdp, 'confirmation' => $confirmation])) {
                if ($utilisateurDao->updateMotDePasse($utilisateur->getIdentifiant(), $mdp)) {
                    $success = true;
                } else {
                    $erreurs[] = 'Une erreur est survenue lors de la mise à jour du mot de passe.';
                }
            } else {
                $erreurs = $validator->getMessagesErreurs();
            }
        }

        $template = $this->getTwig()->load('reset_password_page.html.twig');
        echo $template->render([
            'menu' => 'connexion',
            'titre_page' => 'Nouveau mot de passe',
            'erreurs' => $erreurs,
            'success' => $success,
            'tokenValide' => ($utilisateur !== null),
        ]);
    }
}
