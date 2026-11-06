<?php

namespace App\Service;

use App\Entity\Participant;
use App\Entity\Tournament;
use App\Entity\TournamentMatch;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use Doctrine\ORM\EntityManagerInterface;

class BracketService
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public static function bracketSize(int $participants): int
    {
        $size = 2;
        while ($size < $participants) {
            $size *= 2;
        }
        return $size;
    }

    public static function seedOrder(int $size): array
    {
        $order = [1];
        while (count($order) < $size) {
            $sum = count($order) * 2 + 1;
            $next = [];
            foreach ($order as $seed) {
                $next[] = $seed;
                $next[] = $sum - $seed;
            }
            $order = $next;
        }
        return $order;
    }

    public static function roundName(int $round, int $rounds, bool $firstRoundHasByes = false): string
    {
        $fromEnd = $rounds - $round;
        if ($round === 1 && $firstRoundHasByes && $fromEnd >= 2) {
            return 'Předkolo';
        }
        return match ($fromEnd) {
            0 => 'Finále',
            1 => 'Semifinále',
            2 => 'Čtvrtfinále',
            3 => 'Osmifinále',
            default => $round.'. kolo',
        };
    }

    public function draw(Tournament $tournament, ?array $manualSeeds = null): void
    {
        if ($tournament->getStatus() !== TournamentStatus::Registration) {
            throw new \DomainException('Turnaj lze spustit jen ve stavu registrace.');
        }
        $participants = $tournament->getApprovedParticipants();
        $n = count($participants);
        if ($n < 2) {
            throw new \DomainException('Ke spuštění turnaje jsou potřeba alespoň 2 schválení účastníci.');
        }

        if ($manualSeeds !== null) {
            $seeds = array_map('intval', $manualSeeds);
            $expected = range(1, $n);
            $given = array_values($seeds);
            sort($given);
            if ($given !== $expected || count($seeds) !== $n) {
                throw new \DomainException('Každý účastník musí mít jiné nasazení v rozsahu 1–'.$n.'.');
            }
            foreach ($participants as $p) {
                if (!isset($seeds[$p->getId()])) {
                    throw new \DomainException('Chybí nasazení účastníka '.$p->getName().'.');
                }
                $p->setSeed($seeds[$p->getId()]);
            }
        } else {
            shuffle($participants);
            foreach ($participants as $i => $p) {
                $p->setSeed($i + 1);
            }
        }
        $bySeed = [];
        foreach ($participants as $p) {
            $bySeed[$p->getSeed()] = $p;
        }

        foreach ($tournament->getParticipants() as $p) {
            if ($p->getStatus() === ParticipantStatus::Pending) {
                $p->setStatus(ParticipantStatus::Rejected);
            }
        }

        $size = self::bracketSize($n);
        $rounds = (int) log($size, 2);
        $matches = [];
        for ($round = 1; $round <= $rounds; $round++) {
            for ($pos = 1; $pos <= $size >> $round; $pos++) {
                $m = new TournamentMatch($tournament, $round, $pos);
                $matches[$round][$pos] = $m;
                $tournament->getMatches()->add($m);
                $this->em->persist($m);
            }
        }
        if ($tournament->hasThirdPlaceMatch() && $rounds >= 2) {
            $m = (new TournamentMatch($tournament, $rounds, 2))->setThirdPlace(true);
            $tournament->getMatches()->add($m);
            $this->em->persist($m);
        }

        $order = self::seedOrder($size);
        foreach ($matches[1] as $pos => $m) {
            $p1 = $bySeed[$order[2 * $pos - 2]] ?? null;
            $p2 = $bySeed[$order[2 * $pos - 1]] ?? null;
            if ($p1 === null || $p2 === null) {
                $m->setParticipant1($p1 ?? $p2)->setWinner($p1 ?? $p2)->setBye(true);
                $this->advance($m);
            } else {
                $m->setParticipant1($p1)->setParticipant2($p2);
            }
        }

        $this->generateSchedule($tournament);
        $tournament->setStatus(TournamentStatus::Running);
        $this->em->flush();
    }

    public function generateSchedule(Tournament $tournament): void
    {
        $time = $tournament->getStartAt();
        $step = new \DateInterval('PT'.$tournament->getMatchDuration().'M');
        $list = array_filter($this->getMatchesSorted($tournament), fn (TournamentMatch $m) => !$m->isBye());
        usort($list, fn ($a, $b) => [$a->getRound(), !$a->isThirdPlace(), $a->getPosition()] <=> [$b->getRound(), !$b->isThirdPlace(), $b->getPosition()]);
        foreach ($list as $m) {
            $m->setScheduledAt($time);
            $time = $time->add($step);
        }
    }

    private function getMatchesSorted(Tournament $tournament): array
    {
        $matches = $tournament->getMatches()->toArray();
        usort($matches, fn ($a, $b) => [$a->getRound(), $a->getPosition()] <=> [$b->getRound(), $b->getPosition()]);
        return $matches;
    }

    public function getRoundCount(Tournament $tournament): int
    {
        $max = 0;
        foreach ($tournament->getMatches() as $m) {
            $max = max($max, $m->getRound());
        }
        return $max;
    }

    private function findMatch(Tournament $tournament, int $round, int $position): ?TournamentMatch
    {
        foreach ($tournament->getMatches() as $m) {
            if ($m->getRound() === $round && $m->getPosition() === $position) {
                return $m;
            }
        }
        return null;
    }

    private function getThirdPlaceMatch(Tournament $tournament): ?TournamentMatch
    {
        foreach ($tournament->getMatches() as $m) {
            if ($m->isThirdPlace()) {
                return $m;
            }
        }
        return null;
    }

    public function getFinal(Tournament $tournament): ?TournamentMatch
    {
        $rounds = $this->getRoundCount($tournament);
        return $rounds > 0 ? $this->findMatch($tournament, $rounds, 1) : null;
    }

    private function getDependentMatches(TournamentMatch $m): array
    {
        $t = $m->getTournament();
        $rounds = $this->getRoundCount($t);
        if ($m->isThirdPlace() || $m->getRound() >= $rounds) {
            return [];
        }
        $deps = [$this->findMatch($t, $m->getRound() + 1, intdiv($m->getPosition() + 1, 2))];
        if ($m->getRound() === $rounds - 1 && ($third = $this->getThirdPlaceMatch($t))) {
            $deps[] = $third;
        }
        return array_filter($deps);
    }

    private function advance(TournamentMatch $m): void
    {
        $slot = $m->getPosition() % 2 === 1 ? 1 : 2;
        foreach ($this->getDependentMatches($m) as $next) {
            $next->setParticipant($slot, $next->isThirdPlace() ? $m->getLoser() : $m->getWinner());
        }
    }

    public function canEnterResult(TournamentMatch $m): bool
    {
        if ($m->getTournament()->getStatus() !== TournamentStatus::Running || $m->isBye()
            || $m->getParticipant1() === null || $m->getParticipant2() === null) {
            return false;
        }
        foreach ($this->getDependentMatches($m) as $next) {
            if ($next->isPlayed()) {
                return false;
            }
        }
        return true;
    }

    public function setResult(TournamentMatch $m, int $score1, int $score2): void
    {
        if (!$this->canEnterResult($m)) {
            throw new \DomainException('Výsledek tohoto zápasu nelze zadat ani změnit.');
        }
        if ($score1 < 0 || $score2 < 0) {
            throw new \DomainException('Skóre nesmí být záporné.');
        }
        if ($score1 === $score2) {
            throw new \DomainException('Ve vyřazovacím systému nemůže zápas skončit remízou.');
        }
        $m->setScore($score1, $score2);
        $m->setWinner($score1 > $score2 ? $m->getParticipant1() : $m->getParticipant2());
        $this->advance($m);

        $tournament = $m->getTournament();
        $final = $this->getFinal($tournament);
        $third = $this->getThirdPlaceMatch($tournament);
        if ($final?->isPlayed() && ($third === null || $third->isPlayed())) {
            $tournament->setStatus(TournamentStatus::Finished);
        }
        $this->em->flush();
    }

    public function getBracket(Tournament $tournament): array
    {
        $rounds = $this->getRoundCount($tournament);
        $data = [];
        $third = null;
        foreach ($this->getMatchesSorted($tournament) as $m) {
            if ($m->isThirdPlace()) {
                $third = $m;
                continue;
            }
            $data[$m->getRound()][] = $m;
        }
        $hasByes = array_filter($data[1] ?? [], fn (TournamentMatch $m) => $m->isBye()) !== [];
        $result = [];
        foreach ($data as $round => $matches) {
            $result[] = ['name' => self::roundName($round, $rounds, $hasByes), 'matches' => $matches];
        }
        return ['rounds' => $result, 'thirdPlace' => $third, 'hasByes' => $hasByes];
    }

    public function getMatchRoundName(TournamentMatch $m): string
    {
        if ($m->isThirdPlace()) {
            return 'O 3. místo';
        }
        $t = $m->getTournament();
        $hasByes = false;
        foreach ($t->getMatches() as $x) {
            $hasByes = $hasByes || $x->isBye();
        }
        return self::roundName($m->getRound(), $this->getRoundCount($t), $hasByes);
    }

    public function getStandings(Tournament $tournament): array
    {
        $final = $this->getFinal($tournament);
        if ($final === null || !$final->isPlayed()) {
            return [];
        }
        $standings = [1 => [$final->getWinner()], 2 => [$final->getLoser()]];
        $third = $this->getThirdPlaceMatch($tournament);
        if ($third?->isPlayed()) {
            $standings[3] = [$third->getWinner()];
        } elseif ($final->getRound() >= 2) {
            $semis = array_filter([$this->findMatch($tournament, $final->getRound() - 1, 1), $this->findMatch($tournament, $final->getRound() - 1, 2)]);
            $standings[3] = array_values(array_filter(array_map(fn (TournamentMatch $m) => $m->getLoser(), $semis)));
        }
        return array_filter($standings);
    }
}
