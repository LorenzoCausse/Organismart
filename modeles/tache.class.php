<?php

class Tache {
    private ?string $code;
    private ?string $titre;
    private ?string $description;
    private ?string $lieu;
    private ?string $heureDeb;
    private ?string $heureFin;
    private ?string $jourDeb;
    private ?string $jourFin;
    private ?string $identifiantUtilisateur;
    private ?string $identifiantCalendrierImp;
    private bool $estTacheAuto;

    public function __construct(
        ?string $code = null,
        ?string $titre = null,
        ?string $description = null,
        ?string $lieu = null,
        ?string $heureDeb = null,
        ?string $heureFin = null,
        ?string $jourDeb = null,
        ?string $jourFin = null,
        ?string $identifiantUtilisateur = null,
        ?string $identifiantCalendrierImp = null,
        bool $estTacheAuto = false
    ) {
        $this->code = $code;
        $this->titre = $titre;
        $this->description = $description;
        $this->lieu = $lieu;
        $this->heureDeb = $heureDeb;
        $this->heureFin = $heureFin;
        $this->jourDeb = $jourDeb;
        $this->jourFin = $jourFin;
        $this->identifiantUtilisateur = $identifiantUtilisateur;
        $this->identifiantCalendrierImp = $identifiantCalendrierImp;
        $this->estTacheAuto = $estTacheAuto;
    }

    public function getCode(): ?string { return $this->code; }
    public function setCode(?string $code): void { $this->code = $code; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(?string $titre): void { $this->titre = $titre; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getLieu(): ?string { return $this->lieu; }
    public function setLieu(?string $lieu): void { $this->lieu = $lieu; }

    public function getHeureDeb(): ?string { return $this->heureDeb; }
    public function setHeureDeb(?string $heureDeb): void { $this->heureDeb = $heureDeb; }

    public function getHeureFin(): ?string { return $this->heureFin; }
    public function setHeureFin(?string $heureFin): void { $this->heureFin = $heureFin; }

    public function getJourDeb(): ?string { return $this->jourDeb; }
    public function setJourDeb(?string $jourDeb): void { $this->jourDeb = $jourDeb; }

    public function getJourFin(): ?string { return $this->jourFin; }
    public function setJourFin(?string $jourFin): void { $this->jourFin = $jourFin; }

    public function getIdentifiantUtilisateur(): ?string { return $this->identifiantUtilisateur; }
    public function setIdentifiantUtilisateur(?string $identifiantUtilisateur): void { $this->identifiantUtilisateur = $identifiantUtilisateur; }

    public function getIdentifiantCalendrierImp(): ?string { return $this->identifiantCalendrierImp; }
    public function setIdentifiantCalendrierImp(?string $identifiantCalendrierImp): void { $this->identifiantCalendrierImp = $identifiantCalendrierImp; }

    public function getEstTacheAuto(): bool { return $this->estTacheAuto; }
    public function setEstTacheAuto(bool $estTacheAuto): void { $this->estTacheAuto = $estTacheAuto; }

    // Pratique pour envoyer les tâches en JSON (calendrier)
    public function toArray(): array {
        return [
            'code' => $this->code,
            'titre' => $this->titre,
            'description' => $this->description,
            'lieu' => $this->lieu,
            'heureDeb' => $this->heureDeb,
            'heureFin' => $this->heureFin,
            'jourDeb' => $this->jourDeb,
            'jourFin' => $this->jourFin,
            'estTacheAuto' => $this->estTacheAuto,
        ];
    }
}