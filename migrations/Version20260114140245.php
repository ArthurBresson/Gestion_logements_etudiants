<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260114140245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE espace
            ADD titre_esp VARCHAR(255) NOT NULL,
            ADD date_publi_esp DATETIME NOT NULL,
            ADD surface DOUBLE PRECISION NOT NULL,
            ADD desc_esp VARCHAR(255) NOT NULL
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE espace
            DROP titre_esp,
            DROP date_publi_esp,
            DROP surface,
            DROP desc_esp
        ');
    }
}
