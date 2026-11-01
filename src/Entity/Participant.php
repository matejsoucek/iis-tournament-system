<?php

namespace App\Entity;

use App\Enum\ParticipantStatus;
use App\Repository\ParticipantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParticipantRepository::class)]
#[ORM\UniqueConstraint(name: 'uq_participant_user', columns: ['tournament_id', 'user_id'])]
#[ORM\UniqueConstraint(name: 'uq_participant_team', columns: ['tournament_id', 'team_id'])]
class Participant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'participants')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Tournament $tournament;

    #[ORM\ManyToOne]
    private ?User $user = null;

    #[ORM\ManyToOne]
    private ?Team $team = null;

    #[ORM\Column(length: 20, enumType: ParticipantStatus::class)]
    private ParticipantStatus $status = ParticipantStatus::Pending;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $seed = null;

    #[ORM\Column]
    private \DateTimeImmutable $registeredAt;

    /** @var Collection<int, ParticipantPlayer> */
    #[ORM\OneToMany(targetEntity: ParticipantPlayer::class, mappedBy: 'participant', cascade: ['persist'], orphanRemoval: true)]
    private Collection $players;

    public function __construct(Tournament $tournament, ?User $user, ?Team $team = null)
    {
        $this->tournament = $tournament;
        $this->user = $user;
        $this->team = $team;
        $this->registeredAt = new \DateTimeImmutable();
        $this->players = new ArrayCollection();

        $players = $team ? $team->getMembers()->toArray() : [$user];
        foreach ($players as $player) {
            $this->players->add(new ParticipantPlayer($this, $player));
        }
    }

    public function getId(): ?int { return $this->id; }
    public function getTournament(): Tournament { return $this->tournament; }
    public function getUser(): ?User { return $this->user; }
    public function getTeam(): ?Team { return $this->team; }

    public function getStatus(): ParticipantStatus { return $this->status; }
    public function setStatus(ParticipantStatus $status): static { $this->status = $status; return $this; }

    public function getSeed(): ?int { return $this->seed; }
    public function setSeed(?int $seed): static { $this->seed = $seed; return $this; }

    public function getRegisteredAt(): \DateTimeImmutable { return $this->registeredAt; }

    public function getPlayers(): Collection { return $this->players; }

    public function hasPlayer(?User $user): bool
    {
        if ($user === null) {
            return false;
        }
        foreach ($this->players as $pp) {
            if ($pp->getUser() === $user) {
                return true;
            }
        }
        return false;
    }

    public function getName(): string
    {
        return $this->team?->getName() ?? $this->user?->getName() ?? '?';
    }

    public function __toString(): string { return $this->getName(); }
}
