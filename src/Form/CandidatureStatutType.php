<?php
namespace App\Form;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Symfony\Component\Form\{AbstractType, FormBuilderInterface};
use Symfony\Component\Form\Extension\Core\Type\{TextType, EmailType, IntegerType, DateType, TextareaType, ChoiceType};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CandidatureStatutType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('statut', ChoiceType::class, [
            'invalid_message' => 'Valeur invalide.',
            'choices' => array_combine(Candidature::STATUTS, Candidature::STATUTS),
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Candidature::class, 'csrf_message' => 'Session expirée. Rechargez la page.']);
    }
}