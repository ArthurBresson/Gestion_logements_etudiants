<?php

namespace App\DataFixtures;


use App\Entity\TypeEspace;
use App\Factory\TypeEspaceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TypeEspaceFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $w = json_decode(file_get_contents(__DIR__.'/TypeEspace.json'), true);
        foreach ($w as $k => $v) {
            $TpEsp = new TypeEspace();
            $TpEsp->setCdTpEspace($v['id']);
            $TpEsp->setTpEspLib($v['name']);
            $manager->persist($TpEsp);
        }

        $manager->flush();
    }
}
