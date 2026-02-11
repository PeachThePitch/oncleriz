<?php

namespace App\Entity;

use App\Repository\RizRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RizRepository::class)]
class Riz
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40)]
    private ?string $nomRiz = null;

    #[ORM\Column]
    private ?float $prixRiz = null;

    #[ORM\Column(length: 40)]
    private ?string $paysRiz = null;

    #[ORM\Column(length: 255)]
    private ?string $descriptionRiz = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomRiz(): ?string
    {
        return $this->nomRiz;
    }

    public function setNomRiz(string $nomRiz): static
    {
        $this->nomRiz = $nomRiz;

        return $this;
    }

    public function getPrixRiz(): ?float
    {
        return $this->prixRiz;
    }

    public function setPrixRiz(float $prixRiz): static
    {
        $this->prixRiz = $prixRiz;

        return $this;
    }

    public function getPaysRiz(): ?string
    {
        return $this->paysRiz;
    }

    public function setPaysRiz(string $paysRiz): static
    {
        $this->paysRiz = $paysRiz;

        return $this;
    }

    public function getDescriptionRiz(): ?string
    {
        return $this->descriptionRiz;
    }

    public function setDescriptionRiz(string $descriptionRiz): static
    {
        $this->descriptionRiz = $descriptionRiz;

        return $this;
    }
}
