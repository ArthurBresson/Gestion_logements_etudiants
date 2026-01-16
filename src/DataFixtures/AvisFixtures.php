<?php

namespace App\DataFixtures;

use App\Factory\AvisFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AvisFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        AvisFactory::createMany(20);

        $manager->flush();
    }
}
