<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\{Collection, ArrayCollection};
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use DateTimeImmutable;

#[ORM\Entity(repositoryClass: \App\Repository\EntrepriseRepository::class)]
#[ORM\UniqueConstraint(fields: ["nom","ville"])]
#[UniqueEntity(fields: ["nom","ville"], message: 'Cette entreprise existe déjà dans cette ville.')]
class Entreprise
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->offreStages = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(DateTimeImmutable $date): void { $this->createdAt = $date; }

    #[ORM\OneToMany(mappedBy: 'entreprise', targetEntity: OffreStage::class)]
    private Collection $offreStages;

    public function getOffreStages(): Collection { return $this->offreStages; }

    public function addOffreStage(OffreStage $item): void
    {
        if (!$this->offreStages->contains($item)) {
            $this->offreStages->add($item);
            $item->setEntreprise($this);
        }
    }

    public function removeOffreStage(OffreStage $item): void
    {
        if ($this->offreStages->removeElement($item) && $item->getEntreprise() === $this) {
            $item->setEntreprise(null);
        }
    }

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 150, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $nom = null;

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $value): void
    {
        $this->nom = $value;
    }

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $ville = null;

    public function getVille(): ?string { return $this->ville; }
    public function setVille(?string $value): void
    {
        $this->ville = $value;
    }

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Maximum {{ limit }} caractères.')]

    private ?string $secteur = null;

    public function getSecteur(): ?string { return $this->secteur; }
    public function setSecteur(?string $value): void
    {
        $this->secteur = $value;
    }

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 180, maxMessage: 'Maximum {{ limit }} caractères.')]
    #[Assert\Email(message: 'Adresse email invalide.')]
    private ?string $email = null;

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $value): void
    {
        $this->email = $value;
    }
    public function __toString(): string { return $this->nom.' · '.$this->ville; }
}
