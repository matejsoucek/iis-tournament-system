<?php

namespace App\Service;

use App\Entity\Participant;
use App\Entity\Team;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Repository\ParticipantRepository;
use Doctrine\ORM\EntityManagerInterface;

class TournamentService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ParticipantRepository $participants,
    ) {
    }

    public function approve(Tournament $t, User $admin): void
    {
        if ($t->getStatus() !== TournamentStatus::Pending) {
            throw new \DomainException('Schválit lze jen turnaj čekající na schválení.');
        }
        $t->setStatus(TournamentStatus::Registration)->setApprovedBy($admin);
        $this->em->flush();
    }

    public function reject(Tournament $t): void
    {
        if ($t->getStatus() !== TournamentStatus::Pending) {
            throw new \DomainException('Zamítnout lze jen turnaj čekající na schválení.');
        }
        $t->setStatus(TournamentStatus::Rejected);
        $this->em->flush();
    }

    public function resubmit(Tournament $t): void
    {
        if ($t->getStatus() === TournamentStatus::Rejected) {
            $t->setStatus(TournamentStatus::Pending);
        }
    }

    public function delete(Tournament $t): void
    {
        if (!$t->isEditable()) {
            throw new \DomainException('Turnaj, který už začal, nelze smazat.');
        }
        $this->em->remove($t);
        $this->em->flush();
    }

    private function assertRegistrationOpen(Tournament $t): void
    {
        if ($t->getStatus() !== TournamentStatus::Registration) {
            throw new \DomainException('Registrace do tohoto turnaje není otevřená.');
        }
        if ($t->getRegistrationDeadline() <= new \DateTimeImmutable()) {
            throw new \DomainException('Uzávěrka registrací už proběhla.');
        }
        if ($t->getTakenPlaces() >= $t->getMaxParticipants()) {
            throw new \DomainException('Turnaj je už plně obsazený.');
        }
    }

    public function registerUser(Tournament $t, User $user): Participant
    {
        if ($t->isTeam()) {
            throw new \DomainException('Do týmového turnaje se registrují týmy.');
        }
        $this->assertRegistrationOpen($t);
        if ($this->participants->findForPlayer($t, $user)) {
            throw new \DomainException('V tomto turnaji jste už přihlášen(a).');
        }
        return $this->save(new Participant($t, $user));
    }

    public function registerTeam(Tournament $t, Team $team, User $actor): Participant
    {
        if (!$t->isTeam()) {
            throw new \DomainException('Do turnaje jednotlivců nelze registrovat tým.');
        }
        if ($team->getManager() !== $actor) {
            throw new \DomainException('Tým může registrovat jen jeho správce.');
        }
        $this->assertRegistrationOpen($t);
        $count = $team->getMembers()->count();
        if ($count < $t->getMinTeamSize() || $count > $t->getMaxTeamSize()) {
            throw new \DomainException(sprintf('Tým musí mít %d–%d hráčů, má %d.', $t->getMinTeamSize(), $t->getMaxTeamSize(), $count));
        }
        foreach ($t->getParticipants() as $p) {
            if ($p->getTeam() === $team) {
                throw new \DomainException('Tým už je do turnaje přihlášený.');
            }
        }
        foreach ($team->getMembers() as $member) {
            if (!$member->isActive()) {
                throw new \DomainException('Člen týmu '.$member->getName().' má deaktivovaný účet.');
            }
            if ($other = $this->participants->findForPlayer($t, $member)) {
                throw new \DomainException('Hráč '.$member->getName().' už v turnaji hraje za '.$other->getName().'.');
            }
        }
        return $this->save(new Participant($t, null, $team));
    }

    private function save(Participant $p): Participant
    {
        $p->getTournament()->getParticipants()->add($p);
        $this->em->persist($p);
        $this->em->flush();
        return $p;
    }

    public function withdraw(Participant $p): void
    {
        if ($p->getTournament()->getStatus() !== TournamentStatus::Registration) {
            throw new \DomainException('Po spuštění turnaje se nelze odhlásit.');
        }
        $p->getTournament()->getParticipants()->removeElement($p);
        $this->em->remove($p);
        $this->em->flush();
    }

    public function setParticipantStatus(Participant $p, ParticipantStatus $status): void
    {
        $t = $p->getTournament();
        if ($t->getStatus() !== TournamentStatus::Registration) {
            throw new \DomainException('Přihlášky lze vyřizovat jen během registrace.');
        }
        if ($status === ParticipantStatus::Approved && $p->getStatus() !== ParticipantStatus::Approved
            && count($t->getApprovedParticipants()) >= $t->getMaxParticipants()) {
            throw new \DomainException('Kapacita turnaje je už naplněná.');
        }
        $p->setStatus($status);
        $this->em->flush();
    }
}
