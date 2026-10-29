<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordFormType;
use App\Form\ProfileFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function edit(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $profileForm = $this->createForm(ProfileFormType::class, $user);
        $passwordForm = $this->createForm(ChangePasswordFormType::class);

        $profileForm->handleRequest($request);
        if ($profileForm->isSubmitted()) {
            if ($profileForm->isValid()) {
                $em->flush();
                $this->addFlash('success', 'Profil byl uložen.');
                return $this->redirectToRoute('app_profile');
            }
            $em->refresh($user);
        }

        $passwordForm->handleRequest($request);
        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $passwordForm->get('newPassword')->getData()));
            $em->flush();
            $this->addFlash('success', 'Heslo bylo změněno.');
            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profile/edit.html.twig', ['profileForm' => $profileForm, 'passwordForm' => $passwordForm]);
    }
}
