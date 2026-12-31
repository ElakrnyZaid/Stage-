<?php
namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\{Request, Response};

#[Route('/entreprises', name:'entreprises_')]
class EntrepriseController extends CrudController
{
    protected const ENTITY = \App\Entity\Entreprise::class;
    protected const FORM = \App\Form\EntrepriseType::class;
    protected const DIR = 'entreprise';
    protected const PREFIX = 'entreprises';
    protected const ACTION = 'Ajouter une entreprise';
    protected const SUCCESS = 'Entreprise ajoutée avec succès.';
}