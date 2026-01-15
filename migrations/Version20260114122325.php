<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260114122325 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE kun (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, jmeno VARCHAR(255) NOT NULL, cena_za_den INTEGER NOT NULL, je_klepna BOOLEAN NOT NULL, datum_narozeni DATE NOT NULL, vybaveni CLOB NOT NULL)');
        $this->addSql('CREATE TABLE staj (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nazev_staje VARCHAR(255) NOT NULL, majitel VARCHAR(255) NOT NULL, ma_ochranu_proti_priseram BOOLEAN NOT NULL, kapacita_koni INTEGER NOT NULL, prijimane_meny CLOB NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE kun');
        $this->addSql('DROP TABLE staj');
    }
}
