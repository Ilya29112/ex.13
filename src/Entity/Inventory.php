<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Inventory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'inventories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Player $player = null;

    #[ORM\ManyToOne(inversedBy: 'inventories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Item $item = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $foundAt = null;

    public function __construct()
    {
        $this->foundAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getPlayer(): ?Player { return $this->player; }
    public function setPlayer(?Player $player): static { $this->player = $player; return $this; }
    public function getItem(): ?Item { return $this->item; }
    public function setItem(?Item $item): static { $this->item = $item; return $this; }
    public function getFoundAt(): ?\DateTimeImmutable { return $this->foundAt; }
}