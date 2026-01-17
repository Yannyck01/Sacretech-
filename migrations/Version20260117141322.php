<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260117141322 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE forum_report DROP FOREIGN KEY FK_DC8044554B89032C');
        $this->addSql('ALTER TABLE forum_report ADD CONSTRAINT FK_DC8044554B89032C FOREIGN KEY (post_id) REFERENCES forum_post (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE forum_report DROP FOREIGN KEY FK_DC8044554B89032C');
        $this->addSql('ALTER TABLE forum_report ADD CONSTRAINT FK_DC8044554B89032C FOREIGN KEY (post_id) REFERENCES forum_post (id)');
    }
}
