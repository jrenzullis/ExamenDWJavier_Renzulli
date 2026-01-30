<?php

namespace App\Controller;

use App\DTO\ReservaRequestDTO;
use App\Service\BookingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

// controlador para gestionar las reservas de clases
class ReservaController extends AbstractController
{
    // creo una nueva reserva para un cliente en una actividad
    #[Route('/bookings', name: 'create_booking', methods: ['POST'])]
    public function create(
        Request $request,
        BookingService $service
    ): JsonResponse {
        // obtengo los datos directamente del request
        $data = $request->toArray();
        $dto = new ReservaRequestDTO();
        $dto->activityId = $data['activity_id'] ?? 0;
        $dto->clientId = $data['client_id'] ?? 0;

        // delego la creacion en el servicio
        $result = $service->createBooking($dto);
        return $this->json($result);
    }
}
