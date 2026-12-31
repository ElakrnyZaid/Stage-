<?php
namespace App\Service;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

class StatistiqueService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function calculer(?Request $request=null): array
    {
        $db=$this->em->getConnection();
        $qb=$db->createQueryBuilder()->from('entreprise','e')
            ->leftJoin('e','offre_stage','o','e.id=o.entreprise_id')
            ->leftJoin('o','candidature','c','o.id=c.offre_stage_id');
        foreach (['entreprise'=>'e.id =','secteur'=>'e.secteur =','statut'=>'c.statut =','de'=>'c.date_candidature >=','a'=>'c.date_candidature <='] as $key=>$condition) {
            if ($value=$request?->query->get($key)) {
                $qb->andWhere("$condition :$key")->setParameter($key,$value);
            }
        }
        $counts=(clone $qb)->select('COUNT(DISTINCT e.id) entreprises','COUNT(DISTINCT o.id) offres',
            'COUNT(DISTINCT CASE WHEN o.date_limite >= :today THEN o.id END) actives','COUNT(c.id) candidatures')
            ->setParameter('today',date('Y-m-d'))->executeQuery()->fetchAssociative();
        $counts['expirees']=$counts['offres']-$counts['actives'];
        $group=function(string $label,string $count,string $order='n DESC',?int $limit=null) use ($qb) {
            return (clone $qb)->select("$label AS libelle","COUNT($count) AS n")
                ->andWhere("$label IS NOT NULL")->groupBy('libelle')->orderBy(...explode(" ",$order))
                ->setMaxResults($limit)->executeQuery()->fetchAllKeyValue();
        };
        $statuses=array_replace(array_fill_keys(Candidature::STATUTS,0),$group('c.statut','c.id'));
        $months=$group("DATE_FORMAT(c.date_candidature,'%Y-%m')",'c.id','libelle ASC');
        $popular=$group("CONCAT(o.titre,' #',o.id)",'c.id','n DESC',$request ? 10 : null);
        $companies=$group("CONCAT(e.nom,' · ',e.ville)",'DISTINCT o.id','n DESC',5);
        $sectors=$group('IF(o.id IS NULL,NULL,e.secteur)','DISTINCT o.id');
        $cities=$group('o.lieu','DISTINCT o.id');
        $charts=[
            [$request ? 'Les 10 offres les plus demandées' : 'Candidatures par offre','bar',$popular],
            ['Statuts des candidatures','doughnut',$statuses],
            ['Évolution mensuelle','line',$months],
            ['Offres par secteur','doughnut',$sectors],
        ];
        if ($request) $charts[]=['Offres par ville','bar',$cities];
        $metrics=[
            ['Entreprises',$counts['entreprises'],'building-2','entreprises'],
            ['Offres de stage',$counts['offres'],'briefcase-business','offres'],
            ['Offres en cours',$counts['actives'],'circle-play','offres?etat=actives'],
            ['Offres expirées',$counts['expirees'],'clock-3','offres?etat=expirees'],
            ['Candidatures',$counts['candidatures'],'users','candidatures'],
        ];
        foreach (['Retenue'=>'user-check','Refusée'=>'user-x','Reçue'=>'inbox'] as $status=>$icon) {
            $metrics[]=[$status.'s',$statuses[$status],$icon,'candidatures?statut='.$status];
        }
        $ratios=[
            'Candidatures par offre'=>round($counts['candidatures']/max(1,$counts['offres']),2),
            'Taux de sélection'=>round(100*$statuses['Retenue']/max(1,$counts['candidatures']),1).' %',
            'Taux de refus'=>round(100*$statuses['Refusée']/max(1,$counts['candidatures']),1).' %'
        ];
        return compact('metrics','charts','companies','ratios');
    }

    public function activite(): array
    {
        $offers=$this->em->getRepository(OffreStage::class);
        $order=['createdAt'=>'DESC','id'=>'DESC'];
        return [
            'recentes'=>$offers->findBy([],$order,5),
            'dossiers'=>$this->em->getRepository(Candidature::class)->findBy([],$order,5),
            'proches'=>$offers->createQueryBuilder('o')->where('o.dateLimite BETWEEN :a AND :b')
                ->setParameter('a',date('Y-m-d'))->setParameter('b',date('Y-m-d',strtotime('+7 days')))
                ->orderBy('o.dateLimite')->getQuery()->getResult()
        ];
    }
}