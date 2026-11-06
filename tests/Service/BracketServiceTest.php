<?php

namespace App\Tests\Service;

use App\Entity\Participant;
use App\Entity\Tournament;
use App\Entity\TournamentMatch;
use App\Entity\User;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Service\BracketService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class BracketServiceTest extends TestCase
{
    private BracketService $service;

    protected function setUp(): void
    {
        $this->service = new BracketService($this->createStub(EntityManagerInterface::class));
    }

    public function testSeedOrderKeepsTopSeedsApart(): void
    {
        $this->assertSame([1, 2], BracketService::seedOrder(2));
        $this->assertSame([1, 4, 2, 3], BracketService::seedOrder(4));
        $this->assertSame([1, 8, 4, 5, 2, 7, 3, 6], BracketService::seedOrder(8));
    }

    public function testBracketSize(): void
    {
        $this->assertSame(2, BracketService::bracketSize(2));
        $this->assertSame(4, BracketService::bracketSize(3));
        $this->assertSame(8, BracketService::bracketSize(5));
        $this->assertSame(64, BracketService::bracketSize(33));
    }

    private function tournament(int $n, bool $thirdPlace = false): array
    {
        $t = (new Tournament(new User()))->setStatus(TournamentStatus::Registration)->setMaxParticipants(64)
            ->setStartAt(new \DateTimeImmutable('2026-12-01 18:00'))->setMatchDuration(30)->setThirdPlaceMatch($thirdPlace);
        $players = [];
        for ($i = 1; $i <= $n; $i++) {
            $p = (new Participant($t, (new User())->setUsername("p$i")))->setStatus(ParticipantStatus::Approved);
            (new \ReflectionProperty(Participant::class, 'id'))->setValue($p, $i);
            $t->getParticipants()->add($p);
            $players[$i] = $p;
        }
        return [$t, $players];
    }

    private function playAll(Tournament $t): void
    {
        while ($ready = array_values(array_filter($t->getMatches()->toArray(), fn (TournamentMatch $m) => $m->isReady()))) {
            $m = $ready[0];
            $m->getParticipant1()->getSeed() < $m->getParticipant2()->getSeed()
                ? $this->service->setResult($m, 2, 1) : $this->service->setResult($m, 1, 2);
        }
    }

    public function testByesGoToTopSeedsAndFavouritesMeetInFinal(): void
    {
        [$t, $p] = $this->tournament(6);
        $this->service->draw($t, [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6]);

        $this->assertSame(TournamentStatus::Running, $t->getStatus());
        $byes = array_filter($t->getMatches()->toArray(), fn (TournamentMatch $m) => $m->isBye());
        $this->assertCount(2, $byes);
        $this->assertEqualsCanonicalizing([1, 2], array_values(array_map(fn ($m) => $m->getWinner()->getSeed(), $byes)));
        $this->assertSame(7, $t->getMatches()->count());

        $this->playAll($t);
        $final = $this->service->getFinal($t);
        $this->assertSame([1, 2], [$final->getParticipant1()->getSeed(), $final->getParticipant2()->getSeed()]);
        $this->assertSame($p[1], $final->getWinner());
        $this->assertSame(TournamentStatus::Finished, $t->getStatus());
    }

    public function testThirdPlaceMatchAndStandings(): void
    {
        [$t, $p] = $this->tournament(4, thirdPlace: true);
        $this->service->draw($t, [1 => 1, 2 => 2, 3 => 3, 4 => 4]);
        $this->playAll($t);

        $standings = $this->service->getStandings($t);
        $this->assertSame([$p[1]], $standings[1]);
        $this->assertSame([$p[2]], $standings[2]);
        $this->assertSame([$p[3]], $standings[3]);
    }

    public function testScheduleIsSequentialWithoutByes(): void
    {
        [$t] = $this->tournament(3);
        $this->service->draw($t);
        $times = [];
        foreach ($t->getMatches() as $m) {
            $m->isBye() ? $this->assertNull($m->getScheduledAt()) : $times[] = $m->getScheduledAt()->format('H:i');
        }
        sort($times);
        $this->assertSame(['18:00', '18:30'], $times);
    }

    public function testDrawIsRejected(): void
    {
        [$t] = $this->tournament(2);
        $this->service->draw($t);
        $this->expectException(\DomainException::class);
        $this->service->setResult($t->getMatches()->first(), 1, 1);
    }

    public function testResultCannotChangeAfterNextMatchWasPlayed(): void
    {
        [$t] = $this->tournament(4);
        $this->service->draw($t, [1 => 1, 2 => 2, 3 => 3, 4 => 4]);
        $semi = $t->getMatches()->filter(fn ($m) => $m->getRound() === 1)->first();
        $this->service->setResult($semi, 3, 0);
        $this->assertTrue($this->service->canEnterResult($semi));
        $this->playAll($t);
        $this->assertFalse($this->service->canEnterResult($semi));
    }

    public function testManualSeedsMustBeAPermutation(): void
    {
        [$t] = $this->tournament(3);
        $this->expectException(\DomainException::class);
        $this->service->draw($t, [1 => 1, 2 => 1, 3 => 2]);
    }
}
