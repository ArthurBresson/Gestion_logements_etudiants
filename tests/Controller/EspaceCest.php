<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Espace;
use App\Factory\EspaceFactory;
use App\Tests\Support\ControllerTester;

final class EspaceCest
{
    public function testIndexPage(ControllerTester $I): void
    {
        $factory = EspaceFactory::createMany(20);
        $I->amOnPage('/espace');
        $I->seeResponseCodeIsSuccessful();

        $I->assertSelectorTextContains('h3', 'Liste des logements');

        $I->assertSelectorExists('form[role="search"]');
        $I->assertSelectorExists('input[name="search"]');
    }

    public function searchFormCanBeFilledAndSent(ControllerTester $I): void
    {
        $I->amOnPage('/espace');
        $I->seeResponseCodeIsSuccessful();
        $I->fillField('search', 'foo');
        $I->click('Rechercher');
        $I->seeCurrentRouteIs('app_espace');
        $I->seeInCurrentUrl('search=foo');
    }
}
