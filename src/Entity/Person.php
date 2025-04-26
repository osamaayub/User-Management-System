<?php

namespace App\Entity;

use App\Repository\PersonRepository;
use Doctrine\ORM\Mapping as ORM;
use Apiplatform\Metadata\ApiResource;
use Symfony\Component\Serializer\Annotation\Groups;


use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ApiResource(
    normalizationContext:['groups'=>['user:read']],
    denormalizationContext:['groups'=>['user:write']]
)]


#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[ORM\Table(name: '`person`')]  // You can keep the name `person` for the table, or adjust accordingly
class Person implements  PasswordAuthenticatedUserInterface,UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]

    #[Groups(['user:read'])]
    //user can only read data ysing this attribute
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    // user can write and read this data
    #[Groups(['user:read','user:write'])]
    private ?string $email = null;

    #[ORM\Column(length: 150)]
    #[Groups(['user:read','user:write'])]
    private ?string $username = null;  // Make sure this is defined in your entity



    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\OneToOne(mappedBy: 'user', cascade: ['persist', 'remove'])]
    private ?Profile $profile = null;


    // Getter for the 'username' property
    public function getUsername(): ?string
    {
        return $this->username;
    }

    // Setter for the 'username' property
    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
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

    // Implementing UserInterface method
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }


    // Implementing PasswordAuthenticatedUserInterface method
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    // Implementing eraseCredentials() method
    public function eraseCredentials(): void
    {
        // If you have any sensitive, temporary data (e.g., plaintext password), clear it here
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getProfile(): ?Profile
    {
        return $this->profile;
    }

    public function setProfile(Profile $profile): static
    {
        // set the owning side of the relation if necessary
        

        $this->profile = $profile;

        return $this;
    }
}
?>