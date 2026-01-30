<?php

namespace App\Entity;

use App\Repository\ReservaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservaRepository::class)]
class Reserva
{
    // identificador unico de la reserva
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // cliente que realiza la reserva
    #[ORM\ManyToOne(inversedBy: 'reservas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    // actividad que se reserva
    #[ORM\ManyToOne(inversedBy: 'reservas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Actividad $actividad = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $fechaReserva = null;

    public function __construct()
    {
        $this->fechaReserva = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        // devuelvo el id de reserva
        return $this->id;
    }

    public function getCliente(): ?Cliente
    {
        // devuelvo el cliente asociado
        return $this->cliente;
    }

    public function setCliente(?Cliente $cliente): static
    {
        $this->cliente = $cliente;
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

    public function getFechaReserva(): ?\DateTimeImmutable
    {
        return $this->fechaReserva;
    }

    public function setFechaReserva(\DateTimeImmutable $fechaReserva): static
    {
        $this->fechaReserva = $fechaReserva;
        return $this;
    }
}