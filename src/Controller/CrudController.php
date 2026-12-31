<?php
namespace App\Controller;

use App\Entity\{Entreprise, OffreStage, Candidature};
use App\Service\ListeService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception\ConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\FormError;

abstract class CrudController extends AbstractController
{
    public function __construct(protected EntityManagerInterface $em, protected ListeService $liste, protected \App\Service\DossierService $dossiers) {}

    protected function find(int $id, ?string $class = null): object
    {
        return $this->em->find($class ?? static::ENTITY, $id) ?? throw $this->createNotFoundException();
    }

    protected function view(string $page, array $data): Response
    {
        return $this->render(static::DIR.'/'.$page.'.html.twig', $data + [
            'module'=>static::PREFIX, 'dir'=>static::DIR, 'action'=>static::ACTION
        ]);
    }

    #[Route('', name:'index', methods:['GET'])]
    public function index(Request $request, ?int $offre = null): Response
    {
        if ($offre !== null) {
            $this->find($offre, OffreStage::class);
            $request->query->set('offre', $offre);
        }
        return $this->view('index', $this->liste->page(static::PREFIX, $request));
    }

    #[Route('/{id}', name:'show', requirements:['id'=>'\d+'], methods:['GET'])]
    public function show(int $id): Response
    {
        return $this->view('show', ['item'=>$this->find($id)]);
    }

    #[Route('/nouvelle', name:'new', methods:['GET','POST'])]
    #[Route('/{id}/modifier', name:'edit', requirements:['id'=>'\d+'], methods:['GET','POST'])]
    public function save(Request $request, ?int $id = null, ?int $offre = null): Response
    {
        $class = static::ENTITY;
        $item = $id !== null ? $this->find($id) : new $class();
        $options = [];
        if ($offre !== null) {
            $parent = $this->find($offre, OffreStage::class);
            if ($parent->isExpiree()) {
                $this->addFlash('warning','Cette offre est expirée.');
                return $this->redirectToRoute('offres_show',['id'=>$offre]);
            }
            $item->setOffreStage($parent);
            $options['locked'] = true;
        }
        if (!$id && $item instanceof OffreStage && $request->query->has('entreprise')) {
            $item->setEntreprise($this->find($request->query->getInt('entreprise'), Entreprise::class));
        }
        $form = $this->createForm(static::FORM, $item, $options);
        $ancien = $item instanceof Candidature ? $item->getStatut() : null;
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $oldFile=null;
                if ($item instanceof Candidature && $file=$form->get('cv')->getData()) {
                    $oldFile=$item->getCvFilename();
                    try {
                        $item->setCvFilename($this->dossiers->upload($file));
                    } catch (\Symfony\Component\HttpFoundation\File\Exception\FileException) {
                        $form->get('cv')->addError(new FormError('Impossible de stocker ce CV.'));
                        return $this->view($id?'edit':'new',compact('form','item'));
                    }
                }
                $this->em->persist($item);
                $this->em->flush();
                $this->dossiers->remove($oldFile);
                if ($item instanceof Candidature && (!$id || $ancien!==$item->getStatut())) {
                    $this->dossiers->notify($item,!$id);
                }
                $this->addFlash('success', $id ? 'Modification enregistrée avec succès.' : static::SUCCESS);
                return $this->redirectToRoute(static::PREFIX.'_show', ['id'=>$item->getId()],303);
            } catch (ConstraintViolationException) {
                $form->addError(new FormError('Doublon ou relation invalide.'));
            }
        }
        return $this->view($id ? 'edit':'new', ['form'=>$form,'item'=>$item]);
    }

    #[Route('/{id}/supprimer', name:'delete', requirements:['id'=>'\d+'], methods:['POST'])]
    public function delete(Request $request, int $id): Response
    {
        $item = $this->find($id);
        if (!$this->isCsrfTokenValid(static::PREFIX.$id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($item instanceof Entreprise && !$item->getOffreStages()->isEmpty()) {
            $this->addFlash('warning','Suppression impossible, cette entreprise possède des offres.');
        } elseif ($item instanceof OffreStage && $item->getNombreCandidatures()) {
            $this->addFlash('warning','Suppression impossible, cette offre possède des candidatures.');
        } else {
            try {
                $file = $item instanceof Candidature ? $item->getCvFilename() : null;
                $this->em->remove($item);
                $this->em->flush();
                $this->dossiers->remove($file);
                $this->addFlash('success','Suppression effectuée avec succès.');
            } catch (ConstraintViolationException) {
                $this->addFlash('warning','Suppression bloquée par une relation existante.');
            }
        }
        return $this->redirectToRoute(static::PREFIX.'_index',[],303);
    }
}