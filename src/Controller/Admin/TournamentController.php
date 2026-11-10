<?php

namespace App\Controller\Admin;

use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\TournamentStatus;
use App\Repository\TournamentRepository;
use App\Service\TournamentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/tournaments')]
#[IsGranted('ROLE_ADMIN')]
class TournamentController extends AbstractController
{
    #[Route('', name: 'admin_tournament_list')]
    public function list(TournamentRepository $repo): Response
    {
        return $this->render('admin/tournament/list.html.twig', [
            'pending' => $repo->findBy(['status' => TournamentStatus::Pending], ['createdAt' => 'ASC']),
            'rejected' => $repo->findBy(['status' => TournamentStatus::Rejected], ['createdAt' => 'DESC'], 20),
        ]);
    }

    #[Route('/{id}/decide', name: 'admin_tournament_decide', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function decide(Tournament $tournament, Request $request, TournamentService $service): Response
    {
        if (!$this->isCsrfTokenValid('decide'.$tournament->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        /** @var User $admin */
        $admin = $this->getUser();
        try {
            if ($request->request->getString('decision') === 'approve') {
                $service->approve($tournament, $admin);
                $this->addFlash('success', 'Turnaj „'.$tournament->getName().'“ byl schválen, registrace jsou otevřené.');
            } else {
                $service->reject($tournament);
                $this->addFlash('warning', 'Turnaj „'.$tournament->getName().'“ byl zamítnut.');
            }
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
        return $this->redirectToRoute('admin_tournament_list');
    }
}
