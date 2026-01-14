<?php

namespace App\DataFixtures;

use App\Factory\CommoditeFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CommoditeFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        CommoditeFactory::createMany(15);

        $manager->flush();
    }
}
