<?php

namespace App\Security\Voter;

use App\Entity\Tournament;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TournamentVoter extends Voter
{
    public const VIEW = 'TOURNAMENT_VIEW';
    public const MANAGE = 'TOURNAMENT_MANAGE';
    public const EDIT = 'TOURNAMENT_EDIT';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::MANAGE, self::EDIT], true) && $subject instanceof Tournament;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        /** @var Tournament $subject */
        $user = $token->getUser();
        $canManage = $user instanceof User && ($user->isAdmin() || $subject->getManager() === $user);

        return match ($attribute) {
            self::VIEW => $subject->isPublic() || $canManage,
            self::MANAGE => $canManage,
            self::EDIT => $canManage && $subject->isEditable(),
        };
    }
}
