<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125212805 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `member` (id INT AUTO_INCREMENT NOT NULL, sha512_pass VARCHAR(128) NOT NULL, first_name VARCHAR(30) NOT NULL, last_name VARCHAR(30) NOT NULL, email VARCHAR(128) NOT NULL, address VARCHAR(128) DEFAULT NULL, postal_code VARCHAR(5) DEFAULT NULL, city VARCHAR(64) DEFAULT NULL, phone_num VARCHAR(15) DEFAULT NULL, discriminator VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE organiser (id INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE organiser ADD CONSTRAINT FK_96054AFCBF396750 FOREIGN KEY (id) REFERENCES `member` (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE organiser DROP FOREIGN KEY FK_96054AFCBF396750');
        $this->addSql('DROP TABLE `member`');
        $this->addSql('DROP TABLE organiser');
    }
}
