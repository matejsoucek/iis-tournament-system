<?php

namespace App\DataFixtures;

use App\Entity\Participant;
use App\Entity\Team;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Enum\TournamentType;
use App\Service\BracketService;
use App\Service\TournamentService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    /** @var array<string, User> */
    private array $users = [];
    /** @var array<string, Team> */
    private array $teams = [];
    /** @var array<string, \DateTimeImmutable> */
    private array $realStart = [];

    public function __construct(
        private UserPasswordHasherInterface $hasher,
        private BracketService $bracket,
        private TournamentService $tournaments,
    ) {
    }

    public function load(ObjectManager $om): void
    {
        mt_srand(2026);

        $this->user($om, 'admin', 'Administrátor', admin: true);
        foreach ([
            'jan' => 'Jan Novák', 'petr' => 'Petr Svoboda', 'eva' => 'Eva Dvořáková', 'lucie' => 'Lucie Černá',
            'tomas' => 'Tomáš Procházka', 'martin' => 'Martin Kučera', 'karel' => null, 'jana' => 'Jana Veselá',
            'ondra' => 'Ondřej Horák', 'marek' => null, 'pavla' => 'Pavla Němcová', 'filip' => 'Filip Marek',
            'adam' => 'Adam Pokorný', 'vojta' => 'Vojtěch Král', 'sara' => 'Sára Benešová', 'klara' => 'Klára Fialová',
            'david' => 'David Růžička', 'honza' => null,
            'roman' => 'Roman Dušek', 'iveta' => 'Iveta Malá', 'lukas' => 'Lukáš Bartoš', 'tereza' => 'Tereza Holubová',
            'jakub' => 'Jakub Šimek', 'monika' => 'Monika Kolářová', 'radek' => null, 'barbora' => 'Barbora Urbanová',
            'michal' => 'Michal Polák', 'nikola' => 'Nikola Hrubá', 'stepan' => 'Štěpán Jelínek', 'veronika' => 'Veronika Kadlecová',
            'daniel' => 'Daniel Moravec', 'zuzana' => 'Zuzana Pešková',
        ] as $login => $name) {
            $this->user($om, $login, $name);
        }
        $this->user($om, 'blokovany', 'Zablokovaný uživatel', active: false);

        $this->team($om, 'Pivní bratrstvo', 'eva', ['jan', 'petr', 'marek'], 'https://flagcdn.com/w80/cz.png');
        $this->team($om, 'Šipkaři z koleje', 'jan', ['tomas', 'marek'], 'https://flagcdn.com/w80/sk.png');
        $this->team($om, 'Pixel Warriors', 'ondra', ['filip', 'adam', 'vojta', 'david'], 'https://flagcdn.com/w80/jp.png');
        $this->team($om, 'Noční směna', 'martin', ['lucie', 'jana', 'pavla', 'honza'], 'https://flagcdn.com/w80/no.png');
        $this->team($om, 'Rychlé prsty', 'sara', ['klara', 'eva', 'karel'], 'https://flagcdn.com/w80/it.png');
        $this->team($om, 'Kostky', 'marek', ['tomas', 'petr', 'klara'], null);
        $this->team($om, 'Bez loga', 'honza', ['david'], null);
        $om->flush();

        $t = $this->tournament($om, 'Podzimní šachový turnaj', 'šachy', TournamentType::Individual, 'petr', '-30 days', 8,
            prize: 'Šachové hodiny', third: true, description: "Klasický vyřazovací turnaj v rapid šachu (15+10).\nHraje se v klubovně.");
        $this->approve($t);
        $this->registerUsers($t, ['jan', 'eva', 'lucie', 'tomas', 'martin', 'karel', 'jana', 'ondra'], approveAll: true);
        $this->draw($t);
        $this->playAll($t, 3);

        $t = $this->tournament($om, 'Stolní fotbal – letní pohár', 'stolní fotbal', TournamentType::Team, 'jana', '-20 days', 4,
            teamSize: [2, 5], prize: 'Sud piva');
        $this->approve($t);
        $this->registerTeams($t, ['Pivní bratrstvo', 'Pixel Warriors', 'Noční směna']);
        $this->draw($t);
        $this->playAll($t, 10);

        $t = $this->tournament($om, 'Šipky – Velká cena klubu', 'šipky', TournamentType::Individual, 'jan', '-1 day', 8,
            prize: 'Sada šipek', third: true, description: 'Hra 501, double out. Na vítězství 3 legy.');
        $this->approve($t);
        $this->registerUsers($t, ['petr', 'eva', 'tomas', 'marek', 'pavla', 'filip'], approveAll: true);
        $this->draw($t);
        $this->playAll($t, 3, maxMatches: 3);

        $t = $this->tournament($om, 'Šipky – zimní open', 'šipky', TournamentType::Individual, 'petr', '-3 hours', 32,
            prize: 'Pohár a poukaz do baru', third: true, duration: 20, description: 'Otevřený turnaj pro všechny členy klubu. Hra 501, na 3 vítězné legy.');
        $this->approve($t);
        $players = array_keys(array_filter($this->users, fn (User $u) => $u->isActive() && !$u->isAdmin()));
        $this->registerUsers($t, array_slice($players, 0, 27), approveAll: true);
        $this->draw($t);
        $this->playAll($t, 3, maxMatches: 15);

        $t = $this->tournament($om, 'CS2 klubová liga', 'PC hry', TournamentType::Team, 'ondra', '-2 hours', 8,
            teamSize: [2, 5], prize: 'Herní myši pro vítězný tým', third: true, duration: 60);
        $this->approve($t);
        $this->registerTeams($t, ['Pixel Warriors', 'Noční směna', 'Rychlé prsty', 'Šipkaři z koleje']);
        $this->draw($t);
        $this->playAll($t, 16, maxMatches: 1);

        $t = $this->tournament($om, 'Bleskový šach', 'šachy', TournamentType::Individual, 'lucie', '+10 days', 16,
            description: 'Bleskovky 3+2, přihlaste se do uzávěrky.');
        $this->approve($t);
        $this->registerUsers($t, ['jan', 'eva', 'karel', 'adam', 'sara']);
        $this->setStatus($t, ['jan', 'eva', 'karel'], ParticipantStatus::Approved);

        $t = $this->tournament($om, 'Pivní štafeta', 'pivo', TournamentType::Team, 'eva', '+14 days', 8,
            teamSize: [3, 5], prize: 'Pivní korbely', description: 'Štafeta 4 × 0,5 l. Pijte zodpovědně.');
        $this->approve($t);
        $this->registerTeams($t, ['Pixel Warriors', 'Noční směna', 'Kostky']);
        $this->setStatus($t, ['Pixel Warriors', 'Noční směna'], ParticipantStatus::Approved);

        $this->tournament($om, 'FIFA 26 turnaj', 'PC hry', TournamentType::Individual, 'tomas', '+20 days', 16,
            description: 'Turnaj ve FIFA na PS5 v klubovně.');
        $this->tournament($om, 'Šipky ve dvojicích', 'šipky', TournamentType::Team, 'jan', '+25 days', 8, teamSize: [2, 2]);
        $t = $this->tournament($om, 'Karetní večer', 'karty', TournamentType::Individual, 'martin', '+7 days', 8);
        $this->tournaments->reject($t);

        $om->flush();
    }

    private function user(ObjectManager $om, string $login, ?string $name, bool $admin = false, bool $active = true): void
    {
        $u = (new User())->setUsername($login)->setEmail($login.'@example.com')->setDisplayName($name)
            ->setIsAdmin($admin)->setIsActive($active);
        $u->setPassword($this->hasher->hashPassword($u, $login));
        $om->persist($u);
        $this->users[$login] = $u;
    }

    private function team(ObjectManager $om, string $name, string $manager, array $members, ?string $logo): void
    {
        $team = (new Team($this->users[$manager]))->setName($name)->setLogoUrl($logo);
        foreach ($members as $m) {
            $team->addMember($this->users[$m]);
        }
        $om->persist($team);
        $this->teams[$name] = $team;
    }

    private function tournament(ObjectManager $om, string $name, string $discipline, TournamentType $type, string $manager,
                                string $start, int $max, ?array $teamSize = null, ?string $prize = null, bool $third = false,
                                ?string $description = null, int $duration = 30): Tournament
    {
        $startAt = new \DateTimeImmutable($start);
        $startAt = str_contains($start, 'hour') ? $startAt->setTime((int) $startAt->format('H'), 0) : $startAt->setTime(18, 0);
        if ($startAt < new \DateTimeImmutable()) {
            $this->realStart[$name] = $startAt;
            $startAt = new \DateTimeImmutable('+30 days 18:00');
        }
        $t = (new Tournament($this->users[$manager]))
            ->setName($name)->setDiscipline($discipline)->setType($type)->setDescription($description)
            ->setStartAt($startAt)->setRegistrationDeadline($startAt->modify('-1 day'))
            ->setMaxParticipants($max)->setPrize($prize)->setThirdPlaceMatch($third)->setMatchDuration($duration);
        if ($teamSize) {
            $t->setMinTeamSize($teamSize[0])->setMaxTeamSize($teamSize[1]);
        }
        $om->persist($t);
        $om->flush();
        return $t;
    }

    private function approve(Tournament $t): void
    {
        $this->tournaments->approve($t, $this->users['admin']);
    }

    private function registerUsers(Tournament $t, array $logins, bool $approveAll = false): void
    {
        foreach ($logins as $login) {
            $p = $this->tournaments->registerUser($t, $this->users[$login]);
            if ($approveAll) {
                $this->tournaments->setParticipantStatus($p, ParticipantStatus::Approved);
            }
        }
    }

    private function registerTeams(Tournament $t, array $names): void
    {
        foreach ($names as $name) {
            $team = $this->teams[$name];
            $p = $this->tournaments->registerTeam($t, $team, $team->getManager());
            if (isset($this->realStart[$t->getName()])) {
                $this->tournaments->setParticipantStatus($p, ParticipantStatus::Approved);
            }
        }
    }

    private function draw(Tournament $t): void
    {
        $start = $this->realStart[$t->getName()];
        $t->setRegistrationDeadline($start->modify('-1 day'))->setStartAt($start);
        $this->bracket->draw($t);
    }

    private function setStatus(Tournament $t, array $names, ParticipantStatus $status): void
    {
        foreach ($t->getParticipants() as $p) {
            if (in_array($p->getUser()?->getUsername() ?? $p->getTeam()?->getName(), $names, true)) {
                $this->tournaments->setParticipantStatus($p, $status);
            }
        }
    }

    private function playAll(Tournament $t, int $maxScore, int $maxMatches = PHP_INT_MAX): void
    {
        $played = 0;
        while ($played < $maxMatches) {
            $ready = array_filter($t->getMatches()->toArray(), fn ($m) => $m->isReady());
            if (!$ready) {
                return;
            }
            usort($ready, fn ($a, $b) => $a->getScheduledAt() <=> $b->getScheduledAt());
            $m = $ready[0];
            $winner = mt_rand(1, $maxScore);
            $loser = mt_rand(0, $winner - 1);
            mt_rand(0, 1) ? $this->bracket->setResult($m, $winner, $loser) : $this->bracket->setResult($m, $loser, $winner);
            $played++;
        }
    }
}
