<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260130091619 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE actividad (id INT IDENTITY NOT NULL, tipo NVARCHAR(20) NOT NULL, max_participantes INT NOT NULL, fecha_inicio DATETIME2(6) NOT NULL, fecha_fin DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE cancion (id INT IDENTITY NOT NULL, nombre NVARCHAR(255) NOT NULL, duracion_segundos INT NOT NULL, actividad_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_E4620FA06014FACA ON cancion (actividad_id)');
        $this->addSql('CREATE TABLE cliente (id INT IDENTITY NOT NULL, nombre NVARCHAR(255) NOT NULL, email NVARCHAR(255) NOT NULL, tipo NVARCHAR(20) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE reserva (id INT IDENTITY NOT NULL, fecha_reserva DATETIME2(6) NOT NULL, cliente_id INT NOT NULL, actividad_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_188D2E3BDE734E51 ON reserva (cliente_id)');
        $this->addSql('CREATE INDEX IDX_188D2E3B6014FACA ON reserva (actividad_id)');
        $this->addSql('ALTER TABLE cancion ADD CONSTRAINT FK_E4620FA06014FACA FOREIGN KEY (actividad_id) REFERENCES actividad (id)');
        $this->addSql('ALTER TABLE reserva ADD CONSTRAINT FK_188D2E3BDE734E51 FOREIGN KEY (cliente_id) REFERENCES cliente (id)');
        $this->addSql('ALTER TABLE reserva ADD CONSTRAINT FK_188D2E3B6014FACA FOREIGN KEY (actividad_id) REFERENCES actividad (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA db_accessadmin');
        $this->addSql('CREATE SCHEMA db_backupoperator');
        $this->addSql('CREATE SCHEMA db_datareader');
        $this->addSql('CREATE SCHEMA db_datawriter');
        $this->addSql('CREATE SCHEMA db_ddladmin');
        $this->addSql('CREATE SCHEMA db_denydatareader');
        $this->addSql('CREATE SCHEMA db_denydatawriter');
        $this->addSql('CREATE SCHEMA db_owner');
        $this->addSql('CREATE SCHEMA db_securityadmin');
        $this->addSql('ALTER TABLE cancion DROP CONSTRAINT FK_E4620FA06014FACA');
        $this->addSql('ALTER TABLE reserva DROP CONSTRAINT FK_188D2E3BDE734E51');
        $this->addSql('ALTER TABLE reserva DROP CONSTRAINT FK_188D2E3B6014FACA');
        $this->addSql('DROP TABLE actividad');
        $this->addSql('DROP TABLE cancion');
        $this->addSql('DROP TABLE cliente');
        $this->addSql('DROP TABLE reserva');
    }
}
