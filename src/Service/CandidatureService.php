<?php
namespace App\Service;

use App\Entity\Candidature;
use Doctrine\ORM\EntityManagerInterface;

class CandidatureService
{
    public function changerStatut(Candidature $item, string $statut, EntityManagerInterface $em): void
    {
        if (!in_array($statut, Candidature::STATUTS, true)) {
            throw new \InvalidArgumentException();
        }
        $item->setStatut($statut);
        $em->flush();
    }
}