<?php

namespace App\Service;

use App\Entity\Participant;
use App\Entity\Team;
use App\Entity\TournamentMatch;
use App\Entity\User;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Repository\ParticipantRepository;
use App\Repository\TournamentMatchRepository;
use App\Repository\TournamentRepository;

class StatsService
{
    public const EMPTY = ['tournaments' => 0, 'matches' => 0, 'wins' => 0, 'losses' => 0, 'titles' => 0];

    private array $users = [];
    private array $teams = [];

    public function __construct(
        private ParticipantRepository $participants,
        private TournamentMatchRepository $matches,
        private TournamentRepository $tournaments,
        private BracketService $bracket,
    ) {
    }

    private function compute(): void
    {
        $this->users = [];
        $this->teams = [];

        foreach ($this->participants->findBy(['status' => ParticipantStatus::Approved]) as $p) {
            if (in_array($p->getTournament()->getStatus(), [TournamentStatus::Running, TournamentStatus::Finished])) {
                $this->add($p, 'tournaments');
            }
        }

        foreach ($this->matches->findBy(['bye' => false]) as $m) {
            if ($m->isPlayed()) {
                $this->add($m->getWinner(), 'matches');
                $this->add($m->getWinner(), 'wins');
                $this->add($m->getLoser(), 'matches');
                $this->add($m->getLoser(), 'losses');
            }
        }

        foreach ($this->tournaments->findBy(['status' => TournamentStatus::Finished]) as $t) {
            $winner = $this->bracket->getFinal($t)?->getWinner();
            if ($winner) {
                $this->add($winner, 'titles');
            }
        }
    }

    private function add(Participant $p, string $key): void
    {
        foreach ($p->getPlayers() as $player) {
            $id = $player->getUser()->getId();
            $this->users[$id] ??= self::EMPTY;
            $this->users[$id][$key]++;
        }
        if ($p->getTeam()) {
            $id = $p->getTeam()->getId();
            $this->teams[$id] ??= self::EMPTY;
            $this->teams[$id][$key]++;
        }
    }

    public function forUser(User $user): array
    {
        $this->compute();
        return $this->users[$user->getId()] ?? self::EMPTY;
    }

    public function forTeam(Team $team): array
    {
        $this->compute();
        return $this->teams[$team->getId()] ?? self::EMPTY;
    }

    public function allUsers(): array
    {
        $this->compute();
        return $this->users;
    }

    public function allTeams(): array
    {
        $this->compute();
        return $this->teams;
    }
}
