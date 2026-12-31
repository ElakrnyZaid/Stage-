<?php
namespace App\Tests;

use App\Entity\{Candidature, OffreStage, Entreprise};
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Doctrine\ORM\EntityManagerInterface;

class StageFlowTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        $this->client=self::createClient();
        $this->client->disableReboot();
        $this->em=self::getContainer()->get(EntityManagerInterface::class);
        self::assertStringEndsWith('_test',$this->em->getConnection()->getDatabase());
        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        if (isset($this->em) && $this->em->getConnection()->isTransactionActive()) {
            $this->em->getConnection()->rollBack();
        }
        parent::tearDown();
    }

    private function save(string $path, array $values, bool $valid=true): int
    {
        $this->client->request('GET',$path);
        self::assertResponseIsSuccessful();
        $this->client->submitForm('Enregistrer',$values);
        if (!$valid) {
            self::assertResponseStatusCodeSame(422);
            self::assertSelectorExists('.invalid-feedback');
            return 0;
        }
        self::assertResponseRedirects();
        $location=$this->client->getResponse()->headers->get('Location');
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        return (int)basename($location);
    }

    private function entreprise(): int
    {
        return $this->save('/entreprises/nouvelle',[
            'entreprise[nom]'=>'Rafi Studio','entreprise[ville]'=>'Casablanca',
            'entreprise[secteur]'=>'Développement informatique','entreprise[email]'=>'contact.rafistudio@example.com'
        ]);
    }

    private function offre(int $e): int
    {
        return $this->save('/offres/nouvelle',[
            'offre_stage[entreprise]'=>$e,'offre_stage[titre]'=>'Développeur Full Stack Symfony',
            'offre_stage[description]'=>'Développement avec Symfony, Doctrine, Twig et MySQL.',
            'offre_stage[dureeMois]'=>3,'offre_stage[lieu]'=>'Casablanca',
            'offre_stage[dateLimite]'=>date('Y-m-d',strtotime('+30 days'))
        ]);
    }

    private function delete(string $path): void
    {
        $page=$this->client->request('GET',$path);
        $this->client->submit($page->filter('form[data-confirm]')->form());
        self::assertResponseRedirects();
        $this->client->followRedirect();
    }

    public function testEntreprise(): void
    {
        $id=$this->entreprise();
        $this->save("/entreprises/$id/modifier",['entreprise[ville]'=>'Fès']);
        self::assertSelectorTextContains('main','Fès');
        $this->delete("/entreprises/$id");
        self::assertNull($this->em->find(Entreprise::class,$id));
    }

    public function testOffreEtExpiration(): void
    {
        $e=$this->entreprise();
        $o=$this->offre($e);
        $this->save("/offres/$o/modifier",['offre_stage[dureeMois]'=>'1.5'],false);
        $this->delete("/entreprises/$e");
        self::assertSelectorTextContains('.alert','possède des offres');
        $this->save("/offres/$o/modifier",['offre_stage[dateLimite]'=>date('Y-m-d')]);
        self::assertFalse($this->em->find(OffreStage::class,$o)->isExpiree());
        $this->save("/offres/$o/modifier",['offre_stage[dateLimite]'=>date('Y-m-d',strtotime('-1 day'))]);
        self::assertTrue($this->em->find(OffreStage::class,$o)->isExpiree());
        $this->client->request('GET',"/offres/$o/candidatures/nouvelle");
        self::assertResponseRedirects("/offres/$o");
        $this->delete("/offres/$o");
        self::assertNull($this->em->find(OffreStage::class,$o));
    }

    public function testCandidatures(): void
    {
        $e=$this->entreprise();
        $o=$this->offre($e);
        $path="/offres/$o/candidatures/nouvelle";
        $data=['candidature[nomCandidat]'=>'Ahmed Amrani','candidature[emailCandidat]'=>'ahmed.amrani@example.com'];
        $this->save($path,['candidature[emailCandidat]'=>'xxx']+$data,false);
        $this->save($path,['candidature[dateCandidature]'=>date('Y-m-d',strtotime('+1 day'))]+$data,false);
        $id=$this->save($path,$data);
        $this->save($path,$data,false);
        $s=$this->save($path,['candidature[nomCandidat]'=>'Sara Benali','candidature[emailCandidat]'=>'sara.benali@example.com']);
        $page=$this->client->request('GET',"/candidatures/$id");
        $token=$page->filter('select[data-status]')->attr('data-token');
        foreach ([['incorrect','Reçue',403],[$token,'Inconnu',422],[$token,'Retenue',200]] as [$key,$status,$code]) {
            $this->client->request('POST',"/candidatures/$id/statut",['_token'=>$key,'statut'=>$status]);
            self::assertResponseStatusCodeSame($code);
        }
        $this->em->clear();
        $item=$this->em->find(Candidature::class,$id);
        self::assertSame('Retenue',$item->getStatut());
        self::assertSame($e,$item->getOffreStage()->getEntreprise()->getId());
        self::assertSame(2,$item->getOffreStage()->getNombreCandidatures());
        $this->client->request('GET','/candidatures/export.csv?statut=Retenue');
        self::assertStringContainsString('Ahmed',$this->client->getResponse()->getContent());
        self::assertStringNotContainsString('Sara',$this->client->getResponse()->getContent());
        $this->delete("/offres/$o");
        self::assertSelectorTextContains('.alert','possède des candidatures');
        $this->client->request('GET',"/candidatures?q=ahmed&statut=Retenue&offre=$o");
        self::assertSelectorTextContains('tbody','Ahmed');
        self::assertSelectorTextNotContains('tbody','Sara');
        $this->save("/candidatures/$s/modifier",['candidature[nomCandidat]'=>'Sara B.']);
        $this->delete("/candidatures/$s");
        self::assertNull($this->em->find(Candidature::class,$s));
    }

    public function testListesEtStatistiques(): void
    {
        foreach (['dashboard','statistiques','entreprises','offres','candidatures'] as $path) {
            $this->client->request('GET','/'.$path);
            self::assertResponseIsSuccessful();
        }
        $e=$this->entreprise();
        $this->offre($e);
        foreach (['entreprises?q=Rafi&ville=Casablanca','offres?etat=actives&q=rafi&lieu=Casablanca','statistiques?entreprise='.$e] as $url) {
            $this->client->request('GET','/'.$url);
            self::assertResponseIsSuccessful();
            self::assertSelectorTextContains('main','Rafi Studio');
        }
        $this->client->request('GET','/offres?etat=expirees');
        self::assertSelectorNotExists('.job');
    }
}