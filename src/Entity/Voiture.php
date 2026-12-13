<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'La marque est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'La marque ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $marque = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le modèle est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le modèle ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $modele = null;

    #[ORM\Column(length: 255)]
    private ?string $imageCouverture = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'Le kilométrage ne peut pas être négatif.')]
    private ?int $km = null;

    #[ORM\Column]
    #[Assert\Positive(message: 'Le prix doit être supérieur à 0.')]
    private ?int $prix = null;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 20, notInRangeMessage: 'Le nombre de propriétaires doit être compris entre {{ min }} et {{ max }}.')]
    private ?int $nbProprietaires = null;

    #[ORM\Column]
    #[Assert\Range(min: 0, max: 10000, notInRangeMessage: 'La cylindrée doit être comprise entre {{ min }} et {{ max }} cm³.')]
    private ?int $cylindree = null;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 2000, notInRangeMessage: 'La puissance doit être comprise entre {{ min }} et {{ max }} ch.')]
    private ?int $puissance = null;

    #[ORM\Column(length: 50)]
    #[Assert\Choice(choices: ['Essence', 'Diesel', 'Hybride', 'Électrique'], message: 'Choisissez un carburant valide.')]
    private ?string $carburant = null;

    #[ORM\Column]
    #[Assert\Range(min: 1900, max: 2026, notInRangeMessage: "L'année doit être comprise entre {{ min }} et {{ max }}.")]
    private ?int $anneeMiseEnCirculation = null;

    #[ORM\Column(length: 50)]
    #[Assert\Choice(choices: ['Manuelle', 'Automatique'], message: 'Choisissez une transmission valide.')]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    #[Assert\Length(min: 20, minMessage: 'La description doit contenir au moins {{ limit }} caractères.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $options = null;

    /**
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'voiture', orphanRemoval: true)]
    private Collection $images;

    /**
     * Initialise la collection vide des images de la galerie
     */
    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    /**
     * Undocumented function
     *
     * @return integer|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Renvoie la marque de la voiture
     *
     * @return string|null
     */
    public function getMarque(): ?string
    {
        return $this->marque;
    }

    /**
     * Modifie la marque de la voiture
     *
     * @param string $marque
     * @return static
     */
    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getImageCouverture(): ?string
    {
        return $this->imageCouverture;
    }

    public function setImageCouverture(string $imageCouverture): static
    {
        $this->imageCouverture = $imageCouverture;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function setPrix(int $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getNbProprietaires(): ?int
    {
        return $this->nbProprietaires;
    }

    public function setNbProprietaires(int $nbProprietaires): static
    {
        $this->nbProprietaires = $nbProprietaires;

        return $this;
    }

    public function getCylindree(): ?int
    {
        return $this->cylindree;
    }

    public function setCylindree(int $cylindree): static
    {
        $this->cylindree = $cylindree;

        return $this;
    }

    public function getPuissance(): ?int
    {
        return $this->puissance;
    }

    public function setPuissance(int $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    public function getCarburant(): ?string
    {
        return $this->carburant;
    }

    public function setCarburant(string $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getAnneeMiseEnCirculation(): ?int
    {
        return $this->anneeMiseEnCirculation;
    }

    public function setAnneeMiseEnCirculation(int $anneeMiseEnCirculation): static
    {
        $this->anneeMiseEnCirculation = $anneeMiseEnCirculation;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(?string $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    /**
     * Ajoute une image à la galerie et la relie à cette voiture
     *
     * @param Image $image
     * @return static
     */
    public function addImage(Image $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setVoiture($this);
        }

        return $this;
    }

    public function removeImage(Image $image): static
    {
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getVoiture() === $this) {
                $image->setVoiture(null);
            }
        }

        return $this;
    }
}
