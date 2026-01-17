<?php

declare(strict_types=1);

namespace App\Tests\Controller\Feedback;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Factory\RegistrationFactory;
use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class CreateCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(10);
        SponsorFactory::createMany(5);
    }

    public function userMustBeRegisteredToAccessForm(ControllerTester $I): void
    {
        SponsorFactory::createMany(5);
        $member = MemberFactory::createOne();
        $event = EventFactory::createOne();

        $I->amLoggedInAs($member);
        $I->amOnPage('/event/'.$event->getId().'/feedback');

        $I->seeInCurrentUrl('/event/'.$event->getId());
        $I->see('Vous devez être inscrit pour laisser un avis.');
    }

    public function memberCanPostNewFeedback(ControllerTester $I): void
    {
        SponsorFactory::createMany(5);
        $member = MemberFactory::createOne();
        $event = EventFactory::createOne(['name' => 'Sortie Ski']);
        $I->grabService('doctrine')->getManager()->clear();
        RegistrationFactory::createOne(['member' => $member, 'event' => $event]);

        $I->amLoggedInAs($member);
        $I->amOnPage('/event/'.$event->getId().'/feedback');

        $I->selectOption('input[name="feedback[grade]"]', '5');
        $I->fillField('feedback[comment]', 'Cétait incroyable !');
        $I->click('Envoyer');

        $I->seeResponseCodeIsSuccessful();
        $I->seeInCurrentUrl('/event/'.$event->getId());

        $comments = array_map(function ($text) {
            return trim($text, " \n\r\t\v\0\"");
        }, $I->grabMultiple('.card-text'));

        $I->assertContains('Cétait incroyable !', $comments);
    }
}
