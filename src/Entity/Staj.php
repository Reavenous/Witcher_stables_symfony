<?php

namespace App\Entity;

use App\Repository\StajRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StajRepository::class)]
class Staj
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazev_staje = null;

    #[ORM\Column(length: 255)]
    private ?string $majitel = null;

    #[ORM\Column]
    private ?bool $ma_ochranu_proti_priseram = null;

    #[ORM\Column]
    private ?int $kapacita_koni = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY)]
    private array $prijimane_meny = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazevStaje(): ?string
    {
        return $this->nazev_staje;
    }

    public function setNazevStaje(string $nazev_staje): static
    {
        $this->nazev_staje = $nazev_staje;

        return $this;
    }

    public function getMajitel(): ?string
    {
        return $this->majitel;
    }

    public function setMajitel(string $majitel): static
    {
        $this->majitel = $majitel;

        return $this;
    }

    public function isMaOchranuProtiPriseram(): ?bool
    {
        return $this->ma_ochranu_proti_priseram;
    }

    public function setMaOchranuProtiPriseram(bool $ma_ochranu_proti_priseram): static
    {
        $this->ma_ochranu_proti_priseram = $ma_ochranu_proti_priseram;

        return $this;
    }

    public function getKapacitaKoni(): ?int
    {
        return $this->kapacita_koni;
    }

    public function setKapacitaKoni(int $kapacita_koni): static
    {
        $this->kapacita_koni = $kapacita_koni;

        return $this;
    }

    public function getPrijimaneMeny(): array
    {
        return $this->prijimane_meny;
    }

    public function setPrijimaneMeny(array $prijimane_meny): static
    {
        $this->prijimane_meny = $prijimane_meny;

        return $this;
    }
}
