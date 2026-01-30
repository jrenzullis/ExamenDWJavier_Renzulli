<?php

namespace App\Entity;

use App\Repository\ActividadRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActividadRepository::class)]
class Actividad
{
    // propiedades basicas de la actividad
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $tipo = null;

    #[ORM\Column]
    private ?int $maxParticipantes = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $fechaInicio = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $fechaFin = null;

    // relacion con las canciones que suenan en la actividad
    #[ORM\OneToMany(mappedBy: 'actividad', targetEntity: Cancion::class, cascade: ['persist', 'remove'])]
    private Collection $canciones;

    // relacion con las reservas hechas para esta actividad
    #[ORM\OneToMany(mappedBy: 'actividad', targetEntity: Reserva::class)]
    private Collection $reservas;

    public function __construct()
    {
        $this->canciones = new ArrayCollection();
        $this->reservas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        // devuelvo el id
        return $this->id;
    }

    public function getTipo(): ?string
    {
        // devuelvo el tipo
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        // establezco el tipo
        $this->tipo = $tipo;
        return $this;
    }

    public function getMaxParticipantes(): ?int
    {
        // devuelvo el maximo de participantes
        return $this->maxParticipantes;
    }

    public function setMaxParticipantes(int $maxParticipantes): static
    {
        $this->maxParticipantes = $maxParticipantes;
        return $this;
    }

    public function getFechaInicio(): ?\DateTimeImmutable
    {
        return $this->fechaInicio;
    }

    public function setFechaInicio(\DateTimeImmutable $fechaInicio): static
    {
        $this->fechaInicio = $fechaInicio;
        return $this;
    }

    public function getFechaFin(): ?\DateTimeImmutable
    {
        return $this->fechaFin;
    }

    public function setFechaFin(\DateTimeImmutable $fechaFin): static
    {
        $this->fechaFin = $fechaFin;
        return $this;
    }

    public function getCanciones(): Collection
    {
        return $this->canciones;
    }
    
    public function getReservas(): Collection
    {
        return $this->reservas;
    }
}