<?php

declare(strict_types=1);

namespace App\Tests\Controller\Sponsor;

use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{


    public function sponsorListContainsRightNumberOfSponsors(ControllerTester $I): void
    {
        SponsorFactory::createOne(['name' => 'Tech Solutions']);
        SponsorFactory::createMany(5);

        $I->amOnPage('/sponsor');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Nos Sponsors');
        $I->see('Nos Sponsors', 'h1');

        $I->seeNumberOfElements('.card', 6);

        $I->click('Voir les détails', '.card');
        $I->seeResponseCodeIsSuccessful();
    }

    public function sponsorsAreCorrectlySortedAlphabetically(ControllerTester $I): void
    {
        SponsorFactory::createSequence([
            ['name' => 'Coca Cola'],
            ['name' => 'Apple'],
            ['name' => 'Tesla'],
        ]);

        $I->amOnPage('/sponsor');

        $sponsorNames = array_map(
            fn ($s) => trim($s),
            $I->grabMultiple('h3.card-title')
        );

        $expectedOrder = [
            'Apple',
            'Coca Cola',
            'Tesla',
        ];

        $I->assertEquals($expectedOrder, $sponsorNames);
    }
}
