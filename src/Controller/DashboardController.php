<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ParticipantRepository;
use App\Repository\TeamRepository;
use App\Repository\TournamentMatchRepository;
use App\Repository\TournamentRepository;
use App\Service\BracketService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(TournamentMatchRepository $matches, TournamentRepository $tournaments, TeamRepository $teams,
                          ParticipantRepository $participants, BracketService $bracket): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('dashboard/index.html.twig', [
            'upcoming' => $matches->findUpcomingForUser($user),
            'played' => $matches->findPlayedForUser($user),
            'playing' => $tournaments->findPlayedBy($user),
            'managed' => $tournaments->findManagedBy($user),
            'teams' => $user->getTeams(),
            'pendingCount' => $participants->countPendingForManager($user),
            'waitingCount' => $matches->countWaitingForResult($user),
            'bracket' => $bracket,
        ]);
    }
}
