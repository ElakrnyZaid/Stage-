<?php
namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\{Request, Response};

#[Route('/offres', name:'offres_')]
class OffreStageController extends CrudController
{
    protected const ENTITY = \App\Entity\OffreStage::class;
    protected const FORM = \App\Form\OffreStageType::class;
    protected const DIR = 'offre_stage';
    protected const PREFIX = 'offres';
    protected const ACTION = 'Publier une offre';
    protected const SUCCESS = 'Offre publiée avec succès.';
}