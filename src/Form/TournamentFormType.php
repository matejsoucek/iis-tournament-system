<?php

namespace App\Form;

use App\Entity\Tournament;
use App\Enum\TournamentStatus;
use App\Enum\TournamentType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TournamentFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Tournament $t */
        $t = $builder->getData();
        $dateHelp = 'Formát: dd.mm.rrrr hh:mm';

        $builder
            ->add('name', TextType::class, ['label' => 'Název turnaje'])
            ->add('discipline', TextType::class, [
                'label' => 'Disciplína',
                'help' => 'Např. šachy, šipky, PC hry, pivo…',
                'attr' => ['list' => 'disciplines'],
            ])
            ->add('description', TextareaType::class, ['label' => 'Popis', 'required' => false, 'attr' => ['rows' => 4]])
            ->add('type', EnumType::class, [
                'class' => TournamentType::class,
                'label' => 'Typ turnaje',
                'choice_label' => fn (TournamentType $type) => $type->label(),
                'expanded' => true,
                'disabled' => $t->getStatus() === TournamentStatus::Registration,
            ])
            ->add('minTeamSize', IntegerType::class, ['label' => 'Min. hráčů v týmu', 'required' => false, 'attr' => ['min' => 1, 'data-team-only' => true]])
            ->add('maxTeamSize', IntegerType::class, ['label' => 'Max. hráčů v týmu', 'required' => false, 'attr' => ['min' => 1, 'data-team-only' => true]])
            ->add('maxParticipants', IntegerType::class, [
                'label' => 'Max. počet účastníků',
                'help' => 'Hráčů (u týmového turnaje týmů), 2–'.Tournament::MAX_PARTICIPANTS.'.',
                'attr' => ['min' => 2, 'max' => Tournament::MAX_PARTICIPANTS],
            ])
            ->add('startAt', DateTimeType::class, ['label' => 'Začátek turnaje', 'widget' => 'single_text', 'input' => 'datetime_immutable', 'help' => $dateHelp])
            ->add('registrationDeadline', DateTimeType::class, ['label' => 'Uzávěrka registrací', 'widget' => 'single_text', 'input' => 'datetime_immutable', 'help' => $dateHelp])
            ->add('matchDuration', IntegerType::class, ['label' => 'Délka zápasu (min)', 'help' => 'Pro výpočet harmonogramu.', 'attr' => ['min' => 1]])
            ->add('prize', TextType::class, ['label' => 'Výherní cena', 'required' => false])
            ->add('thirdPlaceMatch', CheckboxType::class, ['label' => 'Hrát zápas o 3. místo', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Tournament::class]);
    }
}
