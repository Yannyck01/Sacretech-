<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\ForumReport;
use App\Factory\ForumPostFactory;
use App\Factory\ForumReportFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class ForumReportCest
{
    public function testReportReasonCannotBeEmpty(ControllerTester $I)
    {
        $report = new ForumReport();
        $report->setReason('');

        $validator = $I->grabService('validator');
        $errors = $validator->validate($report);

        $I->assertGreaterThan(0, count($errors), 'La validation devrait échouer pour un motif vide.');
    }

    public function testPostDeletionCleansReports(ControllerTester $I)
    {
        $author = MemberFactory::createOne();
        $post = ForumPostFactory::createOne();

        ForumReportFactory::createMany(2, [
            'post' => $post,
            'author' => $author,
        ]);

        $em = $I->grabService('doctrine.orm.entity_manager');
        $em->remove($post);
        $em->flush();

        $I->dontSeeInRepository(ForumReport::class, [
            'post' => $post->getId(),
        ]);
    }

    public function testReportIsLinkedToPostAndMember(ControllerTester $I)
    {
        $post = ForumPostFactory::createOne();
        $author = MemberFactory::createOne();

        $report = ForumReportFactory::createOne([
            'post' => $post,
            'author' => $author,
            'reason' => 'Contenu inapproprié',
        ]);

        $I->seeInRepository(ForumReport::class, [
            'id' => $report->getId(),
            'post' => $post->getId(),
            'author' => $author->getId(),
        ]);
    }

    public function testCascadeDeleteOnPost(ControllerTester $I)
    {
        $author = MemberFactory::createOne();
        $post = ForumPostFactory::createOne();

        ForumReportFactory::createOne([
            'post' => $post,
            'author' => $author,
        ]);

        $em = $I->grabService('doctrine.orm.entity_manager');
        $em->remove($post);
        $em->flush();

        $I->dontSeeInRepository(ForumReport::class, [
            'post' => $post->getId(),
        ]);
    }
}
