<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Person;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PersonFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Creating Person entities
        $person = new Person();
        $person->setUsername('Ali.ayub1');
        $hashedPassword = $this->passwordHasher->hashPassword(new Person(), 'ali.ayub1');
        $person->setPassword($hashedPassword);  // Set the hashed password
        $person->setEmail('ali.ayub13@yahoo.com');
        $person->setRoles(['ROLE_USER']);  // Correct role syntax
        $this->addReference('person-1', $person);
        $manager->persist($person);

        $person1 = new Person();
        $person1->setUsername('ahmed234');
        $person1->setEmail('ahmed.iftikhar@gmail.com');
        $hashedPassword1 = $this->passwordHasher->hashPassword(new Person(), 'ahmed15');
        $person1->setPassword($hashedPassword1);  // Set the hashed password
        $person1->setRoles(['ROLE_USER']);  // Correct role syntax
        $this->addReference('person-2', $person1);
        $manager->persist($person1);

        $person2 = new Person();
        $person2->setUsername('armughan saqib');
        $person2->setEmail('armughan.saqib@gmail.com');
        $hashedPassword2 = $this->passwordHasher->hashPassword(new Person(), 'armughan.saqib');
        $person2->setPassword($hashedPassword2);  // Set the hashed password
        $person2->setRoles(['ROLE_USER']);  // Correct role syntax
        $this->addReference('person-3', $person2);
        $manager->persist($person2);

        // Persisting all entities
        $manager->flush();
    }
}
?>