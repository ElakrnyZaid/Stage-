<?php
namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\{Request, Response};

#[Route('/candidatures', name:'candidatures_')]
class CandidatureController extends CrudController
{
    protected const ENTITY = \App\Entity\Candidature::class;
    protected const FORM = \App\Form\CandidatureType::class;
    protected const DIR = 'candidature';
    protected const PREFIX = 'candidatures';
    protected const ACTION = 'Ajouter une candidature';
    protected const SUCCESS = 'Candidature enregistrée avec succès.';

    #[Route('/export.csv', name:'export', methods:['GET'])]
    public function export(Request $request): Response
    {
        $stream=fopen('php://temp','w+');
        fwrite($stream,"\xEF\xBB\xBF");
        fputcsv($stream,['Nom','Email','Offre','Entreprise','Date','Statut'],';','"','');
        foreach ($this->liste->page('candidatures',$request,true) as $c) {
            $row=[$c->getNomCandidat(),$c->getEmailCandidat(),$c->getOffreStage()->getTitre(),
                $c->getOffreStage()->getEntreprise()->getNom(),$c->getDateCandidature()->format('Y-m-d'),$c->getStatut()];
            fputcsv($stream,array_map(fn($s)=>preg_match('/^\s*[=+@-]/',$s) ? "'".$s : $s,$row),';','"','');
        }
        rewind($stream);
        return new Response(stream_get_contents($stream),200,['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename=candidatures.csv']);
    }

    #[Route('/{id}/cv',name:'cv',requirements:['id'=>'\d+'],methods:['POST'])]
    public function cv(int $id,Request $request): Response
    {
        $item=$this->find($id);
        if (!$this->isCsrfTokenValid('cv'.$id,$request->request->get('_token')) ||
            !$this->dossiers->allowed((string)$request->request->get('code'))) {
            throw $this->createAccessDeniedException();
        }
        $path=$this->dossiers->path($item->getCvFilename());
        if (!$path || !is_file($path)) throw $this->createNotFoundException();
        $response=$this->file($path,'CV.pdf');
        $response->headers->set('Cache-Control','private, no-store');
        return $response;
    }

    #[Route('/{id}/statut', name:'statut', requirements:['id'=>'\d+'], methods:['POST'])]
    public function statut(int $id, Request $request, \App\Service\CandidatureService $service): Response
    {
        $item = $this->find($id);
        if (!$this->isCsrfTokenValid('statut'.$id, $request->request->get('_token'))) {
            return $this->json(['error'=>'Session expirée'],403);
        }
        try {
            $service->changerStatut($item, (string)$request->request->get('statut'), $this->em);
            $this->dossiers->notify($item,false);
            return $this->json(['message'=>'Statut modifié avec succès.']);
        } catch (\InvalidArgumentException) {
            return $this->json(['error'=>'Statut invalide'],422);
        }
    }
}