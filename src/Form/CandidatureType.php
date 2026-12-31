<?php
namespace App\Form;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Symfony\Component\Form\{AbstractType, FormBuilderInterface};
use Symfony\Component\Form\Extension\Core\Type\{TextType, EmailType, IntegerType, DateType, TextareaType, ChoiceType};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CandidatureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('nomCandidat', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 150],
        ]);
        $builder->add('emailCandidat', EmailType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 180],
        ]);
        $builder->add('dateCandidature', DateType::class, [
            'invalid_message' => 'Valeur invalide.',
            'widget' => 'single_text', 'input' => 'datetime_immutable',
        ]);
        $builder->add('cv', \Symfony\Component\Form\Extension\Core\Type\FileType::class, [
            'label'=>'CV (PDF, 5 Mo maximum)', 'mapped'=>false, 'required'=>false,
            'constraints'=>[new \Symfony\Component\Validator\Constraints\File(
                maxSize:'5M', extensions:['pdf'], mimeTypes:['application/pdf'],
                maxSizeMessage:'Le CV dépasse 5 Mo.', mimeTypesMessage:'PDF obligatoire.',
                extensionsMessage:'Choisissez un fichier PDF.'
            )]
        ]);
        $builder->add('statut', ChoiceType::class, [
            'invalid_message' => 'Valeur invalide.',
            'choices' => array_combine(Candidature::STATUTS, Candidature::STATUTS),
        ]);
        $builder->add('offreStage', EntityType::class, [
            'invalid_message' => 'Valeur invalide.',
            'class' => OffreStage::class, 'placeholder' => 'Sélectionner…',
            'disabled' => $builder->getData()->getId() !== null || $options['locked'],
            'query_builder' => function ($repo) use ($builder) {
                $qb = $repo->createQueryBuilder('o')->orderBy('o.titre');
                if (!$builder->getData()->getId()) {
                    $qb->where('o.dateLimite >= :today')->setParameter('today', date('Y-m-d'));
                }
                return $qb;
            },
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Candidature::class, 'csrf_message' => 'Session expirée. Rechargez la page.', 'locked' => false]);
    }
}