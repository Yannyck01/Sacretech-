<?php

namespace App\Entity;

use App\Enum\TypeEvent;
use App\Repository\EventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire')]
    #[Assert\Length(max: 128)]
    private ?string $name = null;

    #[ORM\Column(enumType: TypeEvent::class)]
    #[Assert\NotNull(message: 'Le type est obligatoire')]
    private ?TypeEvent $typeEvent = null;

    #[ORM\Column(length: 128)]
    #[Assert\NotBlank(message: "L'adresse est obligatoire")]
    #[Assert\Length(max: 128)]
    private ?string $address = null;

    #[ORM\Column(length: 5)]
    #[Assert\NotBlank]
    #[Assert\Regex(
        pattern: '/^[0-9]{5}$/',
        message: 'Le code postal doit contenir 5 chiffres (ex: 51100)'
    )]
    private ?string $postalCode = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'La ville est obligatoire')]
    #[Assert\Length(max: 64)]
    private ?string $city = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateEvent = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $startTime = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $endTime = null;

    #[ORM\Column(name: 'max_npeople')]
    #[Assert\NotBlank]
    #[Assert\Positive(message: 'Le nombre doit être supérieur à 0')]
    private ?int $maxNPeople = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Organiser::class, inversedBy: 'events')]
    private ?Organiser $organiser = null;

    #[ORM\OneToMany(targetEntity: Registration::class, mappedBy: 'event', orphanRemoval: true)]
    private Collection $registrations;

    #[ORM\ManyToMany(targetEntity: Sponsor::class, inversedBy: 'events')]
    private Collection $sponsors;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $latitude = null;
    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $longitude = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getTypeEvent(): ?TypeEvent
    {
        return $this->typeEvent;
    }

    public function setTypeEvent(TypeEvent $typeEvent): static
    {
        $this->typeEvent = $typeEvent;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getDateEvent(): ?\DateTime
    {
        return $this->dateEvent;
    }

    public function setDateEvent(\DateTime $dateEvent): static
    {
        $this->dateEvent = $dateEvent;

        return $this;
    }

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTime $startTime): static
    {
        $this->startTime = $startTime;

        return $this;
    }

    public function getEndTime(): ?\DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(?\DateTime $endTime): static
    {
        $this->endTime = $endTime;

        return $this;
    }

    public function getMaxNPeople(): ?int
    {
        return $this->maxNPeople;
    }

    public function setMaxNPeople(int $maxNPeople): static
    {
        $this->maxNPeople = $maxNPeople;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function __construct()
    {
        $this->registrations = new ArrayCollection();
        $this->sponsors = new ArrayCollection();
    }

    public function getOrganiser(): ?Organiser
    {
        return $this->organiser;
    }

    public function setOrganiser(?Organiser $organiser): static
    {
        $this->organiser = $organiser;

        return $this;
    }

    /**
     * @return Collection<int, Registration>
     */
    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    public function setRegistrations(Collection $registrations): static
    {
        $this->registrations = $registrations;

        return $this;
    }

    /**
     * @return Collection<int, Sponsor>
     */
    public function getSponsors(): Collection
    {
        return $this->sponsors;
    }

    public function setSponsors(iterable $sponsors): static
    {
        foreach ($sponsors as $sponsor) {
            $this->addSponsor($sponsor);
        }

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getAverageGrade(): ?float
    {
        $total = 0;
        $count = 0;

        foreach ($this->getRegistrations() as $registration) {
            if ($registration->getFeedback()) {
                $total += $registration->getFeedback()->getGrade();
                ++$count;
            }
        }

        if (0 === $count) {
            return null;
        }

        return round($total / $count, 1);
    }

    public function addSponsor(Sponsor $sponsor): static
    {
        if (!$this->sponsors->contains($sponsor)) {
            $this->sponsors->add($sponsor);
        }

        return $this;
    }
}
