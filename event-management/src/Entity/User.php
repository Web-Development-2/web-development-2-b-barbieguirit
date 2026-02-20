<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Venue $Relationships = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRelationships(): ?Venue
    {
        return $this->Relationships;
    }

    public function setRelationships(?Venue $Relationships): static
    {
        $this->Relationships = $Relationships;

        return $this;
    }
}
