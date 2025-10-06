<?php

namespace App\Entity;

use App\Repository\ParticipationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParticipationRepository::class)]
class Participation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomDonner = null;

    #[ORM\Column(length: 255)]
    private ?string $groupeSanguin = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $lie_a_une_Campagne = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomDonner(): ?string
    {
        return $this->nomDonner;
    }

    public function setNomDonner(string $nomDonner): static
    {
        $this->nomDonner = $nomDonner;

        return $this;
    }

    public function getGroupeSanguin(): ?string
    {
        return $this->groupeSanguin;
    }

    public function setGroupeSanguin(string $groupeSanguin): static
    {
        $this->groupeSanguin = $groupeSanguin;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getLieAUneCampagne(): ?string
    {
        return $this->lie_a_une_Campagne;
    }

    public function setLieAUneCampagne(string $lie_a_une_Campagne): static
    {
        $this->lie_a_une_Campagne = $lie_a_une_Campagne;

        return $this;
    }
}
