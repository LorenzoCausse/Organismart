<?php

class Utilisateur {
    private ?string $identifiant;
    private ?string $email;
    private ?string $motDePasse;
    private ?string $dateCreation;
    private ?string $heureMin;
    private ?string $heureMax;

    public function __construct(
        ?string $identifiant = null,
        ?string $email = null,
        ?string $motDePasse = null,
        ?string $dateCreation = null,
        ?string $heureMin = null,
        ?string $heureMax = null
    ) {
        $this->identifiant = $identifiant;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->dateCreation = $dateCreation;
        $this->heureMin = $heureMin;
        $this->heureMax = $heureMax;
    }

    public function getIdentifiant(): ?string { return $this->identifiant; }
    public function setIdentifiant(?string $identifiant): void { $this->identifiant = $identifiant; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getMotDePasse(): ?string { return $this->motDePasse; }
    public function setMotDePasse(?string $motDePasse): void { $this->motDePasse = $motDePasse; }

    public function getDateCreation(): ?string { return $this->dateCreation; }
    public function setDateCreation(?string $dateCreation): void { $this->dateCreation = $dateCreation; }

    public function getHeureMin(): ?string { return $this->heureMin; }
    public function setHeureMin(?string $heureMin): void { $this->heureMin = $heureMin; }

    public function getHeureMax(): ?string { return $this->heureMax; }
    public function setHeureMax(?string $heureMax): void { $this->heureMax = $heureMax; }
}