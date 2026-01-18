<?php

namespace App\Tests\Controller;

use App\Entity\ForumReport;
use App\Factory\ForumPostFactory;
use App\Factory\ForumReportFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

class ForumReportCest
{
    public function testReportReasonCannotBeEmpty(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $post = ForumPostFactory::createOne();
        $I->amLoggedInAs($member);

        $I->amOnPage('/forum/post/'.$post->getId().'/report');
        $I->fillField('forum_report[reason]', '');
        $I->click('Signaler');

        $I->see('Cette valeur ne doit pas être vide.');
    }

    public function testReportIsLinkedToPostAndMember(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $post = ForumPostFactory::createOne();
        $I->amLoggedInAs($member);

        $I->amOnPage('/forum/post/'.$post->getId().'/report');
        $I->fillField('forum_report[reason]', 'Contenu inapproprié');
        $I->click('Signaler');

        // Vérification en base de données
        $I->seeInRepository(ForumReport::class, [
            'reason' => 'Contenu inapproprié',
            'post' => $post,
            'member' => $member,
        ]);
    }

    public function testCascadeDeleteOnPost(ControllerTester $I): void
    {
        $post = ForumPostFactory::createOne();
        ForumReportFactory::createOne(['post' => $post]);

        $em = $I->grabService('doctrine.orm.entity_manager');

        $em->remove($post);
        $em->flush();

        $I->dontSeeInRepository(ForumReport::class, [
            'post' => $post
        ]);
    }
}
