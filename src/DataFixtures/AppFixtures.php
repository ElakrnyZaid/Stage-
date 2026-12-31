<?php
namespace App\DataFixtures;

use App\Entity\{Entreprise, OffreStage, Candidature};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $today=new \DateTimeImmutable('today');
        $villes=['Casablanca','Rabat','Marrakech','Tanger','Fès','Agadir'];
        $noms=['Capgemini Maroc','Orange Maroc','Maroc Telecom','OCP','Attijariwafa Bank','CGI Maroc','Inetum','HPS','Managem','Royal Air Maroc','inwi','Deloitte Maroc'];
        $secteurs=['Informatique','Télécoms','Télécoms','Industrie','Banque','Informatique','Informatique','Finance','Industrie','Transport','Télécoms','Conseil'];
        foreach ($noms as $i=>$nom) {
            $e=new Entreprise();
            $e->setNom($nom);
            $e->setVille($villes[$i%6]);
            $e->setSecteur($secteurs[$i]);
            $e->setEmail("contact$i@example.com");
            $e->setCreatedAt($today->modify('-1 year'));
            $manager->persist($e);
            $entreprises[]=$e;
        }
        $titres=['Développeur PHP Symfony','Développeur Full Stack','Développeur Java Spring Boot','Analyste Data','Ingénieur réseaux','Assistant chef de projet','Développeur mobile','Designer UI/UX','Analyste cybersécurité','Administrateur de bases de données'];
        $missions=['Créer un portail de gestion avec Doctrine et Twig','Relier une interface React à une API métier','Tester des services REST avec Spring Boot','Construire un tableau de bord des ventes','Documenter le réseau interne','Préparer les revues de sprint','Concevoir une application de suivi des livraisons','Prototyper un parcours client accessible','Classer les alertes du centre de supervision','Optimiser les requêtes de reporting'];
        $n=0;
        for ($i=0;$i<25;$i++) {
            $o=new OffreStage();
            $o->setEntreprise($entreprises[$i<12?$i:($i%7)]);
            $o->setTitre($titres[$i%10]);
            $o->setDescription($missions[$i%10].'. Vous travaillerez en binôme avec un référent et présenterez vos résultats à l’équipe.');
            $o->setDureeMois([1,2,3,4,6][$i%5]);
            $o->setLieu($o->getEntreprise()->getVille());
            $o->setCreatedAt($today->modify('-'.(3+$i*7).' days'));
            $o->setDateLimite($today->modify((40+$i%4*12-$i*3).' days'));
            $manager->persist($o);
            for ($j=0;$j<1+($i*3)%5;$j++) {
                $c=new Candidature();
                $c->setNomCandidat(['Lina','Youssef','Salma','Mehdi','Aya','Omar','Imane','Nora','Adam','Rania'][$n%10].' '.['Alaoui','Tahiri','Bennani','Idrissi','Amrani','El Fassi','Saadi','Naciri'][intdiv($n,10)]);
                $c->setEmailCandidat("stage$n@example.com");
                $c->setOffreStage($o);
                $date=$o->getCreatedAt()->modify('+'.(2+$j).' days');
                $c->setDateCandidature($date);
                $c->setCreatedAt($date);
                $c->setStatut(Candidature::STATUTS[[0,1,0,2,1,0,2][$n%7]]);
                $manager->persist($c);
                $n++;
            }
        }
        $manager->flush();
    }
}