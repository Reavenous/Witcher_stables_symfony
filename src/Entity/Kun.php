<?php

namespace App\Entity;

use App\Repository\KunRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KunRepository::class)]
class Kun
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $jmeno = null;

    #[ORM\Column]
    private ?int $cena_za_den = null;

    #[ORM\Column]
    private ?bool $je_klepna = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $datum_narozeni = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY)]
    private array $vybaveni = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJmeno(): ?string
    {
        return $this->jmeno;
    }

    public function setJmeno(string $jmeno): static
    {
        $this->jmeno = $jmeno;

        return $this;
    }

    public function getCenaZaDen(): ?int
    {
        return $this->cena_za_den;
    }

    public function setCenaZaDen(int $cena_za_den): static
    {
        $this->cena_za_den = $cena_za_den;

        return $this;
    }

    public function isJeKlepna(): ?bool
    {
        return $this->je_klepna;
    }

    public function setJeKlepna(bool $je_klepna): static
    {
        $this->je_klepna = $je_klepna;

        return $this;
    }

    public function getDatumNarozeni(): ?\DateTime
    {
        return $this->datum_narozeni;
    }

    public function setDatumNarozeni(\DateTime $datum_narozeni): static
    {
        $this->datum_narozeni = $datum_narozeni;

        return $this;
    }

    public function getVybaveni(): array
    {
        return $this->vybaveni;
    }

    public function setVybaveni(array $vybaveni): static
    {
        $this->vybaveni = $vybaveni;

        return $this;
    }
}
