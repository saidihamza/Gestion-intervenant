<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260106104242 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE intervention (id INT AUTO_INCREMENT NOT NULL, codectl INT DEFAULT NULL, referencepd INT DEFAULT NULL, codetech INT DEFAULT NULL, numinterv INT NOT NULL, dateinterv DATE NOT NULL, INDEX IDX_D11814ABFB1C06CD (codectl), INDEX IDX_D11814AB4AD6D84D (referencepd), INDEX IDX_D11814AB23F71E42 (codetech), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814ABFB1C06CD FOREIGN KEY (codectl) REFERENCES client (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB4AD6D84D FOREIGN KEY (referencepd) REFERENCES produit (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB23F71E42 FOREIGN KEY (codetech) REFERENCES technicien (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814ABFB1C06CD');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB4AD6D84D');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB23F71E42');
        $this->addSql('DROP TABLE intervention');
        $this->addSql('DROP TABLE user');
    }
}
