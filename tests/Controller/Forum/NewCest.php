<?php

declare(strict_types=1);

namespace App\Tests\Controller\Forum;

use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class NewCest
{
    public function anonymousIsRedirectedToLogin(ControllerTester $I): void
    {
        $I->amOnPage('/forum/new');
        $I->seeInCurrentUrl('/login');
    }

    public function memberCanAccessNewTopicForm(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/forum/new');
        $I->seeResponseCodeIsSuccessful();
    }

    public function memberCanCreateTopic(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/forum/new');
        $I->fillField('forum_topic[title]', 'Sujet Test');
        $I->fillField('forum_topic[content]', 'Contenu du sujet');
        $I->click('Créer');
        $I->seeResponseCodeIsSuccessful();
        $titles = array_map('trim', $I->grabMultiple('.card-title'));
        $I->assertContains('Sujet Test', $titles);
    }
}
