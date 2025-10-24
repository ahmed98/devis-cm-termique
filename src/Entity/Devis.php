<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Entity\Client;
use App\Entity\DevisItem;

#[ORM\Entity]
class Devis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTime $date;

    #[ORM\Column(length: 50)]
    private string $numero;

    #[ORM\ManyToOne(targetEntity: Client::class)]
    private ?Client $client = null;

    #[ORM\OneToMany(mappedBy: 'devis', targetEntity: DevisItem::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $items;

    #[ORM\Column]
    private float $total = 0;

    /**
     * @var Collection<int, Facture>
     */
    #[ORM\OneToMany(targetEntity: Facture::class, mappedBy: 'devis')]
    private Collection $factures;

    public function __construct()
    {
        $this->items = new ArrayCollection();
        $this->date = new \DateTime();
        $this->numero = $this->generateNumero();
        $this->factures = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getDate(): \DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): void
    {
        $this->date = $date;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): void
    {
        $this->numero = $numero;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): void
    {
        $this->client = $client;
    }

    public function getItems(): Collection
    {
        return $this->items;
    }

    public function setItems(Collection $items): void
    {
        $this->items = $items;
    }

    public function addItem(DevisItem $item): void
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setDevis($this);
        }
    }

    public function removeItem(DevisItem $item): void
    {
        if ($this->items->removeElement($item)) {
            if ($item->getDevis() === $this) {
                $item->setDevis(null);
            }
        }
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getTotalTTC();
        }
        return $total;
    }

    public function setTotal(float $total): void
    {
        $this->total = $total;
    }

    private function generateNumero(): string
    {
        return sprintf('DV-%s-%s', date('Y'), strtoupper(substr(md5(uniqid()), 0, 5)));
    }
    // src/Entity/Devis.php

// Total HT : somme des totaux HT des items
    public function getTotalHT(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getTotalHT();
        }
        return $total;
    }

// Total TVA : somme des montants TVA des items
    public function getTotalTva(): float
    {
        $totalTva = 0;
        foreach ($this->items as $item) {
            $totalTva += $item->getMontantTVA();
        }
        return $totalTva;
    }

    /**
     * @return Collection<int, Facture>
     */
    public function getFactures(): Collection
    {
        return $this->factures;
    }

    public function addFacture(Facture $facture): static
    {
        if (!$this->factures->contains($facture)) {
            $this->factures->add($facture);
            $facture->setDevis($this);
        }

        return $this;
    }

    public function removeFacture(Facture $facture): static
    {
        if ($this->factures->removeElement($facture)) {
            // set the owning side to null (unless already changed)
            if ($facture->getDevis() === $this) {
                $facture->setDevis(null);
            }
        }

        return $this;
    }


}