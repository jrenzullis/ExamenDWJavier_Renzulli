<?php

namespace App\Service;

use App\DTO\ReservaDTO;
use App\DTO\ReservaRequestDTO;
use App\DTO\ActividadDTO;
use App\Entity\Reserva;
use App\Repository\ActividadRepository;
use App\Repository\ClienteRepository;
use App\Repository\ReservaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BookingService
{
    public function __construct(
        private ActividadRepository $actividadRepo,
        private ClienteRepository $clienteRepo,
        private ReservaRepository $reservaRepo,
        private EntityManagerInterface $em
    ) {}

    public function createBooking(ReservaRequestDTO $dto): ReservaDTO
    {
        // busco la actividad y valido que exista
        $actividad = $this->actividadRepo->find($dto->activityId);
        if (!$actividad) {
            throw new NotFoundHttpException('Activity not found');
        }

        // busco el cliente y valido que exista
        $cliente = $this->clienteRepo->find($dto->clientId);
        if (!$cliente) {
            throw new NotFoundHttpException('Client not found');
        }

        // 1. compruebo si hay disponibilidad
        if ($actividad->getReservas()->count() >= $actividad->getMaxParticipantes()) {
            throw new BadRequestHttpException('Activity is full');
        }

        // 2. compruebo las reglas segun el tipo de usuario
        if (strtolower($cliente->getTipo()) !== 'premium') {
            // verifico el limite semanal para usuarios standard
            // uso la fecha de la actividad como referencia
            $targetDate = $actividad->getFechaInicio();
            
            // calculo el inicio y fin de la semana de la actividad
            $startOfWeek = \DateTime::createFromInterface($targetDate); 
            $dayOfWeek = (int)$startOfWeek->format('N');
            $startOfWeek->modify('-' . ($dayOfWeek - 1) . ' days')->setTime(0, 0, 0);
            
            $endOfWeek = clone $startOfWeek;
            $endOfWeek->modify('+6 days')->setTime(23, 59, 59);

            $weeklyReservations = 0;
            foreach ($cliente->getReservas() as $reserva) {
                $actDate = $reserva->getActividad()->getFechaInicio();
                if ($actDate >= $startOfWeek && $actDate <= $endOfWeek) {
                    $weeklyReservations++;
                }
            }

            if ($weeklyReservations >= 2) {
                throw new BadRequestHttpException('Standard users cannot book more than 2 activities per week');
            }
        }

        // 3. creo la reserva y la guardo
        $reserva = new Reserva();
        $reserva->setCliente($cliente);
        $reserva->setActividad($actividad);
        
        $this->em->persist($reserva);
        $this->em->flush();

        // 4. construyo y devuelvo el dto de respuesta
        $resDto = new ReservaDTO();
        $resDto->id = $reserva->getId();
        $resDto->clientId = $cliente->getId();
        $resDto->activity = new ActividadDTO($actividad);
        
        return $resDto;
    }
}
