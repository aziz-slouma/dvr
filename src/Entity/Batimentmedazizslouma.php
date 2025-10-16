<?php

namespace App\Entity;

use App\Repository\BatimentmedazizsloumaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BatimentmedazizsloumaRepository::class)]
class Batimentmedazizslouma
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $nb_etage = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateconstruction = null;

    #[ORM\Column(length: 255)]
    private ?string $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbEtage(): ?int
    {
        return $this->nb_etage;
    }

    public function setNbEtage(int $nb_etage): static
    {
        $this->nb_etage = $nb_etage;

        return $this;
    }

    public function getDateconstruction(): ?\DateTime
    {
        return $this->dateconstruction;
    }

    public function setDateconstruction(\DateTime $dateconstruction): static
    {
        $this->dateconstruction = $dateconstruction;

        return $this;
    }

    public function getDisponible(): ?string
    {
        return $this->disponible;
    }

    public function setDisponible(string $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }
}
