<?php
namespace App\Controller;

use App\Service\{StatistiqueService, ListeService};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class StatistiqueController extends AbstractController
{
    #[Route('/statistiques',name:'statistiques',methods:['GET'])]
    public function index(StatistiqueService $stats, ListeService $liste, Request $request): Response
    {
        return $this->render('statistique/index.html.twig',
            $stats->calculer($request) + ['filters'=>array_intersect_key($liste->options(),array_flip(['entreprise','secteur','statut']))]);
    }
}