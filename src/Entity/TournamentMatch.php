<?php

namespace App\Entity;

use App\Repository\TournamentMatchRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TournamentMatchRepository::class)]
#[ORM\UniqueConstraint(name: 'uq_match_position', columns: ['tournament_id', 'round', 'position'])]
class TournamentMatch
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'matches')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Tournament $tournament;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $round;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $position;

    #[ORM\ManyToOne]
    private ?Participant $participant1 = null;

    #[ORM\ManyToOne]
    private ?Participant $participant2 = null;

    #[ORM\Column(nullable: true)]
    private ?int $score1 = null;

    #[ORM\Column(nullable: true)]
    private ?int $score2 = null;

    #[ORM\ManyToOne]
    private ?Participant $winner = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $scheduledAt = null;

    #[ORM\Column]
    private bool $bye = false;

    #[ORM\Column]
    private bool $thirdPlace = false;

    public function __construct(Tournament $tournament, int $round, int $position)
    {
        $this->tournament = $tournament;
        $this->round = $round;
        $this->position = $position;
    }

    public function getId(): ?int { return $this->id; }
    public function getTournament(): Tournament { return $this->tournament; }
    public function getRound(): int { return $this->round; }
    public function getPosition(): int { return $this->position; }

    public function getParticipant1(): ?Participant { return $this->participant1; }
    public function setParticipant1(?Participant $p): static { $this->participant1 = $p; return $this; }

    public function getParticipant2(): ?Participant { return $this->participant2; }
    public function setParticipant2(?Participant $p): static { $this->participant2 = $p; return $this; }

    public function setParticipant(int $slot, ?Participant $p): static
    {
        return $slot === 1 ? $this->setParticipant1($p) : $this->setParticipant2($p);
    }

    public function getScore1(): ?int { return $this->score1; }
    public function getScore2(): ?int { return $this->score2; }

    public function setScore(?int $score1, ?int $score2): static
    {
        $this->score1 = $score1;
        $this->score2 = $score2;
        return $this;
    }

    public function getWinner(): ?Participant { return $this->winner; }
    public function setWinner(?Participant $winner): static { $this->winner = $winner; return $this; }

    public function getLoser(): ?Participant
    {
        if ($this->winner === null || $this->bye) {
            return null;
        }
        return $this->winner === $this->participant1 ? $this->participant2 : $this->participant1;
    }

    public function getScheduledAt(): ?\DateTimeImmutable { return $this->scheduledAt; }
    public function setScheduledAt(?\DateTimeImmutable $scheduledAt): static { $this->scheduledAt = $scheduledAt; return $this; }

    public function isBye(): bool { return $this->bye; }
    public function setBye(bool $bye): static { $this->bye = $bye; return $this; }

    public function isThirdPlace(): bool { return $this->thirdPlace; }
    public function setThirdPlace(bool $thirdPlace): static { $this->thirdPlace = $thirdPlace; return $this; }

    public function isPlayed(): bool { return $this->winner !== null && !$this->bye; }

    public function isReady(): bool
    {
        return !$this->bye && $this->winner === null && $this->participant1 !== null && $this->participant2 !== null;
    }

    public function involves(?User $user): bool
    {
        return (bool) ($this->participant1?->hasPlayer($user) || $this->participant2?->hasPlayer($user));
    }
}
