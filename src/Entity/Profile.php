<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\ProfileRepository;
use Apiplatform\Metadata\ApiResource;
use Symfony\Component\Serializer\Annotation\Groups;


#[ApiResource(
    normalizationContext:['user:read'],
    denormalizationContext:['user:write']
)]

#[ORM\Entity(repositoryClass: ProfileRepository::class)]
#[ORM\Table(name: '`profile`')]
class Profile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]

    #[Groups(['user:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Groups(['user:read','user:write'])]
    private ?string $username = null;

    #[ORM\Column]
    #[Groups(['user:read','user:write'])]
    private ?string $no = null;

    #[ORM\Column]
    private ?string $password = null;

    // One-to-One relation to Person (Owning side)
    #[ORM\OneToOne(targetEntity: Person::class, inversedBy: 'profile',cascade:['persist'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $user = null;

    // Getter for user (Person)
    public function getUser(): ?Person
    {
        return $this->user;
    }

    // Setter for user (Person)
    public function setUser(?Person $user): static
    {
        $this->user = $user;

        return $this;
    }

    // Getter for username
    public function getUsername(): ?string
    {
        return $this->username;
    }

    // Setter for username
    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    // Getter for no (e.g., phone number, other unique identifier)
    public function getNo(): ?string
    {
        return $this->no;
    }

    // Setter for no (e.g., phone number, other unique identifier)
    public function setNo(string $no): static
    {
        $this->no = $no;

        return $this;
    }

    // Getter for password
    public function getPassword(): ?string
    {
        return $this->password;
    }

    // Setter for password
    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }
}
?>