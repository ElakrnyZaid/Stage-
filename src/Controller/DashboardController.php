<?php
namespace App\Controller;

use App\Service\{StatistiqueService, ListeService};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/',name:'home',methods:['GET'])]
    public function home(): Response { return $this->redirectToRoute('dashboard'); }

    #[Route('/dashboard',name:'dashboard',methods:['GET'])]
    public function index(StatistiqueService $stats): Response
    {
        return $this->render('dashboard/index.html.twig',
            $stats->calculer() + $stats->activite());
    }
}