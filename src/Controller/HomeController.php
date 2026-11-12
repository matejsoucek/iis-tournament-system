<?php

namespace App\Controller;

use App\Enum\TournamentStatus;
use App\Repository\TournamentRepository;
use App\Service\BracketService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(TournamentRepository $tournaments, BracketService $bracket): Response
    {
        $finished = $tournaments->findByStatus(TournamentStatus::Finished, 6, 'DESC');
        $winners = [];
        foreach ($finished as $t) {
            $winners[$t->getId()] = $bracket->getFinal($t)?->getWinner();
        }
        return $this->render('home/index.html.twig', [
            'running' => $tournaments->findByStatus(TournamentStatus::Running),
            'registration' => $tournaments->findByStatus(TournamentStatus::Registration),
            'finished' => $finished,
            'winners' => $winners,
        ]);
    }
}
