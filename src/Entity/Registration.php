<?php

namespace App\Entity;

use App\Repository\RegistrationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RegistrationRepository::class)]
#[ORM\UniqueConstraint(name: 'unique_registration', columns: ['member_id', 'event_id'])] // Empêche les doublons
class Registration
{
    // --- NOUVEL ID UNIQUE ---
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Member::class, inversedBy: 'registrations')]
    #[ORM\JoinColumn(nullable: false)]
    // J'ai retiré #[ORM\Id] ici
    private ?Member $member = null;

    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'registrations')]
    #[ORM\JoinColumn(nullable: false)]
    // J'ai retiré #[ORM\Id] ici
    private ?Event $event = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $registeredAt = null;

    #[ORM\Column]
    private bool $present = false;

    #[ORM\OneToOne(mappedBy: 'registration', targetEntity: Feedback::class, cascade: ['persist', 'remove'])]
    private ?Feedback $feedback = null;

    public function __construct()
    {
        $this->registeredAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMember(): ?Member
    {
        return $this->member;
    }

    public function setMember(?Member $member): static
    {
        $this->member = $member;

        return $this;
    }

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setEvent(?Event $event): static
    {
        $this->event = $event;

        return $this;
    }

    public function getRegisteredAt(): ?\DateTime
    {
        return $this->registeredAt;
    }

    public function setRegisteredAt(\DateTime $registeredAt): static
    {
        $this->registeredAt = $registeredAt;

        return $this;
    }

    public function isPresent(): bool
    {
        return $this->present;
    }

    public function setPresent(bool $present): static
    {
        $this->present = $present;

        return $this;
    }

    public function getFeedback(): ?Feedback
    {
        return $this->feedback;
    }

    public function setFeedback(?Feedback $feedback): static
    {
        if (null !== $feedback && $feedback->getRegistration() !== $this) {
            $feedback->setRegistration($this);
        }
        $this->feedback = $feedback;

        return $this;
    }
}
