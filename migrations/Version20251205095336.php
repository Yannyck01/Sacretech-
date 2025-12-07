<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251205095336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE feedback (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, grade INT NOT NULL, comment VARCHAR(255) NOT NULL, event_id INT DEFAULT NULL, member_id INT DEFAULT NULL, INDEX IDX_D229445871F7E88B7597D3FE (event_id, member_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE feedback ADD CONSTRAINT FK_D229445871F7E88B7597D3FE FOREIGN KEY (event_id, member_id) REFERENCES registration (event_id, member_id)');
        $this->addSql('ALTER TABLE view DROP FOREIGN KEY `FK_FEFDAB8E71F7E88B7597D3FE`');
        $this->addSql('DROP TABLE view');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE view (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, grade INT NOT NULL, comment VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, event_id INT DEFAULT NULL, member_id INT DEFAULT NULL, INDEX IDX_FEFDAB8E71F7E88B7597D3FE (event_id, member_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE view ADD CONSTRAINT `FK_FEFDAB8E71F7E88B7597D3FE` FOREIGN KEY (event_id, member_id) REFERENCES registration (event_id, member_id)');
        $this->addSql('ALTER TABLE feedback DROP FOREIGN KEY FK_D229445871F7E88B7597D3FE');
        $this->addSql('DROP TABLE feedback');
    }
}
