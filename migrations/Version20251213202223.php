<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251213202223 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE member ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, CHANGE sha512_pass sha512_pass VARCHAR(128) DEFAULT NULL, CHANGE email email VARCHAR(180) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_70E4FA78E7927C74 ON member (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_70E4FA78E7927C74 ON `member`');
        $this->addSql('ALTER TABLE `member` DROP roles, DROP password, CHANGE email email VARCHAR(128) NOT NULL, CHANGE sha512_pass sha512_pass VARCHAR(128) NOT NULL');
    }
}
