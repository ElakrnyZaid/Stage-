<?php
namespace App\Service;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;

class ListeService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function options(): array
    {
        $db = $this->em->getConnection();
        $options = [
            'entreprise'=>$db->fetchAllKeyValue('SELECT id, CONCAT(nom," · ",ville) FROM entreprise ORDER BY nom'),
            'offre'=>$db->fetchAllKeyValue('SELECT o.id, CONCAT(o.titre," · ",e.nom) FROM offre_stage o JOIN entreprise e ON e.id=o.entreprise_id ORDER BY titre'),
            'statut'=>array_combine(Candidature::STATUTS,Candidature::STATUTS)
        ];
        foreach (['ville'=>'entreprise','secteur'=>'entreprise','lieu'=>'offre_stage','duree_mois'=>'offre_stage'] as $field=>$table) {
            $options[$field]=$db->fetchAllKeyValue("SELECT DISTINCT $field, $field FROM $table ORDER BY $field");
        }
        return $options;
    }

    public function page(string $module, Request $request, bool $export=false): array
    {
        $params=$request->query;
        $options=$this->options();
        $filters=[];
        $counters=[];
        $sorts=['Récentes'=>'x.createdAt DESC','Anciennes'=>'x.createdAt ASC'];
        if ($module==='entreprises') {
            $qb=$this->em->createQueryBuilder()->select('x','SIZE(x.offreStages) AS HIDDEN total')->from(Entreprise::class,'x');
            $search='x.nom LIKE :q';
            $fields=['ville'=>'x.ville','secteur'=>'x.secteur'];
            $sorts+=['Nom A–Z'=>'x.nom ASC','Nom Z–A'=>'x.nom DESC','Nb. offres'=>'total DESC'];
        } elseif ($module==='offres') {
            $qb=$this->em->createQueryBuilder()->select('x','e','SIZE(x.candidatures) AS HIDDEN total')->from(OffreStage::class,'x')->join('x.entreprise','e');
            $search='x.titre LIKE :q OR e.nom LIKE :q';
            $fields=['entreprise'=>'e.id','lieu'=>'x.lieu','duree_mois'=>'x.dureeMois'];
            $sorts+=['Échéance ↑'=>'x.dateLimite ASC','Échéance ↓'=>'x.dateLimite DESC','Candidatures ↓'=>'total DESC','Candidatures ↑'=>'total ASC'];
            $condition=match ($params->get('etat')) {
                'actives'=>'x.dateLimite >= :today',
                'expirees'=>'x.dateLimite < :today',
                'proches'=>'x.dateLimite BETWEEN :today AND :soon',
                default=>null
            };
            if ($condition) {
                $qb->andWhere($condition)->setParameter('today',date('Y-m-d'));
                if (str_contains($condition,':soon')) $qb->setParameter('soon',date('Y-m-d',strtotime('+7 days')));
            }
        } else {
            $qb=$this->em->createQueryBuilder()->select('x','o','e')->from(Candidature::class,'x')->join('x.offreStage','o')->join('o.entreprise','e');
            $search='x.nomCandidat LIKE :q OR x.emailCandidat LIKE :q OR e.nom LIKE :q';
            $fields=['entreprise'=>'e.id','offre'=>'o.id','statut'=>'x.statut'];
            if ($date=$params->get('date')) $qb->andWhere('x.dateCandidature = :date')->setParameter('date',$date);
            $counters=array_fill_keys(Candidature::STATUTS,0);
        }
        if ($term=trim((string)$params->get('q'))) $qb->andWhere($search)->setParameter('q','%'.$term.'%');
        foreach ($fields as $key=>$field) {
            $filters[$key]=$options[$key];
            if ($value=$params->get($key)) $qb->andWhere("$field = :$key")->setParameter($key,$value);
        }
        if ($counters) {
            foreach ((clone $qb)->select('x.statut, COUNT(x.id) AS n')->groupBy('x.statut')->getQuery()->getResult() as $row) {
                $counters[$row['statut']]=$row['n'];
            }
        }
        [$field,$order]=explode(' ',$sorts[$params->get('tri')] ?? reset($sorts));
        $qb->orderBy($field,$order)->addOrderBy('x.id','DESC');
        if ($export) return $qb->getQuery()->getResult();
        $paginator=new Paginator($qb,false);
        $total=count($paginator);
        $pages=max(1,ceil($total/9));
        $page=max(1,min($pages,$params->getInt('page',1)));
        $items=$qb->setFirstResult(($page-1)*9)->setMaxResults(9)->getQuery()->getResult();
        return compact('items','page','pages','total','filters','sorts','counters');
    }
}