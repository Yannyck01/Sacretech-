<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125214118 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE event_sponsor (event_id INT NOT NULL, sponsor_id INT NOT NULL, INDEX IDX_4DB607B71F7E88B (event_id), INDEX IDX_4DB607B12F7FB51 (sponsor_id), PRIMARY KEY (event_id, sponsor_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE registration (registered_at DATETIME NOT NULL, present TINYINT(1) NOT NULL, member_id INT NOT NULL, event_id INT NOT NULL, INDEX IDX_62A8A7A77597D3FE (member_id), INDEX IDX_62A8A7A771F7E88B (event_id), PRIMARY KEY (member_id, event_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE event_sponsor ADD CONSTRAINT FK_4DB607B71F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE event_sponsor ADD CONSTRAINT FK_4DB607B12F7FB51 FOREIGN KEY (sponsor_id) REFERENCES sponsor (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A77597D3FE FOREIGN KEY (member_id) REFERENCES `member` (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A771F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE event ADD organiser_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7A0631C12 FOREIGN KEY (organiser_id) REFERENCES organiser (id)');
        $this->addSql('CREATE INDEX IDX_3BAE0AA7A0631C12 ON event (organiser_id)');
        $this->addSql('ALTER TABLE view ADD event_id INT DEFAULT NULL, ADD member_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE view ADD CONSTRAINT FK_FEFDAB8E71F7E88B7597D3FE FOREIGN KEY (event_id, member_id) REFERENCES registration (event_id, member_id)');
        $this->addSql('CREATE INDEX IDX_FEFDAB8E71F7E88B7597D3FE ON view (event_id, member_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event_sponsor DROP FOREIGN KEY FK_4DB607B71F7E88B');
        $this->addSql('ALTER TABLE event_sponsor DROP FOREIGN KEY FK_4DB607B12F7FB51');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A77597D3FE');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A771F7E88B');
        $this->addSql('DROP TABLE event_sponsor');
        $this->addSql('DROP TABLE registration');
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7A0631C12');
        $this->addSql('DROP INDEX IDX_3BAE0AA7A0631C12 ON event');
        $this->addSql('ALTER TABLE event DROP organiser_id');
        $this->addSql('ALTER TABLE view DROP FOREIGN KEY FK_FEFDAB8E71F7E88B7597D3FE');
        $this->addSql('DROP INDEX IDX_FEFDAB8E71F7E88B7597D3FE ON view');
        $this->addSql('ALTER TABLE view DROP event_id, DROP member_id');
    }
}
