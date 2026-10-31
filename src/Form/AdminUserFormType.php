<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;

class AdminUserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('isAdmin', CheckboxType::class, ['label' => 'Administrátor', 'required' => false])
            ->add('isActive', CheckboxType::class, ['label' => 'Aktivní účet', 'required' => false]);
    }

    public function getParent(): string
    {
        return RegistrationFormType::class;
    }
}
