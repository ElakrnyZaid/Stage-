<?php
namespace App\Form;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Symfony\Component\Form\{AbstractType, FormBuilderInterface};
use Symfony\Component\Form\Extension\Core\Type\{TextType, EmailType, IntegerType, DateType, TextareaType, ChoiceType};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EntrepriseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('nom', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 150],
        ]);
        $builder->add('ville', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 100],
        ]);
        $builder->add('secteur', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 100],
        ]);
        $builder->add('email', EmailType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 180],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Entreprise::class, 'csrf_message' => 'Session expirée. Rechargez la page.']);
    }
}