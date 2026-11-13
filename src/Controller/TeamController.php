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

    #[Route('/{id}/members', name: 'team_member_add', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(TeamVoter::EDIT, 'team')]
    public function addMember(Team $team, Request $request, UserRepository $users, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('team-member'.$team->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $user = $users->find($request->request->getInt('user'));
        if (!$user || !$user->isActive()) {
            $this->addFlash('danger', 'Vyberte uživatele ze seznamu.');
        } elseif ($team->hasMember($user)) {
            $this->addFlash('warning', $user->getName().' už je členem týmu.');
        } else {
            $team->addMember($user);
            $em->flush();
            $this->addFlash('success', $user->getName().' byl(a) přidán(a) do týmu.');
        }
        return $this->redirectToRoute('team_edit', ['id' => $team->getId()]);
    }

    #[Route('/{id}/members/{user}/remove', name: 'team_member_remove', methods: ['POST'], requirements: ['id' => '\d+', 'user' => '\d+'])]
    #[IsGranted(TeamVoter::EDIT, 'team')]
    public function removeMember(Team $team, User $user, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('team-member'.$team->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($user === $team->getManager()) {
            $this->addFlash('danger', 'Správce týmu nelze z týmu odebrat.');
        } else {
            $team->removeMember($user);
            $em->flush();
            $this->addFlash('success', $user->getName().' byl(a) odebrán(a) z týmu.');
        }
        return $this->redirectToRoute('team_edit', ['id' => $team->getId()]);
    }

    #[Route('/{id}/delete', name: 'team_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted(TeamVoter::EDIT, 'team')]
    public function delete(Team $team, Request $request, EntityManagerInterface $em, ParticipantRepository $participants): Response
    {
        if (!$this->isCsrfTokenValid('delete-team'.$team->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($participants->count(['team' => $team]) > 0) {
            $this->addFlash('danger', 'Tým, který je nebo byl přihlášený do turnaje, nelze smazat.');
            return $this->redirectToRoute('team_edit', ['id' => $team->getId()]);
        }
        $em->remove($team);
        $em->flush();
        $this->addFlash('success', 'Tým byl smazán.');
        return $this->redirectToRoute('app_dashboard');
    }
}
