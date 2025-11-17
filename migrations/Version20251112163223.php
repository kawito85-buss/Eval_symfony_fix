<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251112163223 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal ADD enclos_id INT DEFAULT NULL, DROP proprietaire');
        $this->addSql('ALTER TABLE animal ADD CONSTRAINT FK_6AAB231FB1C0859 FOREIGN KEY (enclos_id) REFERENCES enclos (id)');
        $this->addSql('CREATE INDEX IDX_6AAB231FB1C0859 ON animal (enclos_id)');
        $this->addSql('ALTER TABLE enclos DROP FOREIGN KEY FK_8CCECB21B6885C6C');
        $this->addSql('DROP INDEX IDX_8CCECB21B6885C6C ON enclos');
        $this->addSql('ALTER TABLE enclos DROP espace_id, DROP superficie, DROP quarantaine, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE nb_max_animaux capacite INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal DROP FOREIGN KEY FK_6AAB231FB1C0859');
        $this->addSql('DROP INDEX IDX_6AAB231FB1C0859 ON animal');
        $this->addSql('ALTER TABLE animal ADD proprietaire TINYINT(1) NOT NULL, DROP enclos_id');
        $this->addSql('ALTER TABLE enclos ADD espace_id INT DEFAULT NULL, ADD superficie DOUBLE PRECISION NOT NULL, ADD quarantaine TINYINT(1) NOT NULL, CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE capacite nb_max_animaux INT NOT NULL');
        $this->addSql('ALTER TABLE enclos ADD CONSTRAINT FK_8CCECB21B6885C6C FOREIGN KEY (espace_id) REFERENCES espace (id)');
        $this->addSql('CREATE INDEX IDX_8CCECB21B6885C6C ON enclos (espace_id)');
    }
}
