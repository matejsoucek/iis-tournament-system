<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Entity\Tournament;
use App\Entity\TournamentMatch;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use App\Security\Voter\TournamentVoter;
use App\Service\BracketService;
use App\Service\TournamentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TournamentManageController extends AbstractController
{
    public function __construct(private BracketService $bracket, private TournamentService $service)
    {
    }

    private function checkCsrf(Request $request, string $id): void
    {
        if (!$this->isCsrfTokenValid($id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Neplatný CSRF token.');
        }
    }

    #[Route('/tournaments/{id}/manage', name: 'tournament_manage', requirements: ['id' => '\d+'])]
    public function manage(Tournament $tournament): Response
    {
        $this->denyAccessUnlessGranted(TournamentVoter::MANAGE, $tournament);

        $matches = array_filter($tournament->getMatches()->toArray(), fn (TournamentMatch $m) => !$m->isBye());
        usort($matches, fn ($a, $b) => [$a->getScheduledAt(), $a->getRound()] <=> [$b->getScheduledAt(), $b->getRound()]);

        return $this->render('tournament/manage.html.twig', [
            't' => $tournament,
            'matches' => $matches,
            'bracket' => $this->bracket,
        ]);
    }

    #[Route('/participants/{id}/status', name: 'participant_status', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function participantStatus(Participant $participant, Request $request): Response
    {
        $tournament = $participant->getTournament();
        $this->denyAccessUnlessGranted(TournamentVoter::MANAGE, $tournament);
        $this->checkCsrf($request, 'participant'.$participant->getId());

        $status = ParticipantStatus::tryFrom($request->request->getString('status'));
        try {
            if ($status === null) {
                throw new \DomainException('Neplatný stav přihlášky.');
            }
            $this->service->setParticipantStatus($participant, $status);
            $this->addFlash('success', $participant->getName().': '.mb_strtolower($status->label()).'.');
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
        return $this->redirectToRoute('tournament_manage', ['id' => $tournament->getId()]);
    }

    #[Route('/tournaments/{id}/draw', name: 'tournament_draw', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function draw(Tournament $tournament, Request $request): Response
    {
        $this->denyAccessUnlessGranted(TournamentVoter::MANAGE, $tournament);
        $this->checkCsrf($request, 'draw'.$tournament->getId());

        $manual = $request->request->getString('mode') === 'manual';
        $seeds = $manual ? $request->request->all('seed') : null;
        try {
            $this->bracket->draw($tournament, $seeds);
            $this->addFlash('success', 'Turnaj byl vylosován a spuštěn.');
            return $this->redirectToRoute('tournament_show', ['id' => $tournament->getId(), 'tab' => 'bracket']);
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
            return $this->redirectToRoute('tournament_manage', ['id' => $tournament->getId()]);
        }
    }

    #[Route('/matches/{id}', name: 'match_update', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function updateMatch(TournamentMatch $match, Request $request, EntityManagerInterface $em): Response
    {
        $tournament = $match->getTournament();
        $this->denyAccessUnlessGranted(TournamentVoter::MANAGE, $tournament);
        $this->checkCsrf($request, 'match'.$match->getId());

        try {
            if ($tournament->getStatus() !== TournamentStatus::Running) {
                throw new \DomainException('Zápasy lze upravovat jen u probíhajícího turnaje.');
            }
            $time = trim($request->request->getString('scheduledAt'));
            if ($time !== '') {
                $date = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $time);
                if ($date === false) {
                    throw new \DomainException('Neplatný čas zápasu.');
                }
                $match->setScheduledAt($date);
            }
            $s1 = trim($request->request->getString('score1'));
            $s2 = trim($request->request->getString('score2'));
            if ($s1 !== '' || $s2 !== '') {
                if (!ctype_digit($s1) || !ctype_digit($s2) || strlen($s1) > 6 || strlen($s2) > 6) {
                    throw new \DomainException('Skóre musí být nezáporná celá čísla.');
                }
                $this->bracket->setResult($match, (int) $s1, (int) $s2);
            } else {
                $em->flush();
            }
            $this->addFlash('success', $tournament->getStatus() === TournamentStatus::Finished
                ? 'Výsledek finále uložen – turnaj je ukončen.' : 'Zápas byl uložen.');
        } catch (\DomainException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
        return $this->redirectToRoute('tournament_manage', ['id' => $tournament->getId(), '_fragment' => 'match-'.$match->getId()]);
    }
}
