<?php

namespace App\Entity;

use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Enum\TournamentType;
use App\Repository\TournamentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TournamentRepository::class)]
class Tournament
{
    public const MAX_PARTICIPANTS = 64;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 100)]
    private ?string $name = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $discipline = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000)]
    private ?string $description = null;

    #[ORM\Column(length: 20, enumType: TournamentType::class)]
    #[Assert\NotNull]
    private TournamentType $type = TournamentType::Individual;

    #[ORM\Column(length: 20, enumType: TournamentStatus::class)]
    private TournamentStatus $status = TournamentStatus::Pending;

    #[ORM\Column]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\LessThanOrEqual(propertyPath: 'startAt', message: 'Uzávěrka registrací musí být nejpozději v den začátku turnaje.')]
    private ?\DateTimeImmutable $registrationDeadline = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull]
    #[Assert\Range(min: 2, max: self::MAX_PARTICIPANTS)]
    private ?int $maxParticipants = 8;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    #[Assert\Range(min: 1, max: 50)]
    private ?int $minTeamSize = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    #[Assert\Range(min: 1, max: 50)]
    private ?int $maxTeamSize = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull]
    #[Assert\Range(min: 1, max: 600)]
    private ?int $matchDuration = 30;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $prize = null;

    #[ORM\Column]
    private bool $thirdPlaceMatch = false;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $manager;

    #[ORM\ManyToOne]
    private ?User $approvedBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /** @var Collection<int, Participant> */
    #[ORM\OneToMany(targetEntity: Participant::class, mappedBy: 'tournament')]
    #[ORM\OrderBy(['registeredAt' => 'ASC'])]
    private Collection $participants;

    /** @var Collection<int, TournamentMatch> */
    #[ORM\OneToMany(targetEntity: TournamentMatch::class, mappedBy: 'tournament')]
    #[ORM\OrderBy(['round' => 'ASC', 'position' => 'ASC'])]
    private Collection $matches;

    public function __construct(User $manager)
    {
        $this->manager = $manager;
        $this->createdAt = new \DateTimeImmutable();
        $this->participants = new ArrayCollection();
        $this->matches = new ArrayCollection();
    }

    #[Assert\Callback]
    public function validateTeamSizes(ExecutionContextInterface $context): void
    {
        if ($this->type === TournamentType::Team) {
            if ($this->minTeamSize === null) {
                $context->buildViolation('U týmového turnaje je nutné zadat minimální počet hráčů.')->atPath('minTeamSize')->addViolation();
            }
            if ($this->maxTeamSize === null) {
                $context->buildViolation('U týmového turnaje je nutné zadat maximální počet hráčů.')->atPath('maxTeamSize')->addViolation();
            }
            if ($this->minTeamSize !== null && $this->maxTeamSize !== null && $this->minTeamSize > $this->maxTeamSize) {
                $context->buildViolation('Maximální počet hráčů nesmí být menší než minimální.')->atPath('maxTeamSize')->addViolation();
            }
        }
        if (in_array($this->status, [TournamentStatus::Pending, TournamentStatus::Registration], true)
            && $this->startAt !== null && $this->startAt < new \DateTimeImmutable()) {
            $context->buildViolation('Začátek turnaje musí být v budoucnosti.')->atPath('startAt')->addViolation();
        }
    }

    public function getId(): ?int { return $this->id; }

    public function getName(): ?string { return $this->name; }
    public function setName(?string $name): static { $this->name = $name; return $this; }

    public function getDiscipline(): ?string { return $this->discipline; }
    public function setDiscipline(?string $discipline): static { $this->discipline = $discipline; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getType(): TournamentType { return $this->type; }
    public function setType(TournamentType $type): static
    {
        $this->type = $type;
        if ($type === TournamentType::Individual) {
            $this->minTeamSize = $this->maxTeamSize = null;
        }
        return $this;
    }
    public function isTeam(): bool { return $this->type === TournamentType::Team; }

    public function getStatus(): TournamentStatus { return $this->status; }
    public function setStatus(TournamentStatus $status): static { $this->status = $status; return $this; }

    public function getStartAt(): ?\DateTimeImmutable { return $this->startAt; }
    public function setStartAt(?\DateTimeImmutable $startAt): static { $this->startAt = $startAt; return $this; }

    public function getRegistrationDeadline(): ?\DateTimeImmutable { return $this->registrationDeadline; }
    public function setRegistrationDeadline(?\DateTimeImmutable $d): static { $this->registrationDeadline = $d; return $this; }

    public function getMaxParticipants(): ?int { return $this->maxParticipants; }
    public function setMaxParticipants(?int $maxParticipants): static { $this->maxParticipants = $maxParticipants; return $this; }

    public function getMinTeamSize(): ?int { return $this->minTeamSize; }
    public function setMinTeamSize(?int $minTeamSize): static { $this->minTeamSize = $minTeamSize; return $this; }

    public function getMaxTeamSize(): ?int { return $this->maxTeamSize; }
    public function setMaxTeamSize(?int $maxTeamSize): static { $this->maxTeamSize = $maxTeamSize; return $this; }

    public function getMatchDuration(): ?int { return $this->matchDuration; }
    public function setMatchDuration(?int $matchDuration): static { $this->matchDuration = $matchDuration; return $this; }

    public function getPrize(): ?string { return $this->prize; }
    public function setPrize(?string $prize): static { $this->prize = $prize; return $this; }

    public function hasThirdPlaceMatch(): bool { return $this->thirdPlaceMatch; }
    public function setThirdPlaceMatch(bool $thirdPlaceMatch): static { $this->thirdPlaceMatch = $thirdPlaceMatch; return $this; }

    public function getManager(): User { return $this->manager; }

    public function getApprovedBy(): ?User { return $this->approvedBy; }
    public function setApprovedBy(?User $approvedBy): static { $this->approvedBy = $approvedBy; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getParticipants(): Collection { return $this->participants; }

    public function getApprovedParticipants(): array
    {
        return $this->participants->filter(fn (Participant $p) => $p->getStatus() === ParticipantStatus::Approved)->getValues();
    }

    public function getTakenPlaces(): int
    {
        return $this->participants->filter(fn (Participant $p) => $p->getStatus() !== ParticipantStatus::Rejected)->count();
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === TournamentStatus::Registration
            && $this->registrationDeadline > new \DateTimeImmutable()
            && $this->getTakenPlaces() < $this->maxParticipants;
    }

    public function getMatches(): Collection { return $this->matches; }

    public function isPublic(): bool { return in_array($this->status, TournamentStatus::public(), true); }

    public function isEditable(): bool
    {
        return in_array($this->status, [TournamentStatus::Pending, TournamentStatus::Rejected, TournamentStatus::Registration], true);
    }

    public function __toString(): string { return (string) $this->name; }
}
