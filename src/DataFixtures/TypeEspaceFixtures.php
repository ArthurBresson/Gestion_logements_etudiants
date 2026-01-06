<?php

namespace App\DataFixtures;


use App\Factory\TypeEspaceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TypeEspaceFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        TypeEspaceFactory::createMany(50);

        $manager->flush();
    }
}
