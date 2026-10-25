<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, ['label' => 'Uživatelské jméno', 'help' => '3–50 znaků: písmena bez diakritiky, číslice, _ . -'])
            ->add('email', EmailType::class, ['label' => 'E-mail'])
            ->add('displayName', TextType::class, ['label' => 'Zobrazované jméno', 'required' => false, 'help' => 'Když nevyplníte, zobrazí se uživatelské jméno.'])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => $options['password_required'],
                'first_options' => ['label' => 'Heslo', 'help' => $options['password_required'] ? 'Alespoň 6 znaků.' : 'Vyplňte jen pokud chcete heslo změnit.'],
                'second_options' => ['label' => 'Heslo znovu'],
                'invalid_message' => 'Hesla se neshodují.',
                'constraints' => array_filter([
                    $options['password_required'] ? new Assert\NotBlank() : null,
                    new Assert\Length(min: 6, max: 4096),
                ]),
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class, 'password_required' => true]);
    }
}
