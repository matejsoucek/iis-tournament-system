<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\AdminUserFormType;
use App\Repository\UserRepository;
use App\Service\Page;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]
class UserController extends AbstractController
{
    #[Route('', name: 'admin_user_list')]
    public function list(Request $request, UserRepository $users): Response
    {
        $qb = $users->searchQb($request->query->getString('q'), false);
        return $this->render('admin/user/list.html.twig', ['page' => Page::fromQuery($qb, $request->query->getInt('page', 1))]);
    }

    #[Route('/new', name: 'admin_user_new')]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        return $this->form(new User(), $request, $em, $hasher);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit', requirements: ['id' => '\d+'])]
    public function edit(User $user, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        return $this->form($user, $request, $em, $hasher);
    }

    private function form(User $user, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $isNew = $user->getId() === null;
        $form = $this->createForm(AdminUserFormType::class, $user, ['password_required' => $isNew]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($user === $this->getUser() && (!$user->isActive() || !$user->isAdmin())) {
                $this->addFlash('danger', 'Sám sobě nemůžete odebrat práva administrátora ani deaktivovat účet.');
                return $this->redirectToRoute('admin_user_edit', ['id' => $user->getId()]);
            }
            if ($password = $form->get('plainPassword')->getData()) {
                $user->setPassword($hasher->hashPassword($user, $password));
            }
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', $isNew ? 'Uživatel byl vytvořen.' : 'Uživatel byl uložen.');
            return $this->redirectToRoute('admin_user_list');
        }
        return $this->render('admin/user/form.html.twig', ['form' => $form, 'user' => $isNew ? null : $user]);
    }
}
