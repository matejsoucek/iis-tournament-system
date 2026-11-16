<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261118103125 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initial schema: users, teams, tournaments, participants, bracket matches';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE app_user (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(50) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, display_name VARCHAR(100) DEFAULT NULL, is_admin TINYINT NOT NULL, is_active TINYINT NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_88BDF3E9F85E0677 (username), UNIQUE INDEX UNIQ_88BDF3E9E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE participant (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(20) NOT NULL, seed SMALLINT DEFAULT NULL, registered_at DATETIME NOT NULL, tournament_id INT NOT NULL, user_id INT DEFAULT NULL, team_id INT DEFAULT NULL, UNIQUE INDEX uq_participant_user (tournament_id, user_id), UNIQUE INDEX uq_participant_team (tournament_id, team_id), INDEX IDX_D79F6B1133D1A3E7 (tournament_id), INDEX IDX_D79F6B11A76ED395 (user_id), INDEX IDX_D79F6B11296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE participant_player (id INT AUTO_INCREMENT NOT NULL, participant_id INT NOT NULL, tournament_id INT NOT NULL, user_id INT NOT NULL, UNIQUE INDEX uq_player_tournament (tournament_id, user_id), INDEX IDX_2A65C4E49D1C3019 (participant_id), INDEX IDX_2A65C4E433D1A3E7 (tournament_id), INDEX IDX_2A65C4E4A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, logo_url VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, manager_id INT NOT NULL, UNIQUE INDEX UNIQ_C4E0A61F5E237E06 (name), INDEX IDX_C4E0A61F783E3463 (manager_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE team_member (team_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_6FFBDA1296CD8AE (team_id), INDEX IDX_6FFBDA1A76ED395 (user_id), PRIMARY KEY (team_id, user_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tournament (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, discipline VARCHAR(50) NOT NULL, description LONGTEXT DEFAULT NULL, type VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, start_at DATETIME NOT NULL, registration_deadline DATETIME NOT NULL, max_participants SMALLINT NOT NULL, min_team_size SMALLINT DEFAULT NULL, max_team_size SMALLINT DEFAULT NULL, match_duration SMALLINT NOT NULL, prize VARCHAR(255) DEFAULT NULL, third_place_match TINYINT NOT NULL, created_at DATETIME NOT NULL, manager_id INT NOT NULL, approved_by_id INT DEFAULT NULL, INDEX IDX_BD5FB8D9783E3463 (manager_id), INDEX IDX_BD5FB8D92D234F6A (approved_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tournament_match (id INT AUTO_INCREMENT NOT NULL, round SMALLINT NOT NULL, position SMALLINT NOT NULL, score1 INT DEFAULT NULL, score2 INT DEFAULT NULL, scheduled_at DATETIME DEFAULT NULL, bye TINYINT NOT NULL, third_place TINYINT NOT NULL, tournament_id INT NOT NULL, participant1_id INT DEFAULT NULL, participant2_id INT DEFAULT NULL, winner_id INT DEFAULT NULL, UNIQUE INDEX uq_match_position (tournament_id, round, position), INDEX IDX_BB0D551C33D1A3E7 (tournament_id), INDEX IDX_BB0D551CB29A9963 (participant1_id), INDEX IDX_BB0D551CA02F368D (participant2_id), INDEX IDX_BB0D551C5DFCD4B8 (winner_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE participant ADD CONSTRAINT FK_D79F6B1133D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participant ADD CONSTRAINT FK_D79F6B11A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id)');
        $this->addSql('ALTER TABLE participant ADD CONSTRAINT FK_D79F6B11296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE participant_player ADD CONSTRAINT FK_2A65C4E49D1C3019 FOREIGN KEY (participant_id) REFERENCES participant (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participant_player ADD CONSTRAINT FK_2A65C4E433D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participant_player ADD CONSTRAINT FK_2A65C4E4A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id)');
        $this->addSql('ALTER TABLE team ADD CONSTRAINT FK_C4E0A61F783E3463 FOREIGN KEY (manager_id) REFERENCES app_user (id)');
        $this->addSql('ALTER TABLE team_member ADD CONSTRAINT FK_6FFBDA1296CD8AE FOREIGN KEY (team_id) REFERENCES team (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE team_member ADD CONSTRAINT FK_6FFBDA1A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT FK_BD5FB8D9783E3463 FOREIGN KEY (manager_id) REFERENCES app_user (id)');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT FK_BD5FB8D92D234F6A FOREIGN KEY (approved_by_id) REFERENCES app_user (id)');
        $this->addSql('ALTER TABLE tournament_match ADD CONSTRAINT FK_BB0D551C33D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tournament_match ADD CONSTRAINT FK_BB0D551CB29A9963 FOREIGN KEY (participant1_id) REFERENCES participant (id)');
        $this->addSql('ALTER TABLE tournament_match ADD CONSTRAINT FK_BB0D551CA02F368D FOREIGN KEY (participant2_id) REFERENCES participant (id)');
        $this->addSql('ALTER TABLE tournament_match ADD CONSTRAINT FK_BB0D551C5DFCD4B8 FOREIGN KEY (winner_id) REFERENCES participant (id)');
        $this->addSql('ALTER TABLE participant ADD CONSTRAINT chk_participant_user_or_team CHECK ((user_id IS NULL) <> (team_id IS NULL))');
        $this->addSql('ALTER TABLE tournament_match ADD CONSTRAINT chk_match_score CHECK (score1 IS NULL OR (score1 >= 0 AND score2 >= 0 AND score1 <> score2))');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT chk_tournament_deadline CHECK (registration_deadline <= start_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participant DROP FOREIGN KEY FK_D79F6B1133D1A3E7');
        $this->addSql('ALTER TABLE participant DROP FOREIGN KEY FK_D79F6B11A76ED395');
        $this->addSql('ALTER TABLE participant DROP FOREIGN KEY FK_D79F6B11296CD8AE');
        $this->addSql('ALTER TABLE participant_player DROP FOREIGN KEY FK_2A65C4E49D1C3019');
        $this->addSql('ALTER TABLE participant_player DROP FOREIGN KEY FK_2A65C4E433D1A3E7');
        $this->addSql('ALTER TABLE participant_player DROP FOREIGN KEY FK_2A65C4E4A76ED395');
        $this->addSql('ALTER TABLE team DROP FOREIGN KEY FK_C4E0A61F783E3463');
        $this->addSql('ALTER TABLE team_member DROP FOREIGN KEY FK_6FFBDA1296CD8AE');
        $this->addSql('ALTER TABLE team_member DROP FOREIGN KEY FK_6FFBDA1A76ED395');
        $this->addSql('ALTER TABLE tournament DROP FOREIGN KEY FK_BD5FB8D9783E3463');
        $this->addSql('ALTER TABLE tournament DROP FOREIGN KEY FK_BD5FB8D92D234F6A');
        $this->addSql('ALTER TABLE tournament_match DROP FOREIGN KEY FK_BB0D551C33D1A3E7');
        $this->addSql('ALTER TABLE tournament_match DROP FOREIGN KEY FK_BB0D551CB29A9963');
        $this->addSql('ALTER TABLE tournament_match DROP FOREIGN KEY FK_BB0D551CA02F368D');
        $this->addSql('ALTER TABLE tournament_match DROP FOREIGN KEY FK_BB0D551C5DFCD4B8');
        $this->addSql('DROP TABLE app_user');
        $this->addSql('DROP TABLE participant');
        $this->addSql('DROP TABLE participant_player');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE team_member');
        $this->addSql('DROP TABLE tournament');
        $this->addSql('DROP TABLE tournament_match');
    }
}
