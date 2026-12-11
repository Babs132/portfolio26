<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261211125225 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add unique slug column to project and populate existing records';
    }

    public function up(Schema $schema): void
    {
        if ($schema->getTable('project')->hasColumn('slug')) {
            $this->addSql('ALTER TABLE project DROP COLUMN slug');
        }

        $this->addSql('ALTER TABLE project ADD slug VARCHAR(255) DEFAULT NULL');
        $this->addSql("UPDATE project SET slug = CONCAT(LOWER(REPLACE(TRIM(title), ' ', '-')), '-', id) WHERE slug IS NULL OR slug = ''");
        $this->addSql('ALTER TABLE project MODIFY slug VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_2FB3D0EE989D9B62 ON project (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_2FB3D0EE989D9B62 ON project');
        $this->addSql('ALTER TABLE project DROP slug');
    }
}