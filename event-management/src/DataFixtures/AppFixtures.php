<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $Venue->setTitle('First Task');
        $Task->setDescription('This is the description of the first task.');
        $Task->setIsCompleted(false);
        $Task->setCreatedAt(new \DateTimeImmutable());





        $manager->persist($product);

        $manager->flush();
    }
}
