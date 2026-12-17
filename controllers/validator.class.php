<?php
 
class Validator
{
    private array $regles; // Les règles de validation à vérifier
    private array $messagesErreurs = []; // Les messages d'erreurs standardisés.
 
    /**
     * @brief Constructeur de la classe Validator qui prend en paramètre un tableau de règles de validation.
     *
     * @param array $regles Un tableau associatif définissant les règles de validation pour chaque champ.
     */
    public function __construct(array $regles)
    {
        $this->regles = $regles;
    }
 
    /**
     * @brief Valide les données fournies par rapport aux règles de validation définies.
     *
     * @param array $donnees Un tableau associatif des données du formulaire.
     * @return bool Retourne true si toutes les validations sont réussies, false sinon.
     */
    public function valider(array $donnees): bool
    {
        $valide = true;
        $this->messagesErreurs = []; // Réinitialisation des erreurs à chaque validation
 
        foreach ($this->regles as $champ => $reglesChamp)
        {
            $valeur = $donnees[$champ] ?? null;
 
            if (!$this->validerChamp($champ, $valeur, $reglesChamp, $donnees))
            {
                $valide = false;
            }
        }
 
        return $valide;
    }
 
    /**
     * @brief Valide un champ spécifique en fonction de ses règles.
     *
     * @param string $champ Le nom du champ.
     * @param mixed $valeur La valeur du champ.
     * @param array $regles Un tableau de règles pour le champ.
     * @param array $donnees Les données du formulaire, utilisées pour comparer deux champs.
     * @return bool Retourne true si toutes les validations du champ sont réussies, false sinon.
     */
    private function validerChamp(string $champ, mixed $valeur, array $regles, array $donnees): bool
    {
        $estValide = true;
 
        // 1. Vérification de la règle "obligatoire" avant toute autre validation.
        if (isset($regles['obligatoire']) && $regles['obligatoire'] && empty($valeur))
        {
            $this->messagesErreurs[] = "Le champ $champ est obligatoire.";
            return false; // Arrêter ici si le champ est obligatoire et vide
        }
 
        // 2. Si le champ est vide et non obligatoire, aucune autre validation n'est nécessaire
        if (empty($valeur) && (!isset($regles['obligatoire']) || !$regles['obligatoire']))
        {
            return true;
        }
 
        // Validation des autres règles pour les champs non vides ou obligatoires remplis.
        foreach ($regles as $regle => $parametre)
        {
            switch ($regle)
            {
                case 'type':
                    if ($parametre === 'string' && !is_string($valeur))
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit être une chaîne de caractères.";
                        $estValide = false;
                    }
                    elseif ($parametre === 'integer' && !filter_var($valeur, FILTER_VALIDATE_INT))
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit être un nombre entier.";
                        $estValide = false;
                    }
                    elseif ($parametre === 'numeric' && !is_numeric($valeur))
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit être une valeur numérique.";
                        $estValide = false;
                    }
                    elseif ($parametre === 'heure' && $this->heureComplete($valeur) === null)
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit contenir une heure valide.";
                        $estValide = false;
                    }
                    elseif ($parametre === 'dateheure' && $this->lireDateHeure($valeur) === null)
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit contenir une date et une heure valides.";
                        $estValide = false;
                    }
                    elseif ($parametre === 'array' && !is_array($valeur))
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit contenir un tableau valide.";
                        $estValide = false;
                    }
                    break;
                case 'longueur_min':
                    if (strlen($valeur) < $parametre)
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit comporter au moins $parametre caractères.";
                        $estValide = false;
                    }
                    break;
                case 'longueur_max':
                    if (strlen($valeur) > $parametre)
                    {
                        $this->messagesErreurs[] = "Le champ $champ ne doit pas dépasser $parametre caractères.";
                        $estValide = false;
                    }
                    break;
                case 'longueur_exacte':
                    if (strlen($valeur) !== $parametre)
                    {
                        $this->messagesErreurs[] = "Le champ $champ doit comporter exactement $parametre caractères.";
                        $estValide = false;
                    }
                    break;
                case 'format':
                    if (is_string($parametre) && !preg_match($parametre, $valeur))
                    {
                        $this->messagesErreurs[] = "Le format du champ $champ est invalide.";
                        $estValide = false;
                    }
                    elseif ($parametre === FILTER_VALIDATE_EMAIL && !filter_var($valeur, FILTER_VALIDATE_EMAIL))
                    {
                        $this->messagesErreurs[] = "L'adresse email est invalide.";
                        $estValide = false;
                    }
                    elseif ($parametre === FILTER_VALIDATE_URL && !filter_var($valeur, FILTER_VALIDATE_URL))
                    {
                        $this->messagesErreurs[] = "L'URL du site web est invalide.";
                        $estValide = false;
                    }
                    break;
                case 'plage_min':
                    if ($valeur < $parametre)
                    {
                        $this->messagesErreurs[] = "La valeur de $champ doit être au minimum $parametre.";
                        $estValide = false;
                    }
                    break;
                case 'plage_max':
                    if ($valeur > $parametre)
                    {
                        $this->messagesErreurs[] = "La valeur de $champ ne doit pas dépasser $parametre.";
                        $estValide = false;
                    }
                    break;
                case 'heure_apres':
                    // $parametre contient le nom du champ qui donne l'heure de début.
                    $debut = $this->heureComplete($donnees[$parametre] ?? null);
                    $fin = $this->heureComplete($valeur);
 
                    // Dans le profil, minuit en heure de fin représente la fin de journée.
                    if ($debut !== null && $fin !== null && $fin !== '00:00:00' && $fin <= $debut)
                    {
                        $this->messagesErreurs[] = "L'heure de fin doit être après l'heure de début.";
                        $estValide = false;
                    }
                    break;
                case 'dateheure_apres':
                    // $parametre contient le nom du champ qui donne la date de début.
                    $dateDebut = $this->lireDateHeure($donnees[$parametre] ?? null);
                    $dateFin = $this->lireDateHeure($valeur);
 
                    if ($dateDebut !== null && $dateFin !== null && $dateFin <= $dateDebut)
                    {
                        $this->messagesErreurs[] = "La date de fin doit être après la date de début.";
                        $estValide = false;
                    }
                    break;
                case 'identique_a':
                    // À l'inscription, on compare la confirmation avec le champ motDePasse.
                    $valeurAConfirmer = $donnees[$parametre] ?? '';
 
                    if ($valeurAConfirmer !== '' && $valeur !== $valeurAConfirmer)
                    {
                        $this->messagesErreurs[] = "La confirmation ne correspond pas à la première saisie.";
                        $estValide = false;
                    }
                    break;
                case 'utilisateur_existe':
                    // $parametre est un objet UtilisateurDao, $valeur le tableau des identifiants
                    foreach ($valeur as $identifiantCollab)
                    {
                        if (!$parametre->identifiantExiste($identifiantCollab))
                        {
                            $this->messagesErreurs[] = "L'utilisateur $identifiantCollab n'existe pas.";
                            $estValide = false;
                        }
                    }
                    break;
            }
        }
 
        return $estValide;
    }
 
    /**
     * @brief Vérifie une heure et la met au format HH:MM:SS pour permettre la comparaison.
     *
     * @param mixed $heure La valeur du champ horaire.
     * @return string|null L'heure au format HH:MM:SS, ou null si elle est invalide.
     */
    private function heureComplete(mixed $heure): ?string
    {
        if (!is_string($heure))
        {
            return null;
        }
 
        // Accepte les heures de 00:00 à 23:59, avec ou sans les secondes.
        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/D', $heure))
        {
            return null;
        }
 
        if (strlen($heure) === 5)
        {
            return $heure . ':00';
        }
 
        return $heure;
    }
 
    /**
     * @brief Lit une valeur venant d'un champ datetime-local.
     *
     * @param mixed $valeur La valeur du champ (AAAA-MM-JJTHH:MM).
     * @return DateTime|null La date, ou null si elle est invalide.
     */
    private function lireDateHeure(mixed $valeur): ?DateTime
    {
        if (!is_string($valeur))
        {
            return null;
        }
 
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $valeur);
 
        // La comparaison refuse les dates impossibles comme le 31 février.
        return $date && $date->format('Y-m-d\TH:i') === $valeur ? $date : null;
    }
 
    /**
     * @brief Retourne les messages d'erreur générés lors de la validation.
     *
     * @return array Un tableau contenant les messages d'erreur pour chaque champ non valide.
     */
    public function getMessagesErreurs(): array
    {
        return $this->messagesErreurs;
    }
}