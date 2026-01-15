<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260114140245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Placeholder migration (already applied)';
    }

    public function up(Schema $schema): void
    {
        // Migration already executed on database
    }

    public function down(Schema $schema): void
    {
        // No rollback
    }
}
