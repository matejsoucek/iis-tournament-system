<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uq_player_tournament', columns: ['tournament_id', 'user_id'])]
class ParticipantPlayer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'players')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Participant $participant;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Tournament $tournament;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    public function __construct(Participant $participant, User $user)
    {
        $this->participant = $participant;
        $this->tournament = $participant->getTournament();
        $this->user = $user;
    }

    public function getId(): ?int { return $this->id; }
    public function getParticipant(): Participant { return $this->participant; }
    public function getTournament(): Tournament { return $this->tournament; }
    public function getUser(): User { return $this->user; }
}
