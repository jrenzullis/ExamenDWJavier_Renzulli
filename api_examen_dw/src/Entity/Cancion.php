<?php

namespace App\Entity;

use App\Repository\CancionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CancionRepository::class)]
class Cancion
{
    // propiedades de la cancion
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?int $duracionSegundos = null;

    // actividad a la que pertenece esta cancion
    #[ORM\ManyToOne(inversedBy: 'canciones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Actividad $actividad = null;

    public function getId(): ?int
    {
        // devuelvo el id de la cancion
        return $this->id;
    }

    public function getNombre(): ?string
    {
        // devuelvo el nombre
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getDuracionSegundos(): ?int
    {
        return $this->duracionSegundos;
    }

    public function setDuracionSegundos(int $duracionSegundos): static
    {
        $this->duracionSegundos = $duracionSegundos;
        return $this;
    }

    public function getActividad(): ?Actividad
    {
        return $this->actividad;
    }

    public function setActividad(?Actividad $actividad): static
    {
        $this->actividad = $actividad;
        return $this;
    }
}