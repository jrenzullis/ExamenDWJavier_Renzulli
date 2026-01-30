<?php

namespace App\Controller;

use App\DTO\ClienteDTO;
use App\DTO\EstadisticasDTO;
use App\DTO\EstadisticasPorAñoDTO;
use App\DTO\EstadisticasPorTipoDTO;
use App\DTO\ReservaClienteDTO;
use App\Repository\ClienteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// controlador para la gestion de clientes y sus perfiles
class ClienteController extends AbstractController
{
    // obtengo el detalle de un cliente junto con sus reservas y estadisticas
    #[Route('/clients/{id}', name: 'client_detail', methods: ['GET'])]
    public function detail(int $id, Request $request, ClienteRepository $repo): JsonResponse
    {
        $showReservas = $request->query->getBoolean('with_bookings', false);
        $showEstadisticas = $request->query->getBoolean('with_statistics', false);

        // busco el cliente incluyendo sus reservas y actividades
        $cliente = $repo->findWithReservations($id);

        if (!$cliente) {
            throw new NotFoundHttpException('Client not found');
        }

        // creo el DTO del cliente
        $dto = new ClienteDTO();
        $dto->id = $cliente->getId();
        $dto->name = $cliente->getNombre();
        $dto->email = $cliente->getEmail();
        $dto->type = $cliente->getTipo();
        

        // si se piden, añado las reservas
        if ($showReservas) {
            $dto->activitiesBooked = [];
            foreach ($cliente->getReservas() as $reserva) {
                $rDto = new ReservaClienteDTO();
                $rDto->id = $reserva->getId();
                $rDto->clientId = $cliente->getId();
                $rDto->activity = new \App\DTO\ActividadDTO($reserva->getActividad());
                $dto->activitiesBooked[] = $rDto;
            }
        }

        if ($showEstadisticas) {
            // calculo las estadisticas en memoria
            // agrupo por año y tipo
            $stats = []; 

            foreach ($cliente->getReservas() as $reserva) {
                $act = $reserva->getActividad();
                $year = $act->getFechaInicio()->format('Y');
                $type = $act->getTipo();
                
                // calculo la duracion total
                $duration = 0;
                foreach ($act->getCanciones() as $song) {
                    $duration += $song->getDuracionSegundos();
                }
                $minutes = (int)($duration / 60);

                if (!isset($stats[$year])) $stats[$year] = [];
                if (!isset($stats[$year][$type])) {
                    $stats[$year][$type] = ['count' => 0, 'minutes' => 0];
                }

                $stats[$year][$type]['count']++;
                $stats[$year][$type]['minutes'] += $minutes;
            }

            $dto->activityStatistics = [];
            foreach ($stats as $year => $types) {
                $yearDto = new EstadisticasPorAñoDTO();
                $yearDto->year = (int)$year;
                
                foreach ($types as $type => $data) {
                    $typeDto = new EstadisticasPorTipoDTO();
                    $typeDto->type = $type;
                    
                    $statDto = new EstadisticasDTO();
                    $statDto->numActivities = $data['count'];
                    $statDto->numMinutes = $data['minutes'];
                    
                    $typeDto->statistics = $statDto;
                    $yearDto->statisticsByType[] = $typeDto;
                }
                $dto->activityStatistics[] = $yearDto;
            }
        }

        return $this->json($dto);
    }
}
