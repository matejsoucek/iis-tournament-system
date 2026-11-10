<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Form\TeamFormType;
use App\Repository\ParticipantRepository;
use App\Repository\TeamRepository;
use App\Repository\TournamentMatchRepository;
use App\Repository\UserRepository;
use App\Security\Voter\TeamVoter;
use App\Service\Page;
use App\Service\StatsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/teams')]
class TeamController extends AbstractController
{
    #[Route('', name: 'team_list')]
    public function list(Request $request, TeamRepository $teams, StatsService $statsService): Response
    {
        $stats = $statsService->allTeams();
        $rows = [];
        foreach ($teams->searchQb($request->query->getString('q'))->getQuery()->getResult() as $team) {
            $row = $stats[$team->getId()] ?? StatsService::EMPTY;
            $row['team'] = $team;
            $rows[] = $row;
        }
        usort($rows, fn ($a, $b) => $b['wins'] <=> $a['wins']);

        return $this->render('team/list.html.twig', ['page' => Page::fromArray($rows, $request->query->getInt('page', 1))]);
    }

    #[Route('/{id}', name: 'team_show', requirements: ['id' => '\d+'])]
    public function show(Team $team, StatsService $stats, ParticipantRepository $participants, TournamentMatchRepository $matches): Response
    {
        return $this->render('team/show.html.twig', [
            'team' => $team,
            'stats' => $stats->forTeam($team),
            'participations' => $participants->findBy(['team' => $team], ['registeredAt' => 'DESC']),
            'matches' => $matches->findPlayedForTeam($team),
        ]);
    }

    #[Route('/new', name: 'team_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $team = new Team($user);
        $form = $this->createForm(TeamFormType::class, $team);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($team);
            $em->flush();
            $this->addFlash('success', 'Tým byl založen. Teď můžete přidat členy.');
            return $this->redirectToRoute('team_edit', ['id' => $team->getId()]);
        }
        return $this->render('team/form.html.twig', ['form' => $form, 'team' => null]);
    }

    #[Route('/{id}/edit', name: 'team_edit', requirements: ['id' => '\d+'])]
    #[IsGranted(TeamVoter::EDIT, 'team')]
    public function edit(Team $team, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(TeamFormType::class, $team);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Tým byl uložen.');
            return $this->redirectToRoute('team_edit', ['id' => $team->getId()]);
        }
        return $this->render('team/form.html.twig', ['form' => $form, 'team' => $team]);
    }
}
