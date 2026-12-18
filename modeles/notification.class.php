<?php

class Notification {
    private ?string $code;
    private ?string $contenu;
    private ?string $identifiantUtilisateur;

    public function __construct(
        ?string $identifiant = null,
        ?string $email = null,
        ?string $motDePasse = null,
    ) {
        $this->identifiant = $identifiant;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
    }

    public function getCode(): ?string { return $this->code; }
    public function setCode(?string $code): void { $this->code = $code; }

    public function getContenu(): ?string { return $this->contenu; }
    public function setContenu(?string $contenu): void { $this->contenu = $contenu; }

    public function getIdentifiantUtilisateur(): ?string { return $this->identifiantUtilisateur; }
    public function setIdentifiantUtilisateur(?string $identifiantUtilisateur): void { $this->identifiantUtilisateur = $identifiantUtilisateur; }

}