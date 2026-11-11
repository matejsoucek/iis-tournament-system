<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\TournamentMatchRepository;
use App\Repository\TournamentRepository;
use App\Repository\UserRepository;
use App\Service\Page;
use App\Service\StatsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class PlayerController extends AbstractController
{
    #[Route('/players', name: 'player_list')]
    public function list(Request $request, UserRepository $users, StatsService $statsService): Response
    {
        $sort = $request->query->getString('sort', 'wins');
        if (!in_array($sort, ['wins', 'titles', 'matches', 'name'])) {
            $sort = 'wins';
        }

        $stats = $statsService->allUsers();
        $rows = [];
        foreach ($users->searchQb($request->query->getString('q'))->getQuery()->getResult() as $user) {
            $row = $stats[$user->getId()] ?? StatsService::EMPTY;
            $row['user'] = $user;
            $rows[] = $row;
        }

        usort($rows, function ($a, $b) use ($sort) {
            if ($sort === 'name') {
                return strcmp($a['user']->getName(), $b['user']->getName());
            }
            return $b[$sort] <=> $a[$sort];
        });

        return $this->render('player/list.html.twig', [
            'page' => Page::fromArray($rows, $request->query->getInt('page', 1)),
            'sort' => $sort,
        ]);
    }

    #[Route('/players/{username}', name: 'player_show')]
    public function show(#[MapEntity(mapping: ['username' => 'username'])] User $user, StatsService $stats,
                         TournamentMatchRepository $matches, TournamentRepository $tournaments): Response
    {
        if (!$user->isActive() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException();
        }
        return $this->render('player/show.html.twig', [
            'player' => $user,
            'stats' => $stats->forUser($user),
            'matches' => $matches->findPlayedForUser($user, 30),
            'tournaments' => array_filter($tournaments->findPlayedBy($user), fn ($t) => $t->isPublic()),
        ]);
    }

    #[Route('/api/users', name: 'api_users')]
    #[IsGranted('ROLE_USER')]
    public function autocomplete(Request $request, UserRepository $users): JsonResponse
    {
        $result = [];
        foreach ($users->searchQb($request->query->getString('q'))->setMaxResults(10)->getQuery()->getResult() as $user) {
            $result[] = ['value' => $user->getId(), 'text' => $user->getName().' ('.$user->getUsername().')'];
        }
        return $this->json($result);
    }
}
