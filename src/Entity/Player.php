<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity]
class Player
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nickname = null;

    #[ORM\Column]
    private ?int $level = 1;

    #[ORM\OneToMany(mappedBy: 'player', targetEntity: Inventory::class)]
    private Collection $inventories;

    public function __construct()
    {
        $this->inventories = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNickname(): ?string { return $this->nickname; }
    public function setNickname(string $nickname): static { $this->nickname = $nickname; return $this; }
    public function getLevel(): ?int { return $this->level; }
    public function setLevel(int $level): static { $this->level = $level; return $this; }
    public function getInventories(): Collection { return $this->inventories; }
    public function __toString(): string { return $this->nickname; }
}