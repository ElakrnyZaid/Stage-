<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{Collection, ArrayCollection};
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use DateTimeImmutable;

#[ORM\Entity(repositoryClass: \App\Repository\CandidatureRepository::class)]
#[ORM\UniqueConstraint(fields: ["emailCandidat","offreStage"])]
#[UniqueEntity(fields: ["emailCandidat","offreStage"], message: 'Cet email est déjà inscrit pour cette offre.')]
class Candidature
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->dateCandidature = new DateTimeImmutable('today');
    }

    public function getId(): ?int { return $this->id; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(DateTimeImmutable $date): void { $this->createdAt = $date; }

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 150, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $nomCandidat = null;

    public function getNomCandidat(): ?string { return $this->nomCandidat; }
    public function setNomCandidat(?string $value): void
    {
        $this->nomCandidat = $value;
    }

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 180, maxMessage: 'Maximum {{ limit }} caractères.')]
    #[Assert\Email(message: 'Adresse email invalide.')]
    private ?string $emailCandidat = null;

    public function getEmailCandidat(): ?string { return $this->emailCandidat; }
    public function setEmailCandidat(?string $value): void
    {
        $this->emailCandidat = $value;
    }

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull(message: 'Ce champ est obligatoire.')]

    #[Assert\LessThanOrEqual('today', message: 'La date ne peut pas être future.')]
    private ?DateTimeImmutable $dateCandidature = null;

    public function getDateCandidature(): ?DateTimeImmutable { return $this->dateCandidature; }
    public function setDateCandidature(?DateTimeImmutable $value): void
    {
        $this->dateCandidature = $value;
    }

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 20, maxMessage: 'Maximum {{ limit }} caractères.')]
    #[Assert\Choice(choices: self::STATUTS, message: 'Statut invalide.')]
    private ?string $statut = self::RECUE;

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $value): void
    {
        $this->statut = $value;
    }

    #[ORM\ManyToOne(inversedBy: 'candidatures'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Ce champ est obligatoire.')]
    private ?OffreStage $offreStage = null;

    public function getOffreStage(): ?OffreStage { return $this->offreStage; }
    public function setOffreStage(?OffreStage $value): void
    {
        if ($value === $this->offreStage) return;
        $old = $this->offreStage;
        $this->offreStage = $value;
        $old?->removeCandidature($this);
        $value?->addCandidature($this);
    }
    #[ORM\Column(nullable: true)]
    private ?string $cvFilename = null;

    public function getCvFilename(): ?string { return $this->cvFilename; }
    public function setCvFilename(?string $name): void { $this->cvFilename = $name; }

    public const RECUE = 'Reçue', RETENUE = 'Retenue', REFUSEE = 'Refusée';
    public const STATUTS = [self::RECUE, self::RETENUE, self::REFUSEE];

    #[Assert\Callback]
    public function verifier(ExecutionContextInterface $ctx): void
    {
        if (!$this->offreStage) return;
        if (!$this->id && $this->offreStage->isExpiree()) {
            $ctx->buildViolation('Cette offre est expirée.')->atPath('offreStage')->addViolation();
        }
        if ($this->dateCandidature > $this->offreStage->getDateLimite()) {
            $ctx->buildViolation('La date dépasse la limite de l’offre.')->atPath('dateCandidature')->addViolation();
        }
    }
}