<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260106214046 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE commodite (id INT AUTO_INCREMENT NOT NULL, nom_com VARCHAR(25) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE espace (id INT AUTO_INCREMENT NOT NULL, cp_esp VARCHAR(5) NOT NULL, adresse_esp VARCHAR(50) NOT NULL, ville_esp VARCHAR(50) NOT NULL, type_espace_id INT NOT NULL, tarif_id INT NOT NULL, INDEX IDX_6AB096D24E1D7C (type_espace_id), INDEX IDX_6AB096D357C0A59 (tarif_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE espace_commodite (espace_id INT NOT NULL, commodite_id INT NOT NULL, INDEX IDX_1B5D255DB6885C6C (espace_id), INDEX IDX_1B5D255DAE632A35 (commodite_id), PRIMARY KEY (espace_id, commodite_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tarif (id INT AUTO_INCREMENT NOT NULL, tarif DOUBLE PRECISION NOT NULL, utilisateur_id INT DEFAULT NULL, INDEX IDX_E7189C9FB88E14F (utilisateur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE type_espace (id INT AUTO_INCREMENT NOT NULL, cd_tp_espace INT NOT NULL, tp_esp_lib VARCHAR(25) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom_util VARCHAR(50) NOT NULL, prenom_util VARCHAR(50) NOT NULL, cp_util VARCHAR(5) NOT NULL, adresse_util VARCHAR(50) NOT NULL, ville_util VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur_espace (utilisateur_id INT NOT NULL, espace_id INT NOT NULL, INDEX IDX_670633E6FB88E14F (utilisateur_id), INDEX IDX_670633E6B6885C6C (espace_id), PRIMARY KEY (utilisateur_id, espace_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur_utilisateur (utilisateur_source INT NOT NULL, utilisateur_target INT NOT NULL, INDEX IDX_E9FA6E203E2745F8 (utilisateur_source), INDEX IDX_E9FA6E2027C21577 (utilisateur_target), PRIMARY KEY (utilisateur_source, utilisateur_target)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE espace ADD CONSTRAINT FK_6AB096D24E1D7C FOREIGN KEY (type_espace_id) REFERENCES type_espace (id)');
        $this->addSql('ALTER TABLE espace ADD CONSTRAINT FK_6AB096D357C0A59 FOREIGN KEY (tarif_id) REFERENCES tarif (id)');
        $this->addSql('ALTER TABLE espace_commodite ADD CONSTRAINT FK_1B5D255DB6885C6C FOREIGN KEY (espace_id) REFERENCES espace (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE espace_commodite ADD CONSTRAINT FK_1B5D255DAE632A35 FOREIGN KEY (commodite_id) REFERENCES commodite (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tarif ADD CONSTRAINT FK_E7189C9FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE utilisateur_espace ADD CONSTRAINT FK_670633E6FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateur_espace ADD CONSTRAINT FK_670633E6B6885C6C FOREIGN KEY (espace_id) REFERENCES espace (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateur_utilisateur ADD CONSTRAINT FK_E9FA6E203E2745F8 FOREIGN KEY (utilisateur_source) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateur_utilisateur ADD CONSTRAINT FK_E9FA6E2027C21577 FOREIGN KEY (utilisateur_target) REFERENCES utilisateur (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE espace DROP FOREIGN KEY FK_6AB096D24E1D7C');
        $this->addSql('ALTER TABLE espace DROP FOREIGN KEY FK_6AB096D357C0A59');
        $this->addSql('ALTER TABLE espace_commodite DROP FOREIGN KEY FK_1B5D255DB6885C6C');
        $this->addSql('ALTER TABLE espace_commodite DROP FOREIGN KEY FK_1B5D255DAE632A35');
        $this->addSql('ALTER TABLE tarif DROP FOREIGN KEY FK_E7189C9FB88E14F');
        $this->addSql('ALTER TABLE utilisateur_espace DROP FOREIGN KEY FK_670633E6FB88E14F');
        $this->addSql('ALTER TABLE utilisateur_espace DROP FOREIGN KEY FK_670633E6B6885C6C');
        $this->addSql('ALTER TABLE utilisateur_utilisateur DROP FOREIGN KEY FK_E9FA6E203E2745F8');
        $this->addSql('ALTER TABLE utilisateur_utilisateur DROP FOREIGN KEY FK_E9FA6E2027C21577');
        $this->addSql('DROP TABLE commodite');
        $this->addSql('DROP TABLE espace');
        $this->addSql('DROP TABLE espace_commodite');
        $this->addSql('DROP TABLE tarif');
        $this->addSql('DROP TABLE type_espace');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE utilisateur_espace');
        $this->addSql('DROP TABLE utilisateur_utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
