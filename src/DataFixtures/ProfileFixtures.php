<?php

namespace App\DataFixtures;

use App\Entity\Profile;
use App\Entity\Person;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class ProfileFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $profile = new Profile();
        $profile->setUsername('Osama Ayub');
        $profile->setNo('923314828005');

        $hashedPassword = $this->passwordHasher->hashPassword(new Person(), 'ali.ayub1');
        $profile->setPassword($hashedPassword);
        $profile->setUser($this->getReference('person-1', Person::class));
        $manager->persist($profile);

        $profile1 = new Profile();
        $profile1->setUsername('ahmed234');
        $profile1->setNo('92334596923');
        $hashedPassword1 = $this->passwordHasher->hashPassword(new Person(), 'ahmed15');
        $profile1->setPassword($hashedPassword1);
        $profile1->setUser($this->getReference('person-2', Person::class));
        $manager->persist($profile1);

        $profile2 = new Profile();
        $profile2->setUsername('armughan saqib');
        $profile2->setNo('9244563693');
        $hashedPassword2 = $this->passwordHasher->hashPassword(new Person(), 'armughan.saqib');
        $profile2->setPassword($hashedPassword2);
        $profile2->setUser($this->getReference('person-3', Person::class));
        $manager->persist($profile2);

        $manager->flush();
    }
}
?>