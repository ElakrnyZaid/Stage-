<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{Collection, ArrayCollection};
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use DateTimeImmutable;

#[ORM\Entity(repositoryClass: \App\Repository\OffreStageRepository::class)]

class OffreStage
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->candidatures = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(DateTimeImmutable $date): void { $this->createdAt = $date; }

    #[ORM\OneToMany(mappedBy: 'offreStage', targetEntity: Candidature::class)]
    private Collection $candidatures;

    public function getCandidatures(): Collection { return $this->candidatures; }

    public function addCandidature(Candidature $item): void
    {
        if (!$this->candidatures->contains($item)) {
            $this->candidatures->add($item);
            $item->setOffreStage($this);
        }
    }

    public function removeCandidature(Candidature $item): void
    {
        if ($this->candidatures->removeElement($item) && $item->getOffreStage() === $this) {
            $item->setOffreStage(null);
        }
    }

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 200, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $titre = null;

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(?string $value): void
    {
        $this->titre = $value;
    }

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    private ?string $description = null;

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $value): void
    {
        $this->description = $value;
    }

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ce champ est obligatoire.')]

    #[Assert\LessThanOrEqual(2147483647, message: 'Durée trop grande.')]
    #[Assert\Positive(message: 'La durée doit être positive.')]
    private ?int $dureeMois = null;

    public function getDureeMois(): ?int { return $this->dureeMois; }
    public function setDureeMois(?int $value): void
    {
        $this->dureeMois = $value;
    }

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 150, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $lieu = null;

    public function getLieu(): ?string { return $this->lieu; }
    public function setLieu(?string $value): void
    {
        $this->lieu = $value;
    }

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull(message: 'Ce champ est obligatoire.')]
    private ?DateTimeImmutable $dateLimite = null;

    public function getDateLimite(): ?DateTimeImmutable { return $this->dateLimite; }
    public function setDateLimite(?DateTimeImmutable $value): void
    {
        $this->dateLimite = $value;
    }

    #[ORM\ManyToOne(inversedBy: 'offreStages'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Ce champ est obligatoire.')]
    private ?Entreprise $entreprise = null;

    public function getEntreprise(): ?Entreprise { return $this->entreprise; }
    public function setEntreprise(?Entreprise $value): void
    {
        if ($value === $this->entreprise) return;
        $old = $this->entreprise;
        $this->entreprise = $value;
        $old?->removeOffreStage($this);
        $value?->addOffreStage($this);
    }
    public function __toString(): string { return $this->titre.' · '.$this->entreprise; }
    public function getNombreCandidatures(): int { return $this->candidatures->count(); }
    public function isExpiree(): bool { return $this->dateLimite < new DateTimeImmutable('today'); }
    public function getJours(): int { return (int)(new DateTimeImmutable('today'))->diff($this->dateLimite)->format('%r%a'); }
    public function getStatut(): string { return $this->isExpiree() ? 'Expirée' : ($this->getJours() <= 7 ? 'Expire bientôt' : 'En cours'); }

    #[Assert\Callback]
    public function verifier(ExecutionContextInterface $ctx): void
    {
        if ($this->id && $this->dateLimite) {
            foreach ($this->candidatures as $c) {
                if ($c->getDateCandidature() > $this->dateLimite) {
                    $ctx->buildViolation('Une candidature est postérieure à cette date.')->atPath('dateLimite')->addViolation();
                    break;
                }
            }
        }
        if (!$this->id && $this->dateLimite && $this->isExpiree()) {
            $ctx->buildViolation('Choisissez aujourd’hui ou une date future.')->atPath('dateLimite')->addViolation();
        }
    }
}