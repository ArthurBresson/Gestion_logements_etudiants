<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Tests\Support\ControllerTester;

final class HistoryCest
{
    public function accessPage(ControllerTester $I): void
    {
        $I->amOnPage('/espace');
        $I->seeResponseCodeIsSuccessful();
        $I->click("a[href*='/notre-histoire']");
        $I->seeInCurrentUrl('/notre-histoire');
    }

}
