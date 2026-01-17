<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260117162432 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7A0631C12');
        $this->addSql('ALTER TABLE organiser DROP FOREIGN KEY FK_96054AFCBF396750');
        $this->addSql('DROP TABLE organiser');
        $this->addSql('DROP INDEX IDX_3BAE0AA7A0631C12 ON event');
        $this->addSql('ALTER TABLE event DROP organiser_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE organiser (id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE organiser ADD CONSTRAINT FK_96054AFCBF396750 FOREIGN KEY (id) REFERENCES member (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE event ADD organiser_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7A0631C12 FOREIGN KEY (organiser_id) REFERENCES organiser (id)');
        $this->addSql('CREATE INDEX IDX_3BAE0AA7A0631C12 ON event (organiser_id)');
    }
}
