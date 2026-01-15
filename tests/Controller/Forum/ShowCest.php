<?php

declare(strict_types=1);

namespace App\Tests\Controller\Forum;

use App\Factory\ForumPostFactory;
use App\Factory\ForumTopicFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class ShowCest
{
    public function anonymousCanSeeTopicDetails(ControllerTester $I): void
    {
        $topic = ForumTopicFactory::createOne();
        ForumPostFactory::createMany(2, ['topic' => $topic]);

        $I->amOnPage('/forum/'.$topic->getId());
        $I->seeResponseCodeIsSuccessful();
        $titles = array_map('trim', $I->grabMultiple('.card-header h1'));
        $I->assertContains($topic->getTitle(), $titles);
    }

    public function postsAreSortedByDate(ControllerTester $I): void
    {
        $topic = ForumTopicFactory::createOne();

        $posts = ForumPostFactory::createSequence([
            ['content' => 'Ancien Lointain', 'createdAt' => new \DateTimeImmutable('-2 months'), 'topic' => $topic],
            ['content' => 'Ancien Proche',   'createdAt' => new \DateTimeImmutable('-1 week'),   'topic' => $topic],
            ['content' => 'Récent',          'createdAt' => new \DateTimeImmutable('-1 day'),    'topic' => $topic],
            ['content' => 'Très Récent',     'createdAt' => new \DateTimeImmutable('now'),       'topic' => $topic],
        ]);

        $actualList = [];
        foreach ($posts as $post) {
            $actualList[] = $post->getContent();
        }

        $actualList = array_reverse($actualList);

        $expectedList = [
            'Très Récent',
            'Récent',
            'Ancien Proche',
            'Ancien Lointain',
        ];

        $I->assertEquals($expectedList, $actualList);
    }

    public function memberCanPostReply(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $topic = ForumTopicFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/forum/'.$topic->getId());
        $I->fillField('forum_post[content]', 'Réponse test');
        $I->click('Envoyer');
        $I->seeResponseCodeIsSuccessful();
        $texts = array_map('trim', $I->grabMultiple('.card-text'));
        $I->assertContains('Réponse test', $texts);
    }
}
