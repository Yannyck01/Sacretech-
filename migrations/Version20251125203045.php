<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125203045 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) NOT NULL, type_event VARCHAR(255) NOT NULL, address VARCHAR(128) NOT NULL, postal_code VARCHAR(5) NOT NULL, city VARCHAR(64) NOT NULL, date_event DATE NOT NULL, start_time TIME NOT NULL, end_time TIME DEFAULT NULL, max_npeople INT NOT NULL, description VARCHAR(1024) DEFAULT NULL, organiser_id INT DEFAULT NULL, INDEX IDX_3BAE0AA7A0631C12 (organiser_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE event_sponsor (event_id INT NOT NULL, sponsor_id INT NOT NULL, INDEX IDX_4DB607B71F7E88B (event_id), INDEX IDX_4DB607B12F7FB51 (sponsor_id), PRIMARY KEY (event_id, sponsor_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `member` (id INT AUTO_INCREMENT NOT NULL, sha512_pass VARCHAR(128) NOT NULL, first_name VARCHAR(30) NOT NULL, last_name VARCHAR(30) NOT NULL, email VARCHAR(128) NOT NULL, address VARCHAR(128) DEFAULT NULL, postal_code VARCHAR(5) DEFAULT NULL, city VARCHAR(64) DEFAULT NULL, phone_num VARCHAR(15) DEFAULT NULL, discriminator VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE organiser (id INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE registration (registered_at DATETIME NOT NULL, present TINYINT(1) NOT NULL, member_id INT NOT NULL, event_id INT NOT NULL, INDEX IDX_62A8A7A77597D3FE (member_id), INDEX IDX_62A8A7A771F7E88B (event_id), PRIMARY KEY (member_id, event_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sponsor (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(30) NOT NULL, description VARCHAR(150) DEFAULT NULL, web_site_url VARCHAR(200) DEFAULT NULL, logo LONGBLOB DEFAULT NULL, contact_number VARCHAR(10) NOT NULL, city VARCHAR(50) DEFAULT NULL, postal_code VARCHAR(10) DEFAULT NULL, email VARCHAR(150) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE view (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, grade INT NOT NULL, comment VARCHAR(255) NOT NULL, event_id INT DEFAULT NULL, member_id INT DEFAULT NULL, INDEX IDX_FEFDAB8E71F7E88B7597D3FE (event_id, member_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7A0631C12 FOREIGN KEY (organiser_id) REFERENCES organiser (id)');
        $this->addSql('ALTER TABLE event_sponsor ADD CONSTRAINT FK_4DB607B71F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE event_sponsor ADD CONSTRAINT FK_4DB607B12F7FB51 FOREIGN KEY (sponsor_id) REFERENCES sponsor (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE organiser ADD CONSTRAINT FK_96054AFCBF396750 FOREIGN KEY (id) REFERENCES `member` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A77597D3FE FOREIGN KEY (member_id) REFERENCES `member` (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A771F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE view ADD CONSTRAINT FK_FEFDAB8E71F7E88B7597D3FE FOREIGN KEY (event_id, member_id) REFERENCES registration (event_id, member_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7A0631C12');
        $this->addSql('ALTER TABLE event_sponsor DROP FOREIGN KEY FK_4DB607B71F7E88B');
        $this->addSql('ALTER TABLE event_sponsor DROP FOREIGN KEY FK_4DB607B12F7FB51');
        $this->addSql('ALTER TABLE organiser DROP FOREIGN KEY FK_96054AFCBF396750');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A77597D3FE');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A771F7E88B');
        $this->addSql('ALTER TABLE view DROP FOREIGN KEY FK_FEFDAB8E71F7E88B7597D3FE');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE event_sponsor');
        $this->addSql('DROP TABLE `member`');
        $this->addSql('DROP TABLE organiser');
        $this->addSql('DROP TABLE registration');
        $this->addSql('DROP TABLE sponsor');
        $this->addSql('DROP TABLE view');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
