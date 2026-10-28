<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;
use Symfony\Component\Validator\Constraints as Assert;

class ChangePasswordFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('currentPassword', PasswordType::class, [
                'label' => 'Současné heslo',
                'constraints' => [new Assert\NotBlank(), new UserPassword(message: 'Současné heslo není správné.')],
            ])
            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => ['label' => 'Nové heslo', 'help' => 'Alespoň 6 znaků.'],
                'second_options' => ['label' => 'Nové heslo znovu'],
                'invalid_message' => 'Hesla se neshodují.',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(min: 6, max: 4096)],
            ]);
    }
}
