<?php
namespace App\Controller;

use App\Service\ListeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class RechercheController extends AbstractController
{
    #[Route('/recherche',name:'recherche',methods:['GET'])]
    public function search(Request $request,ListeService $liste): Response
    {
        $results=[];
        $query=new Request(['q'=>$request->query->get('q')]);
        foreach (['entreprises','offres','candidatures'] as $module) {
            foreach (array_slice($liste->page($module,$query)['items'],0,3) as $item) {
                $results[]=['url'=>'/'.$module.'/'.$item->getId(),'label'=>match($module){
                    'entreprises'=>$item->getNom(),'offres'=>$item->getTitre(),default=>$item->getNomCandidat()
                }];
            }
        }
        return $this->json($results);
    }
}