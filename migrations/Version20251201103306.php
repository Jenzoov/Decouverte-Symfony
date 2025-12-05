<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201103306 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE annonce_livraison (annonce_id INT NOT NULL, livraison_id INT NOT NULL, INDEX IDX_D32B748D8805AB2F (annonce_id), INDEX IDX_D32B748D8E54FB25 (livraison_id), PRIMARY KEY (annonce_id, livraison_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE annonce_livraison ADD CONSTRAINT FK_D32B748D8805AB2F FOREIGN KEY (annonce_id) REFERENCES annonce (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE annonce_livraison ADD CONSTRAINT FK_D32B748D8E54FB25 FOREIGN KEY (livraison_id) REFERENCES livraison (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_livraison DROP FOREIGN KEY FK_D32B748D8805AB2F');
        $this->addSql('ALTER TABLE annonce_livraison DROP FOREIGN KEY FK_D32B748D8E54FB25');
        $this->addSql('DROP TABLE annonce_livraison');
    }
}
