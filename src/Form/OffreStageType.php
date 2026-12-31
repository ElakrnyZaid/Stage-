<?php
namespace App\Form;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Symfony\Component\Form\{AbstractType, FormBuilderInterface};
use Symfony\Component\Form\Extension\Core\Type\{TextType, EmailType, IntegerType, DateType, TextareaType, ChoiceType};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OffreStageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('titre', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 200],
        ]);
        $builder->add('description', TextareaType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['rows' => 5],
        ]);
        $builder->add('dureeMois', IntegerType::class, [
            'invalid_message' => 'Valeur invalide.',
            'label'=>'Durée (mois)', 'attr' => ['min' => 1, 'max' => 2147483647],
        ]);
        $builder->get('dureeMois')->addEventListener(\Symfony\Component\Form\FormEvents::PRE_SUBMIT,
            static function (\Symfony\Component\Form\FormEvent $event): void {
                if (!is_scalar($event->getData()) || !ctype_digit((string)$event->getData())) {
                    $event->getForm()->addError(new \Symfony\Component\Form\FormError('Saisissez un nombre entier de mois.'));
                }
            });
        $builder->add('lieu', TextType::class, [
            'invalid_message' => 'Valeur invalide.',
            'attr' => ['maxlength' => 150],
        ]);
        $builder->add('dateLimite', DateType::class, [
            'invalid_message' => 'Valeur invalide.',
            'widget' => 'single_text', 'input' => 'datetime_immutable',
        ]);
        $builder->add('entreprise', EntityType::class, [
            'invalid_message' => 'Valeur invalide.',
            'class' => Entreprise::class, 'placeholder' => 'Sélectionner…',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => OffreStage::class, 'csrf_message' => 'Session expirée. Rechargez la page.']);
    }
}