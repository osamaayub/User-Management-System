<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250421113010 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE person ALTER email TYPE VARCHAR(180)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE person ALTER password TYPE VARCHAR(255)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE person ALTER roles TYPE TEXT
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE person ALTER roles DROP DEFAULT
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE person ALTER roles SET NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN person.roles IS '(DC2Type:array)'
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE "person" ALTER email TYPE VARCHAR(255)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE "person" ALTER password TYPE VARCHAR(200)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE "person" ALTER roles TYPE JSON
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE "person" ALTER roles SET DEFAULT '[]'
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE "person" ALTER roles DROP NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN "person".roles IS NULL
        SQL);
    }
}
