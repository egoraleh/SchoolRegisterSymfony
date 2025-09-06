<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250906085704 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE mark (id SERIAL NOT NULL, student_id INT NOT NULL, value INT NOT NULL CHECK ( value >= 1 AND value <= 5 ), PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_6674F271CB944F1A ON mark (student_id)');
        $this->addSql('CREATE TABLE student (id SERIAL NOT NULL, name VARCHAR(100) NOT NULL, surname VARCHAR(100) NOT NULL, patronymic VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE mark ADD CONSTRAINT FK_6674F271CB944F1A FOREIGN KEY (student_id) REFERENCES student (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE mark DROP CONSTRAINT FK_6674F271CB944F1A');
        $this->addSql('DROP TABLE mark');
        $this->addSql('DROP TABLE student');
    }
}
