<?php

// src/Entity/DevisItem.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class DevisItem
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $description;

    #[ORM\Column]
    private int $quantite;

    #[ORM\Column]
    private float $prixUnitaire;

    #[ORM\Column]
    private float $total;
    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $tva = null;

    #[ORM\ManyToOne(targetEntity: Devis::class, inversedBy: 'items')]
    private Devis $devis;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getDevis(): Devis
    {
        return $this->devis;
    }

    public function setDevis(Devis $devis): void
    {
        $this->devis = $devis;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): void
    {
        $this->total = $total;
    }

    public function getPrixUnitaire(): float
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(float $prixUnitaire): void
    {
        $this->prixUnitaire = $prixUnitaire;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): void
    {
        $this->quantite = $quantite;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
    public function getTva(): ?float
    {
        return $this->tva;
    }

    public function setTva(?float $tva): self
    {
        $this->tva = $tva;
        return $this;
    }

    public function getTotalHT(): float
    {
        return $this->quantite * $this->prixUnitaire;
    }

    public function getMontantTVA(): float
    {
        if ($this->tva === null) return 0;
        return $this->getTotalHT() * ($this->tva / 100);
    }

    public function getTotalTTC(): float
    {
        return $this->getTotalHT() + $this->getMontantTVA();
    }
}
