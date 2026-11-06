<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Entity\Team;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\TournamentStatus;
use App\Enum\TournamentType;
use App\Form\TournamentFormType;
use App\Repository\ParticipantRepository;
use App\Repository\TeamRepository;
use App\Repository\TournamentRepository;
use App\Security\Voter\TournamentVoter;
use App\Service\BracketService;
use App\Service\Page;
use App\Service\TournamentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tournaments')]
class TournamentController extends AbstractController
{
    public function __construct(private TournamentService $service)
    {
    }

    #[Route('', name: 'tournament_list')]
    public function list(Request $request, TournamentRepository $repo): Response
    {
        $status = TournamentStatus::tryFrom($request->query->getString('status'));
        $type = TournamentType::tryFrom($request->query->getString('type'));
        $qb = $repo->searchQb($request->query->getString('q'), $status, $type, $request->query->getString('discipline'));

        return $this->render('tournament/list.html.twig', [
            'page' => Page::fromQuery($qb, $request->query->getInt('page', 1)),
            'disciplines' => $repo->findDisciplines(),
            'statuses' => TournamentStatus::public(),
            'types' => TournamentType::cases(),
        ]);
    }

    #[Route('/new', name: 'tournament_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em, TournamentRepository $repo): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $tournament = new Tournament($user);
        $start = (new \DateTimeImmutable('+7 days'))->setTime(18, 0);
        $tournament->setStartAt($start)->setRegistrationDeadline($start->modify('-1 day'));

        $form = $this->createForm(TournamentFormType::class, $tournament);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($tournament);
            $em->flush();
            $this->addFlash('success', 'Turnaj byl založen a čeká na schválení administrátorem.');
            return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId()]);
        }
        return $this->render('tournament/form.html.twig', ['form' => $form, 'tournament' => null, 'disciplines' => array_unique([...['šachy', 'šipky', 'PC hry', 'pivo'], ...$repo->findDisciplines()])]);
    }

    #[Route('/{id}', name: 'tournament_show', requirements: ['id' => '\d+'])]
    #[IsGranted(TournamentVoter::VIEW, 'tournament')]
    public function show(Tournament $tournament, Request $request, BracketService $bracket, ParticipantRepository $participants, TeamRepository $teams): Response
    {
        $user = $this->getUser();
        $tab = $request->query->getString('tab', 'info');
        if (!in_array($tab, ['info', 'participants', 'bracket', 'schedule'], true)) {
            $tab = 'info';
        }
        $schedule = array_filter($tournament->getMatches()->toArray(), fn ($m) => !$m->isBye());
        usort($schedule, fn ($a, $b) => [$a->getScheduledAt(), $a->getRound()] <=> [$b->getScheduledAt(), $b->getRound()]);

        return $this->render('tournament/show.html.twig', [
            't' => $tournament,
            'tab' => $tab,
            'bracketData' => $tournament->getMatches()->isEmpty() ? null : $bracket->getBracket($tournament),
            'bracket' => $bracket,
            'schedule' => $schedule,
            'standings' => $tournament->getStatus() === TournamentStatus::Finished ? $bracket->getStandings($tournament) : [],
            'myParticipant' => $user instanceof User ? $participants->findForPlayer($tournament, $user) : null,
            'myTeams' => $user instanceof User && $tournament->isTeam() ? $teams->findManagedBy($user) : [],
        ]);
    }

    #[Route('/{id}/edit', name: 'tournament_edit', requirements: ['id' => '\d+'])]
    #[IsGranted(TournamentVoter::EDIT, 'tournament')]
    public function edit(Tournament $tournament, Request $request, EntityManagerInterface $em, TournamentRepository $repo): Response
    {
        $form = $this->createForm(TournamentFormType::class, $tournament);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->service->resubmit($tournament);
            $em->flush();
            $this->addFlash('success', 'Turnaj byl uložen.');
            return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId()]);
        }
        return $this->render('tournament/form.html.twig', ['form' => $form, 'tournament' => $tournament, 'disciplines' => array_unique([...['šachy', 'šipky', 'PC hry', 'pivo'], ...$repo->findDisciplines()])]);
    }

    #[Route('/{id}/delete', name: 'tournament_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(TournamentVoter::EDIT, 'tournament')]
    public function delete(Tournament $tournament, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete-tournament'.$tournament->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            $this->service->delete($tournament);
            $this->addFlash('success', 'Turnaj byl smazán.');
            return $this->redirectToRoute('app_dashboard');
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
            return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId()]);
        }
    }

    #[Route('/{id}/register', name: 'tournament_register', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function register(Tournament $tournament, Request $request, TeamRepository $teams): Response
    {
        if (!$this->isCsrfTokenValid('register'.$tournament->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        /** @var User $user */
        $user = $this->getUser();
        try {
            if ($tournament->isTeam()) {
                $team = $teams->find($request->request->getInt('team'));
                if (!$team instanceof Team) {
                    throw new \DomainException('Vyberte tým.');
                }
                $this->service->registerTeam($tournament, $team, $user);
                $this->addFlash('success', 'Tým '.$team->getName().' byl přihlášen. Čeká na schválení správcem turnaje.');
            } else {
                $this->service->registerUser($tournament, $user);
                $this->addFlash('success', 'Byli jste přihlášeni. Přihláška čeká na schválení správcem turnaje.');
            }
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
        return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId(), 'tab' => 'participants']);
    }

    #[Route('/participants/{id}/withdraw', name: 'tournament_withdraw', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function withdraw(Participant $participant, Request $request): Response
    {
        $tournament = $participant->getTournament();
        $user = $this->getUser();
        $allowed = $participant->getUser() === $user || $participant->getTeam()?->getManager() === $user
            || $this->isGranted(TournamentVoter::MANAGE, $tournament);
        if (!$allowed || !$this->isCsrfTokenValid('withdraw'.$participant->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            $this->service->withdraw($participant);
            $this->addFlash('success', 'Přihláška byla zrušena.');
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
        return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId(), 'tab' => 'participants']);
    }
}
