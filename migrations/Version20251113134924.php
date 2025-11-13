<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251113134924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) NOT NULL, type_event VARCHAR(255) NOT NULL, address VARCHAR(128) NOT NULL, postal_code VARCHAR(5) NOT NULL, city VARCHAR(64) NOT NULL, date_event DATE NOT NULL, start_time TIME NOT NULL, end_time TIME DEFAULT NULL, max_npeople INT NOT NULL, desc_event VARCHAR(1024) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE member (id INT AUTO_INCREMENT NOT NULL, sha512_pass VARCHAR(128) NOT NULL, first_name VARCHAR(30) NOT NULL, laste_name VARCHAR(30) NOT NULL, email VARCHAR(128) NOT NULL, address VARCHAR(128) DEFAULT NULL, postal_code VARCHAR(5) DEFAULT NULL, city VARCHAR(64) DEFAULT NULL, phone_num VARCHAR(15) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE member');
    }
}
